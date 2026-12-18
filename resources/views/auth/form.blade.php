@extends('layouts.plain')
@section('title', $register ? 'Daftar Akun' : 'Login')

@section('content')
    <main class="page auth">
        <form method="POST" action="{{ $register ? route('register') : route('login') }}">
            @csrf
            <h1 style="font-size:var(--head)">{{ $register ? 'Daftar Akun' : 'Login' }}</h1>
            @if (session('success'))<p role="status" class="alert">{{ session('success') }}</p>@endif
            @foreach ($errors->all() as $error)<p role="alert" class="alert bad">{{ $error }}</p>@endforeach
            <label class="field">Email
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </label>
            <label class="field">Password
                <input type="password" name="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}" @if ($register) minlength="8" aria-describedby="pw-rule" @endif>
            </label>
            @if ($register)
                <p id="pw-rule" class="muted">Minimal 8 karakter.</p>
                <label class="field">Ulangi Password
                    <input type="password" name="password_confirmation" required autocomplete="new-password">
                </label>
            @endif
            <button class="btn">{{ $register ? 'Daftar' : 'Masuk' }}</button>
            <p><a href="{{ $register ? route('login') : route('register') }}">{{ $register ? 'Sudah punya akun? Login' : 'Belum punya akun? Daftar' }}</a></p>
        </form>
        <img src="{{ asset('assets/watergate-nightclub-berlin-led-lights.jpg') }}" alt="Langit-langit lampu LED berwarna di ruang konser">
    </main>
@endsection
