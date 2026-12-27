<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::whereIn('role', ['super_admin', 'admin', 'editor'])->latest()->paginate(10);
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,admin,editor',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        User::create($validated);

        return redirect()->route('admin.admins.index')->with('success', 'Admin/Staff berhasil dibuat.');
    }

    public function show(User $admin)
    {
        abort_if($admin->isCustomer(), 404);
        return view('admin.admins.show', compact('admin'));
    }

    public function edit(User $admin)
    {
        abort_if($admin->isCustomer(), 404);
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin)
    {
        abort_if($admin->isCustomer(), 404);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$admin->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:super_admin,admin,editor',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }
        $validated['is_active'] = $request->boolean('is_active');
        $admin->update($validated);

        return redirect()->route('admin.admins.index')->with('success', 'Data Admin/Staff diperbarui.');
    }

    public function destroy(User $admin)
    {
        abort_if($admin->isCustomer(), 404);
        if(auth()->id() === $admin->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }
        $admin->delete();
        return redirect()->route('admin.admins.index')->with('success', 'Admin/Staff dihapus.');
    }
}
