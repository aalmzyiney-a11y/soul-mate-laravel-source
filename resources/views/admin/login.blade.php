@extends('admin.layout')

@section('title', 'تسجيل الدخول')

@section('content')
    <section class="card login-card">
        <h1>تسجيل دخول المدير</h1>
        <form method="post" action="{{ route('admin.login.attempt') }}">
            @csrf
            <label>البريد الإلكتروني
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" dir="ltr">
            </label>
            <label>كلمة المرور
                <input type="password" name="password" required autocomplete="current-password" dir="ltr">
            </label>
            <label class="check">
                <input type="checkbox" name="remember" value="1"> تذكّرني
            </label>
            <button type="submit" class="btn btn-primary btn-block">دخول</button>
        </form>
    </section>
@endsection
