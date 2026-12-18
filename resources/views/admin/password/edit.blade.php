@extends('admin.layout')

@section('title', 'تغيير كلمة المرور')

@section('content')
    <h1>تغيير كلمة المرور</h1>

    <section class="card">
        <form method="post" action="{{ route('admin.password.update') }}">
            @csrf
            @method('PUT')
            <label>كلمة المرور الحالية
                <input type="password" name="current_password" required autocomplete="current-password" dir="ltr">
            </label>
            <label>كلمة المرور الجديدة (8 أحرف على الأقل)
                <input type="password" name="password" required minlength="8" autocomplete="new-password" dir="ltr">
            </label>
            <label>تأكيد كلمة المرور الجديدة
                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" dir="ltr">
            </label>
            <button class="btn btn-primary">حفظ كلمة المرور</button>
        </form>
    </section>
@endsection
