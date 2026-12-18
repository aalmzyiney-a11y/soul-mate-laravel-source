@extends('admin.layout')

@section('title', 'الرئيسية')

@section('content')
    <h1>لوحة تحكم Soul Mate</h1>

    <div class="stats">
        <a class="stat" href="{{ route('admin.categories.index') }}">
            <strong>{{ $counts['categories'] }}</strong><span>قسم</span>
        </a>
        <a class="stat" href="{{ route('admin.items.index', ['status' => 'visible']) }}">
            <strong>{{ $counts['visible_items'] }}</strong><span>صنف ظاهر</span>
        </a>
        <a class="stat stat-alert" href="{{ route('admin.review.index') }}">
            <strong>{{ $counts['needs_review'] }}</strong><span>بانتظار المراجعة</span>
        </a>
        <a class="stat" href="{{ route('admin.selections.index', 'drinks') }}">
            <strong>{{ $counts['drink_slides'] }}</strong><span>شريحة مشروبات</span>
        </a>
        <a class="stat" href="{{ route('admin.selections.index', 'hero') }}">
            <strong>{{ $counts['hero_slides'] }}</strong><span>شريحة هيرو</span>
        </a>
        <a class="stat" href="{{ route('admin.selections.index', 'featured') }}">
            <strong>{{ $counts['featured_items'] }}</strong><span>صنف مميز</span>
        </a>
        <a class="stat" href="{{ route('admin.items.index', ['status' => 'sold_out']) }}">
            <strong>{{ $counts['sold_out'] }}</strong><span>نفدت الكمية</span>
        </a>
        <a class="stat" href="{{ route('admin.items.index') }}">
            <strong>{{ $counts['total_items'] }}</strong><span>كل الأصناف</span>
        </a>
    </div>

    @if ($reviewItems->isNotEmpty())
        <section class="card">
            <h2>أصناف بانتظار المراجعة</h2>
            <p>هذه الأصناف مخفية عن الزوار حتى تؤكد اسمها من قائمة المراجعة.</p>
            <ul class="plain-list">
                @foreach ($reviewItems as $item)
                    <li>
                        <span>{{ $item->review_clue ?: $item->name }} — {{ $item->category?->name }} — {{ $item->price }}</span>
                        <a class="btn btn-small" href="{{ route('admin.review.index') }}">مراجعة</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
