<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\SalonSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('profile');
        }
        $settings = SalonSetting::first();
        return view('customer.login', compact('settings'));
    }

    public function showRegister()
    {
        $settings = SalonSetting::first();
        return view('customer.register', compact('settings'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }
            return redirect()->intended(route('profile'));
        }

        return back()->withInput($request->only('email'))->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $intended = (string) session()->pull('url.intended', '');
        if ($intended !== '' && !str_contains($intended, '/admin')) {
            return redirect()->to($intended)->with('success', 'Akun berhasil dibuat! Selamat datang di Moudi Beauty.');
        }

        return redirect()->route('profile')->with('success', 'Akun berhasil dibuat! Selamat datang di Moudi Beauty.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function profile()
    {
        $user = Auth::user();
        $settings = SalonSetting::first();
        $bookings = Booking::with(['details', 'payments'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('customer.profile', compact('user', 'settings', 'bookings'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|min:8|max:30',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
        ];
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
