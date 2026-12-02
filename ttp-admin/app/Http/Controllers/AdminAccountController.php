<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAccountController extends Controller
{
    public function index()
    {
        $accounts = User::orderByDesc('is_active')->orderBy('id')->get();
        $totalAccounts = $accounts->count();
        $activeCount = $accounts->where('is_active', true)->count();
        $inactiveCount = $accounts->where('is_active', false)->count();
        $roles = ['Super Admin', 'Admin', 'Staff'];

        return view('accounts.index', compact('accounts', 'totalAccounts', 'activeCount', 'inactiveCount', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:Super Admin,Admin,Staff'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('accounts.index')->with('success', 'Akun admin "' . $validated['name'] . '" berhasil dibuat.');
    }

    public function update(Request $request, User $account)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $account->id],
            'role' => ['required', 'in:Super Admin,Admin,Staff'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isSelf = $account->id === Auth::id();
        $newActive = $isSelf ? true : $request->boolean('is_active');

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $newActive,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $account->update($data);

        return redirect()->route('accounts.index')->with('success', 'Akun admin "' . $account->name . '" berhasil diperbarui.');
    }

    public function toggleStatus(User $account)
    {
        if ($account->id === Auth::id()) {
            return redirect()->route('accounts.index')->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang dipakai login.');
        }

        $account->update(['is_active' => !$account->is_active]);
        $statusText = $account->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('accounts.index')->with('success', 'Akun "' . $account->name . '" berhasil ' . $statusText . '.');
    }

    public function destroy(User $account)
    {
        if ($account->id === Auth::id()) {
            return redirect()->route('accounts.index')->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai login.');
        }

        if ($account->is_active && User::where('is_active', true)->count() <= 1) {
            return redirect()->route('accounts.index')->with('error', 'Minimal harus ada 1 akun admin aktif.');
        }

        $name = $account->name;
        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Akun admin "' . $name . '" berhasil dihapus.');
    }
}
