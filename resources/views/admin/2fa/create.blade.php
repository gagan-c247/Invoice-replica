@extends('admin.dashboard.layout',["title" => "2FA Settings"])
@section('content')
    <main class="body-wrapper">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => false],
            ['label' => 'My Profile', 'url' => route('admin.profile'), 'active' => false],
            ['label' => '2FA Settings', 'url' => '#', 'active' => true],
        ]" />
        {{-- @include('admin.dashboard.breadcrumb') --}}
        <div class="page-wrapper">
            <!-- Page-Title -->
            <div class="row justify-content-between align-items-center mb-3">
                <div class="col-12 col-sm-auto">
                    <h1 class="m-0">2FA Settings</h1>
                </div>
            </div>
            <!-- Inner-wrapper -->
            <div class="inner-wrapper">
                <!-- Elements-design -->
                <div class="input-wrapper">
                    <form action="{{ route('2fa.verify') }}" method="POST">
                        @csrf
                        <div class="row gy-3">
                            <div class="col-lg-8 col-xl-8 col-md-12 mx-auto">
                                <div class="user-information">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <h3>Scan this QR Code in Google Authenticator</h3>
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $qrCodeUrl }}" >
                                        </div>
                                        <div class="col-md-3"></div>
                                        <div class="col-md-6 ">
                                            <div class="field">
                                                <label for="code">2FA Code <sup>*</sup></label>
                                                <input type="text" id="code" name="code" class="form-control" />
                                                @error('code')
                                                    <span class="error error-message">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-center mt-2">
                                            <button type="submit" class="btn btn-secondary">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
