@extends('admin.auth.common.app', ['title' => 'Multi-Factor Authentication'])

@section('content')
    <main class="login-wrapper">
        <div class="container-flud h-100">
            <div class="row align-items-center h-100">
                <div class="col-md-6 col-lg-5 col-xl-4 mx-auto">
                    <div class="login">
                        <div class="login-card">
                            <div class="card-header text-center">
                                <img src="{{ asset('admin/images/logo/Chapter247LOGO.png') }}" class="light-logo" width="250"
                                     alt="brand-logo" />
                            </div>
                            <div class="login-form text-center">
                                <div class="mb-3">
                                    <span class="iconify" data-icon="mdi:email-outline" data-inline="false"
                                          style="font-size:40px;color:#4b5563;"></span>
                                </div>
                                <h1 class="mb-2">Multi-Factor Authentication</h1>
                                <p class="mb-4">
                                    You will receive a one-time code at your email
                                    <strong>({{ $maskedEmail }})</strong>.
                                </p>

                                <form method="POST" action="{{ route('2fa.email.verify') }}" autocomplete="off">
                                    @csrf
                                    <div class="field mb-3 text-start">
                                        <label for="code">Verify the code from the Email <sup>*</sup></label>
                                        <input type="text" id="code" name="code" class="form-control"
                                               placeholder="Enter 6-digit code" value="{{ old('code') }}">
                                        @error('code')
                                            <span class="error server-error">{{ $message }}</span>
                                        @enderror
                                        @if (session('error'))
                                            <span class="error server-error">{{ session('error') }}</span>
                                        @endif
                                    </div>

                                    <div class="d-flex justify-content-between gap-2 mt-3 mb-3">
                                        <a class="btn w-50" href="{{ route('admin.logout') }}">Cancel</a>
                                        <button type="submit" class="btn btn-secondary w-50">Verify &amp; Continue</button>
                                    </div>

                                    <div class="mt-2" style="font-size:13px;color:#6b7280;">
                                        {{-- Optional timer UI can be wired with JS later --}}
                                        <span>Didn’t receive the code? </span>
                                        <button type="submit" formaction="{{ route('2fa.email.resend') }}"
                                                class="btn btn-link p-0 align-baseline" style="font-size:13px;">
                                            Resend code
                                        </button>
                                    </div>
                                </form>

                                <div class="mt-4 pt-3 border-top" style="font-size:13px;color:#4b5563;text-align:left;">
                                    <strong>Use other method</strong><br>
                                    <a href="{{ route('2fa.index') }}">Authenticator App</a>:
                                    Use an authentication app to get a one-time code.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="copyright-text text-center">
                        <p>Ⓒ {{ Carbon\Carbon::now()->year }}  {{ config('app.name') }}. All rights reserved.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xl-4 ml-auto d-none d-lg-block">
                    <div class="banner-image">
                        <img src="{{ asset('admin/images/login-banner.webp') }}" class="img-fluid" alt="Login Banner" />
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

