<?php


function tOtpVerified() : bool {
    if(session()->has('2fa_passed')) {
        return session('2fa_passed') === true;
    }
    tOtpVerify();
    return false;
}

function tOtpVerify($status = false) : void {
    session(['2fa_passed' => $status]);
}


function tOtpVerifySessionForget() {
    session()->forget('2fa_passed');
}
