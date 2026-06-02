<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'សូមបញ្ចូលអ៊ីមែល',
            'email.email'       => 'អ៊ីមែលមិនត្រឹមត្រូវ',
            'password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់',
            'password.min'      => 'ពាក្យសម្ងាត់យ៉ាងតិច ៦ តួអក្សរ',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if account is active
            if (! $user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'គណនីរបស់អ្នកត្រូវបានបិទ។ សូមទាក់ទងអ្នកគ្រប់គ្រង។',
                ]);
            }

            // Update last login time
            $user->update(['last_login_at' => now()]);

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'ស្វាគមន៍មកវិញ! ' . $user->name);
        }

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬ ពាក្យសម្ងាត់មិនត្រឹមត្រូវ។',
        ])->onlyInput('email');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'អ្នកបានចាកចេញដោយជោគជ័យ។');
    }
}
