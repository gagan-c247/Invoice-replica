<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MultiFactorAuthRequest;
use App\Mail\TwoFactorEmailCode;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use PragmaRX\Google2FA\Google2FA;

class MultiFactorAuthController extends Controller
{


    public function index() {

        $google2fa = new Google2FA();

        $user = auth()->user();

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            'Invoice Management',
            $user->email,
            $user->google2fa_secret
        );

        // return view('2fa.qr', compact('qrCodeUrl'));
        return view('admin.2fa.index',compact('qrCodeUrl'));
    }

    /**
     * Show the email OTP verification screen and send a code to the user.
     */
    public function emailForm(Request $request)
    {
        $user = auth()->user();

        $this->sendEmailCode($user);

        $maskedEmail = $this->maskEmail($user->email);

        return view('admin.2fa.email', [
            'maskedEmail' => $maskedEmail,
        ]);
    }

    /**
     * Resend email OTP.
     */
    public function resendEmailCode(Request $request)
    {
        $user = auth()->user();
        $this->sendEmailCode($user);

        return back()->with('success', 'A new verification code has been sent to your email.');
    }

    /**
     * Verify email OTP code.
     */
    public function verifyEmailCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = auth()->user();
        $cacheKey = 'email_2fa_'.$user->id;
        $data = Cache::get($cacheKey);

        if (!$data || !isset($data['code']) || $data['code'] !== $request->code) {
            ActivityLog::create([
                'user_id' => $user->id,
                'module' => 'auth',
                'action' => 'email_2fa_failed',
                'description' => 'Email 2FA verification failed for '.$user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->withErrors(['code' => 'Invalid or expired verification code.']);
        }

        Cache::forget($cacheKey);

        tOtpVerify(true);

        ActivityLog::create([
            'user_id' => $user->id,
            'module' => 'auth',
            'action' => 'email_2fa_verified',
            'description' => 'Email 2FA verification successful '.$user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Verification successful');
    }

    public function validate2fa(MultiFactorAuthRequest $request)
    {
        $google2fa = new Google2FA();
        $user = auth()->user();

        $valid = $google2fa->verifyKey(
               $user->google2fa_secret,
                $request->code
            );

        if ($valid) {
            tOtpVerify(true);
            ActivityLog::create([
                'user_id' => $user->id,
                'module' => 'auth',
                'action' => 'totp_verified',
                'description' => 'TOTP verification successful '.$user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->route('admin.dashboard')->with('success', '2FA Verified');
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'module' => 'auth',
            'action' => 'totp_failed',
            'description' => 'TOTP verification failed for '.$user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->withErrors(["code" => "Invalid OTP"]);
    }

    public function create() {
        if(auth()->user()->google2fa_secret == null) {
            $this->generate2faSecret();
        }

        $google2fa = new Google2FA();

        $user = auth()->user();

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            'Invoice Management',
            $user->email,
            $user->google2fa_secret
            );

            // return view('2fa.qr', compact('qrCodeUrl'));
        return view('admin.2fa.create',compact('qrCodeUrl'));
    }

    public function generate2faSecret()
    {
        $google2fa = new Google2FA();

        $secret = $google2fa->generateSecretKey();

        auth()->user()->update([
            'google2fa_secret' => $secret,
        ]);

        return $secret;
    }

    public function verify2fa(MultiFactorAuthRequest $request)
    {
        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            auth()->user()->google2fa_secret,
            $request->code
        );

        if ($valid) {
            auth()->user()->update([
                'google2fa_enabled' => true
            ]);
            tOtpVerify(true);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'module' => 'auth',
                'action' => 'totp_enabled',
                'description' => 'TOTP enabled '.auth()->user()->email,
                'ip_address' => request()->ip(),
            ]);

            return redirect()->route('admin.dashboard')->with('success', '2FA Enabled');
        }

        return back()->withErrors(["code" => "Invalid OTP"]);
    }

    /**
     * Internal: send a code to the user's email and cache it.
     */
    protected function sendEmailCode($user): void
    {
        $cacheKey = 'email_2fa_'.$user->id;
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put($cacheKey, ['code' => $code], now()->addMinutes(10));

        Mail::to($user->email)->send(new TwoFactorEmailCode($code));
    }

    /**
     * Mask email like a******n@example.com
     */
    protected function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email);
        if (strlen($local) <= 2) {
            return substr($local, 0, 1).'***@'.$domain;
        }

        return substr($local, 0, 1)
            .str_repeat('*', max(strlen($local) - 2, 3))
            .substr($local, -1)
            .'@'.$domain;
    }

}
