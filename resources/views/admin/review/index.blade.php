@extends('admin.layout')

@section('title', 'قائمة المراجعة')

@section('content')
    <h1>قائمة المراجعة</h1>
    <p>هذه الأصناف لم تُقرأ أسماؤها بوضوح من المنيو المطبوع، وهي مخفية عن الزوار.
        أدخل الاسم المؤكد ثم اختر أن يصبح الصنف مسودة أو ظاهرًا مباشرة.</p>

    @forelse ($items as $item)
        <section class="card">
            <h2>{{ $item->review_clue ?: $item->name }}</h2>
            <p class="muted">
                القسم: {{ $item->category?->name }} —
                السعر الحالي: {{ $item->price }} —
                الموضع: {{ $item->sort_order }} —
                <span dir="ltr">{{ $item->slug }}</span>
            </p>

            <form method="post" action="{{ route('admin.review.confirm', $item) }}" class="grid-2">
                @csrf
                <label>الاسم المؤكد
                    <input type="text" name="verified_name" value="{{ old('verified_name') }}" required
                           placeholder="اكتب الاسم الصحيح كما في المنيو">
                </label>
                <label>السعر
                    <input type="number" name="price" value="{{ $item->price }}" required min="0" step="0.01">
                </label>
                <label>الحالة بعد التأكيد
                    <select name="target_status" required>
                        <option value="draft">مسودة (يبقى مخفيًا حتى تراجعه)</option>
                        <option value="visible">ظاهر للزوار مباشرة</option>
                    </select>
                </label>
                <div class="form-actions">
                    <button class="btn btn-primary">تأكيد الصنف</button>
                </div>
            </form>

            <form method="post" action="{{ route('admin.review.destroy', $item) }}"
                  onsubmit="return confirm('حذف هذا الصنف نهائيًا؟')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-small">رفض وحذف</button>
            </form>
        </section>
    @empty
        <section class="card">
            <p>لا توجد أصناف بانتظار المراجعة. كل شيء مؤكد.</p>
        </section>
    @endforelse
@endsection
