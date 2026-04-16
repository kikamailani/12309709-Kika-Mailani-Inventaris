<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'admin')->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'role.required' => 'Role wajib dipilih',
        ]);

        $emailPrefix = substr($request->email, 0, 4) ?: 'user';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => 'temp',
            'role' => $request->role,
        ]);

        $plainPassword = $emailPrefix.$user->id;

        $user->update([
            'password' => bcrypt($plainPassword),
            'plain_password' => $plainPassword,
        ]);

        if ($request->role == 'staff') {
            return redirect()->route('staff.index')
                ->with('success', 'Staff berhasil ditambahkan. Password: '.$plainPassword);
        }

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan. Password: '.$plainPassword);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:4',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.min' => 'Password minimal 5 karakter',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
            $data['plain_password'] = $request->password;
        }

        $user->update($data);

        return redirect('/users')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        User::destroy($id);

        return redirect('/users')->with('success', 'User berhasil dihapus');
    }

    public function export()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    public function editProfile()
    {
        $user = Auth::user();

        return view('users.edit', compact('user'));
    }
}
