@extends('admin.layout')

@section('title', $category->exists ? 'تعديل قسم' : 'إضافة قسم')

@section('content')
    <h1>{{ $category->exists ? 'تعديل قسم' : 'إضافة قسم' }}</h1>

    <section class="card">
        <form method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <label>الاسم
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            </label>
            <label>المعرّف (slug)
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required dir="ltr" pattern="[A-Za-z0-9_-]+">
            </label>
            <label>الأيقونة (اختياري)
                <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" dir="ltr">
            </label>
            <label>الترتيب
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0">
            </label>
            <label class="check">
                <input type="checkbox" name="is_drink" value="1" @checked(old('is_drink', $category->is_drink))>
                قسم مشروبات
            </label>
            <label class="check">
                <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $category->is_visible))>
                ظاهر للزوار
            </label>

            <div class="form-actions">
                <button class="btn btn-primary">حفظ</button>
                <a class="btn" href="{{ route('admin.categories.index') }}">رجوع</a>
            </div>
        </form>
    </section>
@endsection
