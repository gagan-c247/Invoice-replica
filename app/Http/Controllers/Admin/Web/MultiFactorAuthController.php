<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MultiFactorAuthRequest;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\AssignOp\Mul;
use PragmaRX\Google2FA\Google2FA;
// use BaconQrCode\Renderer\ImageRenderer;
// use BaconQrCode\Renderer\RendererStyle\RendererStyle;
// use BaconQrCode\Renderer\ImageRenderer;
// use BaconQrCode\Writer;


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

        $valid = $google2fa->verifyKey(
            auth()->user()->google2fa_secret,
            $request->code
        );

        if ($valid) {
            tOtpVerify(true);
            return redirect()->route('admin.dashboard')->with('success', '2FA Verified');
        }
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
            return redirect()->route('admin.dashboard')->with('success', '2FA Enabled');
        }

        return back()->withErrors(["code" => "Invalid OTP"]);
    }


}
