<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Invitation;
use App\Notifications\CustomerActivation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class CustomerActivationController extends Controller
{
    public function send(Request $request)
    {
        $request->validate(['activation_email' => 'required|string|email|max:255']);
        $email = Str::lower($request->input('activation_email'));
        $admin = $request->user();
        $customer = User::where('email', $email)->where('role', 'customer')
            ->where('is_active', false)->whereNull('email_verified_at')->first();

        $order = $customer?->invitations()->accessibleTo($admin)->latest('id')->get()
            ->first(fn (Invitation $order) => $order->readyForAccess());
        if (! $order) {
            return back()->withErrors(['activation_email' => 'Akun tidak tersedia atau pesanan belum siap untuk aktivasi.']);
        }

        return $this->deliver($order);
    }

    public function sendAccess(Request $request, Invitation $invitation)
    {
        abort_unless(Invitation::accessibleTo($request->user())->whereKey($invitation)->exists(), 403);
        if (! $invitation->readyForAccess()) {
            return back()->withErrors(['access' => 'Periksa layanan, tema, paket, pembayaran, masa aktif dan kuota sebelum mengirim akses.']);
        }

        return $this->deliver($invitation);
    }

    private function deliver(Invitation $order)
    {
        $customer = $order->user;
        if (! $customer->isActive() && $customer->email_verified_at) {
            return back()->withErrors(['access' => 'Akun pelanggan dinonaktifkan. Hubungi super admin.']);
        }
        $minutes = $customer->isActive() ? null : config('auth.passwords.users.expire');
        $url = $customer->isActive() ? route('workspace.show', $order)
            : URL::temporarySignedRoute('customer.activate', now()->addMinutes($minutes), [
                'customer' => $customer, 'token' => Password::createToken($customer), 'order' => $order->id,
            ]);
        try {
            $customer->notify(new CustomerActivation($url, $minutes, $order->service_type));
        } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $e) {
            report($e);
            return back()->withInput()->withErrors(['activation_email' => 'Email gagal dikirim. Periksa layanan email lalu coba lagi.']);
        }

        return back()->with('success', 'Tautan akses diteruskan ke layanan email.')->with('activation_email', $customer->email);
    }

    public function activate(Request $request, User $customer, string $token)
    {
        if (! $customer->isCustomer() || $customer->isActive() || $customer->email_verified_at ||
            ! Password::tokenExists($customer, $token) || ! $customer->invitations()->find($request->integer('order'))?->readyForAccess()) {
            return redirect()->route('login')->with('status', 'Tautan tidak berlaku. Hubungi admin untuk meminta tautan baru.');
        }

        if (! $request->isMethod('post')) {
            return response()->view('auth.reset-password', ['request' => $request, 'activation' => true])
                ->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer');
        }

        $request->validate(['password' => ['required', 'string', 'confirmed', Rules\Password::defaults()]]);
        DB::transaction(function () use ($customer, $token, $request) {
            $account = User::whereKey($customer)->where('role', 'customer')->where('is_active', false)
                ->whereNull('email_verified_at')->lockForUpdate()->first();
            abort_unless($account && Password::tokenExists($account, $token), 403);
            abort_unless($account->invitations()->lockForUpdate()->find($request->integer('order'))?->readyForAccess(), 403);
            $account->forceFill(['password' => $request->password, 'is_active' => true,
                'email_verified_at' => now(), 'remember_token' => Str::random(60)])->save();
            Password::deleteToken($account);
        });

        return redirect()->route('login')->with('status', 'Akun aktif. Masuk dengan kata sandi yang baru dibuat.');
    }
}
