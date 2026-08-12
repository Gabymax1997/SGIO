<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['required', 'boolean'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => (bool) $data['role'],
        ]);

        return back()->with('status', 'Usuario creado correctamente.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'boolean'],
        ]);

        if ($user->is($request->user()) && ! $data['role']) {
            return back()->withErrors(['role' => 'No podés quitarte tu propio rol de administrador.']);
        }

        if ($user->isAdmin() && ! $data['role'] && User::where('role', true)->count() === 1) {
            return back()->withErrors(['role' => 'Debe permanecer al menos un administrador.']);
        }

        $user->update(['role' => (bool) $data['role']]);

        return back()->with('status', 'Rol actualizado correctamente.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'No podés eliminar tu propia cuenta desde este panel.']);
        }

        if ($user->isAdmin() && User::where('role', true)->count() === 1) {
            return back()->withErrors(['user' => 'No se puede eliminar al último administrador.']);
        }

        $user->delete();

        return back()->with('status', 'Usuario eliminado correctamente.');
    }
}
