<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        // Authorization: Administrativos can only create Afiliados
        if (auth()->user()->isAdministrative() && $request->role !== 'afiliado') {
            return back()->withErrors(['role' => 'No tienes permisos para crear usuarios con este rol.']);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin,administrativo,afiliado'],
            'affiliate_type' => ['nullable', 'string', 'in:directo,socio'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'affiliate_type' => $request->role === 'afiliado' ? $request->affiliate_type : null,
        ]);

        return redirect()->route('admin.users')->with('success', 'Usuario creado exitosamente.');
    }

    public function editUser(User $user)
    {
        // Authorization: Administrativos can only edit Afiliados
        if (auth()->user()->isAdministrative() && !$user->isAffiliate()) {
            return redirect()->route('admin.users')->with('error', 'No tienes permisos para editar este usuario.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        // Authorization: Administrativos can only edit Afiliados and cannot change role to non-afiliado
        if (auth()->user()->isAdministrative()) {
            if (!$user->isAffiliate()) {
                return redirect()->route('admin.users')->with('error', 'No tienes permisos para editar este usuario.');
            }
            if ($request->role !== 'afiliado') {
                return back()->withErrors(['role' => 'No tienes permisos para asignar este rol.']);
            }
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'string', 'in:admin,administrativo,afiliado'],
            'affiliate_type' => ['nullable', 'string', 'in:directo,socio'],
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->password = Hash::make($request->password);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->affiliate_type = $request->role === 'afiliado' ? $request->affiliate_type : null;
        $user->save();

        return redirect()->route('admin.users')->with('success', 'Usuario actualizado exitosamente.');
    }
}
