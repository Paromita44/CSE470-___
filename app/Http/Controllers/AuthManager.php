<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

use App\Models\EmailOtp;
use App\Mail\EmailVerificationOtp;





class AuthManager extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email','password'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // ✅ Admin: go straight to admin dashboard (skip OTP)
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard');
            }

            // ✅ Normal user: require email verification via OTP
            if (is_null($user->email_verified_at)) {
                $email = $user->email;
                Auth::logout();
                session(['verify_email' => $email]);
                // trigger resend (route will send OTP)
                return redirect()->route('verify.email.send')
                    ->withInput(['email' => $email])
                    ->with('status', 'Please verify your email. We sent you a code.');
            }

            // ✅ Normal verified user
            return redirect()->route('dashboard');
        }

        return redirect()->route('login')->with('error', 'Invalid login credentials.');
    }

    public function registration()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('registration');
    }

    // Registration → create user → send OTP → go to verify page
    public function registrationPost(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), //Hash converts the plain text password into a secure hashed string
        ]);

        // Generate 6-digit OTP and store hashed + expiry
        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'otp_hash'   => Hash::make($otp),
                'expires_at' => now()->addMinutes(10),
                'attempts'   => 0,
            ]
        );

        // Try sending the email — show the REAL error if it fails (TEMP for debugging)
        try {
            Mail::to($user->email)->send(new EmailVerificationOtp($user->name, $user->email, $otp));
        } catch (\Throwable $e) {
            \Log::error('SMTP send failed: '.$e->getMessage());
            // Debug message shown to user — replace with friendly text after SMTP works
            return back()->with('error', 'Mail error: '.$e->getMessage());
            // return back()->with('error', 'Could not send the OTP email. Please check mail settings and try again.');
        }

        session(['verify_email' => $user->email]);

        return redirect()->route('verify.email.form')
            ->with('success', 'We sent a 6-digit code to your email. Please verify to activate your account.');
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('home');
    }
}