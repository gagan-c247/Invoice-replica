@extends('admin.auth.common.app',["title"=>"Two Factor Authentication"  ])
@section('content')
    <main class="login-wrapper">
        <div class="container-flud h-100">
            <div class="row align-items-center h-100">
                <div class="col-md-6 col-lg-5 col-xl-4 mx-auto">
                    <div class="login">
                        <div class="login-card">
                            <div class="card-header">
                                <img src="{{ asset('admin/images/logo/Chapter247LOGO.png') }}{{-- asset('admin/images/logo.svg') --}}" class="light-logo" width="250" alt="brand-logo" />
                            </div>
                            <div class="login-form">
                                <h1> Setup Google Authenticator</h1>
                                <div class="row mt-4">
                                    <div class="col-md-12 text-center">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $qrCodeUrl }}" style="height:90px;width:auto;">
                                    </div>
                                </div>

                            <form id="login-form" autocomplete="off" {{-- -class="{{ route('admin.login.verification') }}" --}}
                            class="{{ route('2fa.verify') }}"
                                    method="POST">
                                    @csrf
                                    <div class="field mb-3">
                                        <label for="fieldname">Authentication Code <sup>*</sup></label>
                                        <input type="text" id="code" name="code" class="form-control" placeholder="******"
                                            value="{{ old('code') }}" />
                                        @error('code')
                                            <span id="code-error" class="error">{{ $message }}</span>
                                        @enderror
                                        @if (session('error'))
                                            <span class="error server-error">{{ session('error') }}</span>
                                        @endif
                                    </div>
                                    <button class="btn btn-secondary mt-4 mb-4 w-40" type="submit"
                                        id="login">
                                        Verify & Continue
                                    </button>
                                    <a class="btn w-40 d-inline-block" href="{{ route('admin.logout') }}" style="margin-left: 10px;"
                                        id="cancel">
                                        Cancel
                                    </a>
                                </form>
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
