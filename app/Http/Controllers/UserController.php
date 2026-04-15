<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // 1. Menampilkan Halaman Data Admin
    public function indexAdmin() {
        $users = User::where('role', 'admin')->get();
        $role_title = "Admin";
        return view('admin.users.index', compact('users', 'role_title'));
    }

    // 2. Menampilkan Halaman Data Operator
    public function indexOperator() {
        $users = User::where('role', 'operator')->get();
        $role_title = "Operator";
        return view('admin.users.index', compact('users', 'role_title'));
    }

    // 3. Simpan User Baru (Password Otomatis)
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'role' => 'required'
        ]);

        $prefix = substr($request->email, 0, 4);
        $currentCount = User::count() + 1;
        $plainPassword = $prefix . $currentCount;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($plainPassword),
            'is_password_changed' => false, // Default awal pasti false
        ]);

        return back()->with('success_auth', ['name' => $request->name, 'pass' => $plainPassword]);
    }

    // 4. Halaman Edit User
    public function edit($id) {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // 5. Update User (Nama, Email, dan Password Opsional)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // LOGIKA RESET PASSWORD OTOMATIS
        if ($request->has('reset_password')) {
            // Ambil 4 karakter email + ID User sebagai nomor urut unik
            $prefix = substr($request->email, 0, 4);
            $newPassword = $prefix . $user->id;

            $user->password = Hash::make($newPassword);
            $user->is_password_changed = false; // Reset status biar bisa dapet password baru di Excel
            $user->save();

            // Kirim data password baru ke Alert
            return redirect()->route('users.operator')->with('success_auth', [
                'name' => $user->name,
                'pass' => $newPassword
            ]);
        }

        // LOGIKA UPDATE MANUAL (Jika admin ngetik password sendiri di form edit)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->is_password_changed = true;
        }

        $user->save();

        return redirect()->route($user->role == 'admin' ? 'users.admin' : 'users.operator')
                        ->with('success', 'User updated successfully!');
    }

    // 6. Export Excel (CSV) dengan status password
    public function export(Request $request) {
        // 1. Ambil role dari URL (kalau tidak ada, default ke admin)
        // Kita bisa ambil dari referer atau kirim via query string
        $role = $request->query('role', 'admin');

        $users = User::where('role', $role)->get();
        $filename = "laporan_" . $role . "_" . date('Y-m-d') . ".csv";

        $header = ["Name", "Email", "Password Info"];

        $callback = function() use ($users, $header) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $header);

            foreach ($users as $u) {
                // Logika Password:
                if ($u->is_password_changed) {
                    $passwordDisplay = "this account already edited password";
                } else {
                    // Gunakan prefix 4 email + ID (sesuai logika Reset PW kita)
                    $prefix = substr($u->email, 0, 4);
                    $passwordDisplay = $prefix . $u->id;
                }

                fputcsv($file, [
                    $u->name,
                    $u->email,
                    $passwordDisplay
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ]);
    }

    // 7. Hapus User
    public function destroy($id) {
        $user = User::findOrFail($id);

        // Menggunakan Auth::id() agar lebih konsisten dengan Facade lainnya
        if (Auth::id() == $user->id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }
}
