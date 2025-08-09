@extends('layouts.app')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        {{-- Page Title --}}
                        <div class="d-sm-flex align-items-center mb-4">
                            <h4 class="card-title mb-sm-0">Profile Settings</h4>
                            <nav aria-label="breadcrumb" class="ms-auto">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>

                        <div class="row">

                            {{-- Update Profile Information --}}
                            <div class="col-lg-6 mb-4">
                                <div class="card shadow-sm border-0">
                                    <div class="card-body">
                                        @include('profile.partials.update-profile-information-form')
                                    </div>
                                </div>
                            </div>

                            {{-- Change Password --}}
                            <div class="col-lg-6 mb-4">
                                <div class="card shadow-sm border-0">
                                    <div class="card-body">
                                        @include('profile.partials.update-password-form')
                                    </div>
                                </div>
                            </div>

                            {{-- Delete Account --}}
                            <div class="col-lg-12 mb-4">
                                <div class="card shadow-sm border-0">
                                    <div class="card-body">
                                        @include('profile.partials.delete-user-form')
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="footer">
        <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
                Copyright © 2024 Stellar. All rights reserved.
                <a href="#">Terms of use</a> <a href="#">Privacy Policy</a>
            </span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
                Hand-crafted & made with <i class="icon-heart text-danger"></i>
            </span>
        </div>
    </footer>
</div>
@endsection
