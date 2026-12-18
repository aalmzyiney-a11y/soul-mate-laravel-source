@extends('admin.layout')

@section('title', 'الأصناف')

@section('content')
    <div class="page-head">
        <h1>الأصناف</h1>
        <a class="btn btn-primary" href="{{ route('admin.items.create') }}">إضافة صنف</a>
    </div>

    <section class="card">
        <form method="get" action="{{ route('admin.items.index') }}" class="filters">
            <label>بحث
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="اسم الصنف أو المعرّف">
            </label>
            <label>القسم
                <select name="category_id">
                    <option value="">كل الأقسام</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>الحالة
                <select name="status">
                    <option value="">كل الحالات</option>
                    @foreach (['visible' => 'ظاهر', 'hidden' => 'مخفي', 'sold_out' => 'نفدت الكمية', 'draft' => 'مسودة', 'needs_review' => 'بانتظار المراجعة'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn-primary">تصفية</button>
            <a class="btn" href="{{ route('admin.items.index') }}">مسح</a>
        </form>
    </section>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>الصورة</th><th>الاسم</th><th>القسم</th><th>السعر</th>
                    <th>الحالة</th><th>الترتيب</th><th>إجراءات</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>
                            @if ($item->image)
                                <img class="thumb" src="{{ asset($item->image) }}" alt="{{ $item->alt ?: $item->name }}">
                            @else
                                <span class="no-image">بدون صورة</span>
                            @endif
                        </td>
                        <td>
                            {{ $item->name }}
                            <small class="muted" dir="ltr">{{ $item->slug }}</small>
                        </td>
                        <td>{{ $item->category?->name }}</td>
                        <td>{{ $item->price }}</td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                        <td>
                            <span class="order-num">{{ $item->sort_order }}</span>
                            <form method="post" action="{{ route('admin.items.move', $item) }}" class="inline-form">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button class="btn btn-small" aria-label="نقل لأعلى">↑</button>
                            </form>
                            <form method="post" action="{{ route('admin.items.move', $item) }}" class="inline-form">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button class="btn btn-small" aria-label="نقل لأسفل">↓</button>
                            </form>
                        </td>
                        <td class="actions">
                            <a class="btn btn-small" href="{{ route('admin.items.edit', $item) }}">تعديل</a>
                            <form method="post" action="{{ route('admin.items.destroy', $item) }}" class="inline-form"
                                  onsubmit="return confirm('حذف هذا الصنف نهائيًا؟')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-small btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">لا توجد أصناف مطابقة.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    </section>
@endsection
