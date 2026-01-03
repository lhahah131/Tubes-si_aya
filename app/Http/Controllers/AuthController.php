<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private $usersPath = 'users.json';

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $users = $this->getUsers();
        
        foreach ($users as $user) {
            if ($user['email'] === $request->email && Hash::check($request->password, $user['password'])) {
                session()->put('user', $user);
                return redirect('/')->with('success', 'Berhasil login!');
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|confirmed'
        ]);

        $users = $this->getUsers();

        // Check compatibility
        foreach ($users as $user) {
            if ($user['email'] === $request->email) {
                return back()->withErrors(['email' => 'Email sudah terdaftar.']);
            }
        }

        $newUser = [
            'id' => uniqid(),
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role
            'created_at' => now()->toDateTimeString()
        ];

        $users[] = $newUser;
        $this->saveUsers($users);

        session()->put('user', $newUser);

        return redirect('/')->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/')->with('success', 'Berhasil logout.');
    }

    private function getUsers() {
        if (!Storage::exists($this->usersPath)) {
            return [];
        }
        $json = Storage::get($this->usersPath);
        return json_decode($json, true) ?? [];
    }

    private function saveUsers($users) {
        Storage::put($this->usersPath, json_encode($users, JSON_PRETTY_PRINT));
    }

    // --- ADMIN AUTHENTICATION ---
    public function showAdminLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Hardcoded Server-Side Credentials
        // In production, use .env variables like env('ADMIN_USERNAME')
        $adminUser = 'admin'; 
        $adminPass = 'admin123'; // Simple password for demo

        if ($request->username === $adminUser && $request->password === $adminPass) {
            session()->put('admin_logged_in', true);
            // Admin session only, do not mix with user session
            return redirect()->route('admin.dashboard')->with('success', 'Selamat Datang, Admin!');
        }

        return back()->with('error', 'Akses ditolak. Kredensial tidak valid.');
    }

    public function adminLogout()
    {
        session()->forget('admin_logged_in');
        // Ensuring we don't assume user session needs clearing unless desired. 
        // For admin logout, let's just clear admin status.
        return redirect()->route('admin.login')->with('success', 'Logout berhasil.');
    }
}
