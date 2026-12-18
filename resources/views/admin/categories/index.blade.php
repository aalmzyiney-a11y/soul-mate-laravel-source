@extends('admin.layout')

@section('title', 'الأقسام')

@section('content')
    <div class="page-head">
        <h1>الأقسام</h1>
        <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">إضافة قسم</a>
    </div>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>الترتيب</th><th>الاسم</th><th>المعرّف</th><th>الأصناف</th>
                    <th>مشروبات؟</th><th>الحالة</th><th>إجراءات</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <span class="order-num">{{ $category->sort_order }}</span>
                            <form method="post" action="{{ route('admin.categories.move', $category) }}" class="inline-form">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button class="btn btn-small" title="لأعلى" aria-label="نقل لأعلى">↑</button>
                            </form>
                            <form method="post" action="{{ route('admin.categories.move', $category) }}" class="inline-form">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button class="btn btn-small" title="لأسفل" aria-label="نقل لأسفل">↓</button>
                            </form>
                        </td>
                        <td>{{ $category->name }}</td>
                        <td dir="ltr">{{ $category->slug }}</td>
                        <td>{{ $category->items_count }}</td>
                        <td>{{ $category->is_drink ? 'نعم' : 'لا' }}</td>
                        <td>
                            <span class="badge {{ $category->is_visible ? 'badge-on' : 'badge-off' }}">
                                {{ $category->is_visible ? 'ظاهر' : 'مخفي' }}
                            </span>
                        </td>
                        <td class="actions">
                            <a class="btn btn-small" href="{{ route('admin.categories.edit', $category) }}">تعديل</a>
                            <a class="btn btn-small" href="{{ route('admin.items.index', ['category_id' => $category->id]) }}">أصنافه</a>
                            <form method="post" action="{{ route('admin.categories.toggle', $category) }}" class="inline-form">
                                @csrf
                                <button class="btn btn-small">{{ $category->is_visible ? 'إخفاء' : 'إظهار' }}</button>
                            </form>
                            <details class="delete-box">
                                <summary class="btn btn-small btn-danger">حذف</summary>
                                <form method="post" action="{{ route('admin.categories.destroy', $category) }}">
                                    @csrf
                                    @method('DELETE')
                                    @if ($category->items_count > 0)
                                        <p>هذا القسم يحتوي على {{ $category->items_count }} صنفًا.</p>
                                        <label>نقل الأصناف إلى قسم آخر (اختياري)
                                            <select name="move_to_category_id">
                                                <option value="">— حذف الأصناف مع القسم —</option>
                                                @foreach ($categories as $other)
                                                    @if ($other->id !== $category->id)
                                                        <option value="{{ $other->id }}">{{ $other->name }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="check">
                                            <input type="checkbox" name="confirm_delete_items" value="1" required>
                                            أؤكد حذف القسم
                                        </label>
                                    @endif
                                    <button class="btn btn-danger btn-small">تأكيد الحذف</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">لا توجد أقسام بعد.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
