<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'customer')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,editor',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    public function storeCustomer(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
        ], [
            'name.required' => 'Masukkan nama pelanggan.',
            'email.required' => 'Masukkan email pelanggan.',
            'email.email' => 'Periksa format email pelanggan.',
            'email.unique' => 'Email sudah terdaftar. Jangan buat akun kedua.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
        ]);

        $customer = User::create($validated + [
            'role' => 'customer',
            'is_active' => false,
            'password' => Str::random(64),
        ]);

        $request->session()->put('pending_customers.'.$request->user()->id.'.'.$customer->id, $customer->email);

        if ($request->boolean('from_order')) {
            return redirect()->route('admin.invitations.create')->with('order_customer_id', $customer->id)
                ->with('success', 'Akun baru dipilih untuk pesanan ini. Tautan aktivasi belum dikirim.');
        }

        return redirect()->route('admin.customers.create')->with('activation_email', $customer->email)
            ->with('success', 'Akun pelanggan dibuat dalam keadaan nonaktif. Belum ada tautan aktivasi yang dikirim.');
    }

    public function show(User $user)
    {
        abort_if($user->isCustomer(), 404);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        abort_if($user->isCustomer(), 404);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isCustomer(), 404);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,editor',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }
        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->isCustomer(), 404);
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
