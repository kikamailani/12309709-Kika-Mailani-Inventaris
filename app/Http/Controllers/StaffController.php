<?php

namespace App\Http\Controllers;

use App\Exports\StaffExport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::where('role', 'staff')->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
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
            'role' => $request->role, // ✅ dari select
        ]);

        $plainPassword = $emailPrefix.$user->id;

        $user->update([
            'password' => bcrypt($plainPassword),
            'plain_password' => $plainPassword,
        ]);

        // 🔥 redirect sesuai role
        if ($request->role == 'admin') {
            return redirect()->route('users.index')
                ->with('success', 'Admin berhasil ditambahkan. Password: '.$plainPassword);
        }

        return redirect()->route('staff.index')
            ->with('success', 'Staff berhasil ditambahkan. Password: '.$plainPassword);
    }

    public function showResetForm($id)
    {
        $user = User::findOrFail($id);

        return view('staff.reset', compact('user'));
    }

    public function resetPasswordManual(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:4',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'password' => bcrypt($request->password),
            'plain_password' => $request->password,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Password berhasil diubah: '.$request->password);
    }

    public function destroy($id)
    {
        User::destroy($id);

        return redirect('/staff')->with('success', 'Staff berhasil dihapus');
    }

    public function export()
    {
        return Excel::download(new StaffExport, 'staff.xlsx');
    }

    public function editProfile()
    {
        $staff = Auth::user();

        return view('staff.edit', compact('staff'));
    }

    public function updateProfile(Request $request)
    {
        $staff = Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $staff->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Profile berhasil diupdate');
    }
}
