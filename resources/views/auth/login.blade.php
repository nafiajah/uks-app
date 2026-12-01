@extends('layouts.app')

@section('title', 'Masuk | UKS Sekolah')

@push('styles')
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="login-page-wrap">
        <div class="login-page-heading">
            <span class="login-heading-mark">+</span>
            <span>UNIT KESEHATAN SEKOLAH</span>
        </div>

        <section class="login-card">
            <aside class="login-welcome">
                <a class="login-brand" href="{{ route('login') }}">
                    <span class="login-brand-mark">UKS</span>
                    <span>UKS SEKOLAH</span>
                </a>

                <div class="medical-art" aria-hidden="true">
                    <div class="art-orbit orbit-one"></div>
                    <div class="art-orbit orbit-two"></div>
                    <div class="art-platform"></div>
                    <div class="art-shield"><span>+</span></div>
                    <svg class="art-pulse" viewBox="0 0 300 90" fill="none">
                        <path d="M8 48h68l18-25 22 49 24-61 25 48 16-11h111" />
                    </svg>
                    <span class="art-dot dot-one"></span>
                    <span class="art-dot dot-two"></span>
                </div>

                <div class="login-welcome-copy">
                    <h2>Sehat dan Siap Belajar</h2>
                    <p>Catat kunjungan dan layanan kesehatan siswa dengan mudah.</p>
                </div>
            </aside>

            <div class="login-form-panel">
                <div class="login-form-content">
                    <span class="login-kicker">PORTAL PETUGAS UKS</span>
                    <h1>Masuk ke UKS</h1>
                    <p class="login-description">Gunakan akun yang diberikan administrator.</p>

                    <form action="{{ route('login.store') }}" method="POST" class="login-form">
                        @csrf

                        <div class="login-field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                class="form-control login-input @error('email') is-invalid @enderror"
                                placeholder="nama@email.com" autocomplete="username" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="login-field">
                            <label for="password">Password</label>
                            <input id="password" name="password" type="password"
                                class="form-control login-input @error('password') is-invalid @enderror"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn login-submit">Masuk</button>
                    </form>

                    <p class="login-note">Akun login dikelola oleh administrator UKS.</p>
                </div>
            </div>
        </section>

        <p class="login-footer">Sistem Informasi Unit Kesehatan Sekolah</p>
    </div>
@endsection
