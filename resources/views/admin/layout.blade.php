<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة الإدارة') — Soul Mate</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('images/soul-mate-logo.webp') }}" alt="Soul Mate">
        <span>Soul Mate<small>لوحة الإدارة</small></span>
    </a>
    @auth
        <form method="post" action="{{ route('admin.logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn btn-ghost">تسجيل الخروج</button>
        </form>
    @endauth
</header>

@auth
    <nav class="mainnav">
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>الرئيسية</a>
        <a href="{{ route('admin.categories.index') }}" @class(['active' => request()->routeIs('admin.categories.*')])>الأقسام</a>
        <a href="{{ route('admin.items.index') }}" @class(['active' => request()->routeIs('admin.items.*')])>الأصناف</a>
        <a href="{{ route('admin.review.index') }}" @class(['active' => request()->routeIs('admin.review.*')])>قائمة المراجعة</a>
        <a href="{{ route('admin.selections.index', 'hero') }}" @class(['active' => request()->routeIs('admin.selections.*') && request()->route('type') === 'hero'])>الهيرو</a>
        <a href="{{ route('admin.selections.index', 'drinks') }}" @class(['active' => request()->routeIs('admin.selections.*') && request()->route('type') === 'drinks'])>المشروبات</a>
        <a href="{{ route('admin.selections.index', 'featured') }}" @class(['active' => request()->routeIs('admin.selections.*') && request()->route('type') === 'featured'])>المميزة</a>
        <a href="{{ route('admin.settings.index') }}" @class(['active' => request()->routeIs('admin.settings.*')])>الإعدادات</a>
        <a href="{{ route('admin.password.edit') }}" @class(['active' => request()->routeIs('admin.password.*')])>كلمة المرور</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">عرض الموقع</a>
    </nav>
@endauth

<main class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
