<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MultiFactorAuthRequest;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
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


}
