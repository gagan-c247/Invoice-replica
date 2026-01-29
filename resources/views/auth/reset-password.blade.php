@extends('admin.auth.common.app')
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
                                <h1>Reset Password</h1>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam tellus quis aliquet.
                                </p>
                                <form id="reset-password-form" class="" action="{{ route('admin.password.store') }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                    <div class="field mb-3">
                                        <label for="fieldname">Email <sup>*</sup></label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            autocomplete="true" value="{{ old('email', $request->email) }}" />
                                        @error('email')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="field mb-3">
                                        <label for="fieldname">Password <sup>*</sup></label>
                                        <input type="password" id="password" name="password" class="form-control"
                                            id="password" autocomplete="true" />
                                        <span class="password-toggle-icon" onclick="togglePasswordVisibility()"
                                            id="eye-icon"><span class="iconify" data-icon="mdi:eye-off"
                                                data-inline="false"></span></span>

                                        @error('password')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="field mb-3">
                                        <label for="fieldname">Confirm Password <sup>*</sup></label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            autocomplete="true" />
                                        {{-- <span class="password-toggle-icon"><span class="iconify" data-icon="mdi:eye-off"
                                                data-inline="false"></span></span> --}}
                                        @error('password_confirmation')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <button class="btn btn-secondary btn-block w-100 mt-4 mb-4" type="submit"
                                        id="login">
                                        Reset Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="copyright-text text-center">
                        <p>Ⓒ 2024 COMPANY.com. All rights reserved.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xl-4 ml-auto d-none d-lg-block">
                    <div class="banner-image">
                        <img src="{{ asset('admin/images/login-banner.jpg') }}" class="img-fluid" alt="Login Banner" />
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
<!-- Footer Include -->
