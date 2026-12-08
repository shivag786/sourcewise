@extends('admin.layout')
@section('title', 'Sign in')

@section('content')
    <div class="auth">
        <div class="auth-brand">
            <span class="brand"><span class="mark">S</span><span>Sourcewise<small>Website admin</small></span></span>
            <div>
                <h2>Your whole website, in one place.</h2>
                <p>Update services, case studies, FAQs and settings without touching any code.</p>
            </div>
            <small>&copy; {{ date('Y') }} Sourcewise</small>
        </div>

        <div class="auth-form">
            <form method="POST" action="{{ route('admin.login.attempt') }}" class="form">
                @csrf
                <div>
                    <h1>Sign in</h1>
                    <p class="sub">Use your admin email and password.</p>
                </div>
                <x-admin.input name="email" label="Email" type="email" required autofocus />
                <x-admin.input name="password" label="Password" type="password" required />
                <x-admin.checkbox name="remember" label="Keep me signed in" />
                <button class="btn block">Sign in</button>
            </form>
        </div>
    </div>
@endsection
