<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerificationOtp;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailVerificationController extends Controller
{
    // show the form
    public function showVerifyForm(Request $request) {
        $email = $request->query('email') ?? session('verify_email'); //auth.verify-email.blade.php
        return view('auth.verify-email', ['email' => $email]);
    }

    // send / resend otp
    public function send(Request $request) {
        $data = $request->validate(['email' => ['required','email']]);
        $user = User::where('email', $data['email'])->first();

        if (!$user) return back()->withErrors(['email' => 'No user found']);
        if ($user->email_verified_at) return back()->with('status','Already verified.');

        $otp = str_pad((string)random_int(0,999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::updateOrCreate(
            ['user_id' => $user->id],
            ['otp_hash' => Hash::make($otp), 'expires_at' => now()->addMinutes(10), 'attempts' => 0]
        );

        // pass name, email, otp
        Mail::to($user->email)->send(new EmailVerificationOtp($user->name, $user->email, $otp));
        session(['verify_email' => $user->email]);

        return redirect()->route('verify.email.form')
               ->with('status', 'A 6-digit code has been sent to your email.');
    }

    // confirm otp
    public function verify(Request $request) {
        $data = $request->validate([
            'email' => ['required','email'],
            'otp'   => ['required','digits:6'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user) return back()->withErrors(['email' => 'No user found']);

        if ($user->email_verified_at) {
            return redirect()->route('login')->with('success','Email already verified. Please log in.');
        }

        $record = EmailOtp::where('user_id', $user->id)->first();
        if (!$record) return back()->withErrors(['otp' => 'No code found. Please resend.']);
        if ($record->expires_at->isPast()) return back()->withErrors(['otp' => 'Code expired. Please resend.']);
        if ($record->attempts >= 5) return back()->withErrors(['otp' => 'Too many attempts. Please resend.']);

        $record->increment('attempts');

        if (!Hash::check($data['otp'], $record->otp_hash)) {
            return back()->withErrors(['otp' => 'Invalid code. Try again.']);
        }

        $user->forceFill(['email_verified_at' => now()])->save();
        $record->delete();

        return redirect()->route('login')->with('success', 'Email verified! Please log in.');
    }
}