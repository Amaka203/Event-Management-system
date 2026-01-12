<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;



class ForgotPasswordController extends Controller
{
    public function ShowEmailForm()
    {
        return view('auth.passwords.forgot-password');
    }
    public function submitEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
        try {

            Db::beginTransaction();
            $user = User::where('email', $request->email)->first();





            if (!$user) {
                return redirect()->back()->withErrors(['email' => 'No user found with this email address.']);
            }

            $resetToken = Str::random(40);
            $otp = rand(100000, 999999);

            $user->password_reset_token = $resetToken;
            $user->password_reset_otp = $otp;
            $user->password_reset_token_expires_at = now()->addMinutes(30);
            $user->save();
            Mail::to($user->email)->send(new PasswordResetOtpMail($resetToken, $otp));
            Db::commit();


            return redirect()->route('confirm.code', ['token' => $resetToken])->with('success', 'We have emailed your password reset token');
        } catch (Exception $e) {

            Db::rollBack();
            Log::error('Forgot password error ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'email' => $request->email,
            ]);
            return redirect()->back()->withErrors(['error' => 'An error occurred while processing your request. Please try again later.']);
        }
    }

    public function ShowConfirmationCode(Request $request, $token)
    {
        $user = User::where('password_reset_token', $token)
            ->where('password_reset_token_expires_at', '>', now())
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'This password reset token is invalid or has expired.');
        }

        $maskedEmail = $this->maskEmail($user->email);

        return view('auth.passwords.confirm-code', [
            'token' => $token,
            'email' => $maskedEmail,
            'expiresAt' => $user->password_reset_token_expires_at
        ]);
    }

    public function verifyPasswordOtp(Request $request, $token)
    {
        try {
            $request->validate([
                'token' => 'required',
                'otp' => 'required|numeric|digits:6'
            ], [
                'otp.required' => 'Please enter the verification code sent to your email',
            ]);
            $user = User::where('password_reset_token', $token)
                ->where('password_reset_token_expires_at', '>', now())
                ->first();
            // dd($user);
            if (!$user) {
                return redirect()->back()->with('error', 'Invalid or expired token');
            }
            if ($user->password_reset_otp !==  $request->otp) {
                return redirect()->back()->with('error', 'Invalid OTP. Please try again.');
            }
            return redirect()->route('password.reset.form', ['token' => $token])->with('success', 'OTP verified. You can now reset your password.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function ShowResetPasswordForm($token)
    {
        $user = User::where('password_reset_token', $token)
            ->where('password_reset_token_expires_at', '>', now())
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Invalid or expired token');
        }


        return view('auth.passwords.reset-password', ['token' => $token]);
    }


    private function maskEmail($email): string
    {
        $emailParts = explode("@", $email);
        $name = $emailParts[0];
        $domain = $emailParts[1];

        $maskedName = substr($name, 0, 2) . str_repeat('*', max(0, strlen($name) - 2));

        return $maskedName . '@' . $domain;
    }
}
