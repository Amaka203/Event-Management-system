<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationMail;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ], [
                'name.required' => 'Name field cannot be empty',
            ]);

            DB::beginTransaction();

            // Generate OTP and token
            $otp = rand(100000, 999999);
            $verificationToken = Str::random(40);

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->role = 'user';
            $user->email_verification_token = $verificationToken;
            $user->email_verification_otp = $otp;
            $user->save();

            Mail::to($user->email)->send(new VerificationMail($otp));

            DB::commit();

            return redirect()->route('verify.otp', ['token' => $verificationToken])
                ->with('success', 'We have sent an OTP for your email verification');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User Registration Failed: ' . $e->getMessage());
            dd($e->getMessage());
            return redirect()->back()->with('error', 'Registration failed. Please try again.');
        }
    }

    /**
     * Show the email verification form.
     */
    public function showVerificationForm($token): View
    {
        $user = User::where('email_verification_token', $token)->first();

        if (!$user) {
            abort(404, 'Invalid verification token');
        }

        $maskedEmail = $this->maskEmail($user->email);

        return view('auth.verify-email', [
            'token' => $token,
            'email' => $maskedEmail
        ]);
    }

    /**
     * Verify the OTP and activate the user account.
     */
    public function verifyOtp(Request $request, $token)
    {
        try {
            $request->validate([
                'token' => 'required',
                'otp' => 'required|numeric|digits:6'
            ], [
                'otp.required' => 'Please enter the OTP sent to your email',
            ]);
            $user = User::where('email_verification_token', $token)->first();

            if (!$user) {
                return redirect()->back()->with('error', 'Invalid verification token');
            }
            if ($user->email_verification_otp !==  $request->otp) {
                return redirect()->back()->with('error', 'Invalid OTP. Please try again.');
            }
            $user->email_verified_at = now();
            $user->email_verification_token = null;
            $user->email_verification_otp = null;
            $user->save();

            // Auth::login($user);

            // dd('User is logged in');
            return redirect()->route('login')->with('success', 'Your email has been verified successfully. You can now log in.');

            // return redirect()->route('user.dashboard')->with('success', 'Your email has been verified successfully.');
        } catch (Exception $e) {
        }
    }
    /**
     * Resend the OTP to the user's email.
     */
    public function resendOtp($token)
    {
        try {
            $user = User::where('email_verification_token', $token)->first();

            if (!$user) {
                return redirect()->back()->with('error', 'Invalid verification token');
            }

            // Generate a new OTP
            $otp = rand(100000, 999999);
            $user->email_verification_otp = $otp;
            $user->save();

            Mail::to($user->email)->send(new VerificationMail($otp));

            return redirect()->back()->with('success', 'A new OTP has been sent to your email.');
        } catch (Exception $e) {
            Log::error('Resend OTP Failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to resend OTP. Please try again.');
        }
    }

    /**
     * Mask the email address for privacy.
     */
    private function maskEmail($email): string
    {
        $emailParts = explode("@", $email);
        $name = $emailParts[0];
        $domain = $emailParts[1];

        $maskedName = substr($name, 0, 2) . str_repeat('*', max(0, strlen($name) - 2));

        return $maskedName . '@' . $domain;
    }
}
