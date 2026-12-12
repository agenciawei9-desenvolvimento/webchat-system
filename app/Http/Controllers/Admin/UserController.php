<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,attendant',
            'is_active' => 'nullable|boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        User::create($data);
        return redirect()->route('admin.users.index')->with('ok', 'Usuário criado.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,attendant',
            'is_active' => 'nullable|boolean',
        ]);
        if (!empty($data['password'])) $data['password'] = Hash::make($data['password']);
        else unset($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);
        return redirect()->route('admin.users.index')->with('ok', 'Usuário atualizado.');
    }

    public function destroy(Request $request, User $user)
    {
        $adminUser = $request->attributes->get('adminUser');
        if ($adminUser && $adminUser->id === $user->id) return back()->withErrors(['msg'=>'Você não pode excluir seu próprio usuário.']);
        $user->delete();
        return redirect()->route('admin.users.index')->with('ok', 'Usuário removido.');
    }
}
