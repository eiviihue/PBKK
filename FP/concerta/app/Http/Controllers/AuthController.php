<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan oleh admin.']);
            }
            $request->session()->regenerate();
            ActivityLog::create([
                'user_id'     => $user->id,
                'activity'    => 'LOGIN',
                'description' => 'User login sebagai ' . $user->role,
                'ip_address'  => $request->ip(),
            ]);
            return $this->redirectByRole($user->role)->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:120'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $customerRole = Role::where('role_name', 'Customer')->first();
        $user = User::create([
            'role_id'  => $customerRole?->id,
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role'     => 'customer',
            'status'   => 'active',
        ]);

        Auth::login($user);
        return redirect()->route('customer.bookings')->with('success', 'Akun CONCERTA berhasil dibuat!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Berhasil keluar dari CONCERTA.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin', 'organizer' => redirect()->route('admin.dashboard'),
            'officer'            => redirect()->route('officer.checkin'),
            default              => redirect()->route('customer.bookings'),
        };
    }
}
