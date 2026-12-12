<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_user_id')) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->where('is_active', true)->first();
        if ($user && Hash::check($data['password'], $user->password)) {
            $request->session()->put('admin_user_id', $user->id);
            $request->session()->put('admin_user_name', $user->name);
            $request->session()->put('admin_user_email', $user->email);
            $request->session()->put('admin_user_role', $user->role);
            return redirect()->route('admin.dashboard');
        }

        // fallback for first run / env
        $envEmail = env('ADMIN_EMAIL', 'admin@local.test');
        $envPass = env('ADMIN_PASSWORD', 'admin123');
        if ($data['email'] === $envEmail && $data['password'] === $envPass) {
            $user = User::firstOrCreate(
                ['email' => $envEmail],
                ['name' => 'Administrador', 'password' => Hash::make($envPass), 'role' => 'admin', 'is_active' => true]
            );
            $request->session()->put('admin_user_id', $user->id);
            $request->session()->put('admin_user_name', $user->name);
            $request->session()->put('admin_user_email', $user->email);
            $request->session()->put('admin_user_role', $user->role);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Credenciais inválidas ou usuário inativo.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_user_id','admin_user_name','admin_user_email','admin_user_role']);
        return redirect()->route('admin.login');
    }
}
