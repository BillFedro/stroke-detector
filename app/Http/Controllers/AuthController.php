<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Honeypot check - jika terisi, ini adalah bot
        if ($request->filled('website')) {
            Log::warning('Bot login attempt detected', ['ip' => $request->ip()]);
            sleep(2);
            return back()->withErrors(['email' => 'Email atau password tidak valid.']);
        }

        // Validate input
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|max:255', // Ubah minimum menjadi 6
        ]);

        // Rate limiting key
        $key = 'login_attempts:' . $request->ip();
        
        try {
            $credentials = $request->only('email', 'password');

            // Debug: Check if user exists
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                Log::warning('User not found', ['email' => $request->email]);
                return back()->withErrors([
                    'email' => 'Email tidak ditemukan di sistem.'
                ])->onlyInput('email');
            }

            // Debug: Check password
            if (!Hash::check($request->password, $user->password)) {
                Log::warning('Invalid password', ['email' => $request->email]);
                return back()->withErrors([
                    'email' => 'Password tidak valid.'
                ])->onlyInput('email');
            }

            // Check rate limiting
            if (RateLimiter::tooManyAttempts($key, 5)) {
                $seconds = RateLimiter::availableIn($key);
                throw ValidationException::withMessages([
                    'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."
                ]);
            }

            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                // Clear rate limiter on successful login
                RateLimiter::clear($key);
                
                $request->session()->regenerate();
                
                // Log successful login
                Log::info('Successful login', [
                    'user_id' => auth()->id(),
                    'email' => auth()->user()->email,
                    'role' => auth()->user()->role,
                    'ip' => $request->ip(),
                    'user_agent' => substr($request->userAgent(), 0, 200)
                ]);
                
                // Update last login time jika kolom ada
                try {
                    auth()->user()->update([
                        'last_login_at' => now(),
                        'last_login_ip' => $request->ip()
                    ]);
                } catch (\Exception $e) {
                    // Ignore jika kolom tidak ada
                }
                
                // Redirect berdasarkan role user
                $user = auth()->user();
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin!');
                } else {
                    return redirect()->route('dashboard')->with('success', 'Login berhasil!');
                }
            }

            // Increment rate limiter on failed attempt
            RateLimiter::hit($key, 900); // 15 minutes

            // Log failed login attempt
            Log::warning('Failed login attempt', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'user_agent' => substr($request->userAgent(), 0, 200)
            ]);

            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak valid.'
            ]);
            
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->onlyInput('email');
        } catch (\Exception $e) {
            Log::error('Login system error', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors([
                'error' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ])->onlyInput('email');
        }
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);

        Log::info('User registered', [
            'user_id' => $user->id,
            'ip'      => $request->ip()
        ]);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }

    public function logout(Request $request)
    {
        $userId = auth()->id();

        Log::info('User logout', [
            'user_id' => $userId,
            'ip'      => $request->ip()
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}
