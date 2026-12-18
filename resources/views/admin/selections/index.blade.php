@extends('admin.layout')

@section('title', $title)

@section('content')
    <h1>{{ $title }}</h1>

    <section class="card">
        <h2>الإضافة</h2>
        <form method="post" action="{{ route('admin.selections.store', $type) }}" class="filters">
            @csrf
            <label>اختر صنفًا
                <select name="menu_item_id" required>
                    <option value="">— اختر —</option>
                    @foreach ($categories as $category)
                        @php $group = $candidates->where('category_id', $category->id); @endphp
                        @if ($group->isNotEmpty())
                            <optgroup label="{{ $category->name }}">
                                @foreach ($group as $candidate)
                                    <option value="{{ $candidate->id }}">
                                        {{ $candidate->name }} — {{ $candidate->price }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                </select>
            </label>
            <button class="btn btn-primary">إضافة</button>
        </form>
    </section>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>الترتيب</th><th>الصورة</th><th>الصنف</th><th>القسم</th><th>السعر</th><th>الحالة</th><th>إجراءات</th></tr>
                </thead>
                <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>
                            <span class="order-num">{{ $row->sort_order }}</span>
                            <form method="post" action="{{ route('admin.selections.move', [$type, $row->id]) }}" class="inline-form">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button class="btn btn-small" aria-label="نقل لأعلى">↑</button>
                            </form>
                            <form method="post" action="{{ route('admin.selections.move', [$type, $row->id]) }}" class="inline-form">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button class="btn btn-small" aria-label="نقل لأسفل">↓</button>
                            </form>
                        </td>
                        <td>
                            @if ($row->item?->image)
                                <img class="thumb" src="{{ asset($row->item->image) }}" alt="{{ $row->item->alt ?: $row->item->name }}">
                            @else
                                <span class="no-image">بدون صورة</span>
                            @endif
                        </td>
                        <td>{{ $row->item?->name }}</td>
                        <td>{{ $row->item?->category?->name }}</td>
                        <td>{{ $row->item?->price }}</td>
                        <td>
                            <span class="badge {{ $row->is_visible ? 'badge-on' : 'badge-off' }}">
                                {{ $row->is_visible ? 'ظاهر' : 'مخفي' }}
                            </span>
                        </td>
                        <td class="actions">
                            <form method="post" action="{{ route('admin.selections.toggle', [$type, $row->id]) }}" class="inline-form">
                                @csrf
                                <button class="btn btn-small">{{ $row->is_visible ? 'إخفاء' : 'إظهار' }}</button>
                            </form>
                            <form method="post" action="{{ route('admin.selections.destroy', [$type, $row->id]) }}" class="inline-form"
                                  onsubmit="return confirm('إزالة هذا الصنف من القائمة؟')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-small btn-danger">إزالة</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">القائمة فارغة. أضف صنفًا من الأعلى.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
