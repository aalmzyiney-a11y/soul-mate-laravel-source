@extends('admin.layout')

@section('title', $item->exists ? 'تعديل صنف' : 'إضافة صنف')

@section('content')
    <h1>{{ $item->exists ? 'تعديل صنف' : 'إضافة صنف' }}</h1>

    <section class="card">
        <form method="post" enctype="multipart/form-data"
              action="{{ $item->exists ? route('admin.items.update', $item) : route('admin.items.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="grid-2">
                <label>الاسم
                    <input type="text" name="name" value="{{ old('name', $item->name) }}" required>
                </label>
                <label>الاسم الثاني (اختياري)
                    <input type="text" name="name2" value="{{ old('name2', $item->name2) }}">
                </label>
                <label>القسم
                    <select name="category_id" required>
                        <option value="">— اختر القسم —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>المعرّف (slug)
                    <input type="text" name="slug" value="{{ old('slug', $item->slug) }}" required dir="ltr" pattern="[A-Za-z0-9_-]+">
                </label>
                <label>السعر
                    <input type="number" name="price" value="{{ old('price', $item->price) }}" required min="0" step="0.01">
                </label>
                <label>الحالة
                    <select name="status" required>
                        @foreach (['visible' => 'ظاهر', 'hidden' => 'مخفي', 'sold_out' => 'نفدت الكمية', 'draft' => 'مسودة', 'needs_review' => 'بانتظار المراجعة'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $item->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>الترتيب داخل القسم
                    <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}" min="0">
                </label>
                <label>النص البديل للصورة
                    <input type="text" name="alt" value="{{ old('alt', $item->alt) }}">
                </label>
            </div>

            <label>الوصف (اختياري)
                <textarea name="description" rows="3">{{ old('description', $item->description) }}</textarea>
            </label>

            @if ($item->review_clue)
                <label>دليل المراجعة
                    <input type="text" name="review_clue" value="{{ old('review_clue', $item->review_clue) }}">
                </label>
            @endif

            <div class="image-field">
                @if ($item->image)
                    <img class="preview" src="{{ asset($item->image) }}" alt="{{ $item->alt ?: $item->name }}">
                    <small class="muted" dir="ltr">{{ $item->image }}</small>
                @endif
                <label>رفع صورة جديدة (حتى 4MB)
                    <input type="file" name="image_file" accept="image/*">
                </label>
                <label>أو مسار صورة موجودة داخل public
                    <input type="text" name="image" value="{{ old('image', $item->image) }}" dir="ltr" placeholder="images/cold-mango.webp">
                </label>
                @if ($item->image)
                    <label class="check">
                        <input type="checkbox" name="remove_image" value="1"> إزالة الصورة الحالية
                    </label>
                @endif
            </div>

            <div class="form-actions">
                <button class="btn btn-primary">حفظ</button>
                <a class="btn" href="{{ route('admin.items.index') }}">رجوع</a>
            </div>
        </form>
    </section>

    @if ($item->exists)
        <section class="card">
            <h2>متغيرات الصنف</h2>
            <p class="muted">مثل الحجم أو النكهة، ولكل متغير سعره الخاص.</p>

            @forelse ($item->variants as $variant)
                <form method="post" enctype="multipart/form-data" class="variant-row"
                      action="{{ route('admin.items.variants.update', [$item, $variant]) }}">
                    @csrf
                    @method('PUT')
                    @if ($variant->image)
                        <img class="thumb" src="{{ asset($variant->image) }}" alt="{{ $variant->label }}">
                    @endif
                    <label>الاسم
                        <input type="text" name="label" value="{{ $variant->label }}" required>
                    </label>
                    <label>المعرّف
                        <input type="text" name="slug" value="{{ $variant->slug }}" dir="ltr">
                    </label>
                    <label>السعر
                        <input type="number" name="price" value="{{ $variant->price }}" required min="0" step="0.01">
                    </label>
                    <label>الترتيب
                        <input type="number" name="sort_order" value="{{ $variant->sort_order }}" min="0">
                    </label>
                    <label>صورة
                        <input type="file" name="image_file" accept="image/*">
                    </label>
                    <label class="check">
                        <input type="checkbox" name="is_visible" value="1" @checked($variant->is_visible)> ظاهر
                    </label>
                    @if ($variant->image)
                        <label class="check">
                            <input type="checkbox" name="remove_image" value="1"> إزالة الصورة
                        </label>
                    @endif
                    <button class="btn btn-small btn-primary">حفظ</button>
                </form>
                <form method="post" action="{{ route('admin.items.variants.destroy', [$item, $variant]) }}"
                      onsubmit="return confirm('حذف هذا المتغير؟')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-small btn-danger">حذف المتغير «{{ $variant->label }}»</button>
                </form>
            @empty
                <p>لا توجد متغيرات بعد.</p>
            @endforelse

            <h3>إضافة متغير</h3>
            <form method="post" enctype="multipart/form-data" class="variant-row"
                  action="{{ route('admin.items.variants.store', $item) }}">
                @csrf
                <label>الاسم
                    <input type="text" name="label" required placeholder="مثال: كبير">
                </label>
                <label>المعرّف (اختياري)
                    <input type="text" name="slug" dir="ltr">
                </label>
                <label>السعر
                    <input type="number" name="price" required min="0" step="0.01">
                </label>
                <label>الترتيب
                    <input type="number" name="sort_order" min="0">
                </label>
                <label>صورة
                    <input type="file" name="image_file" accept="image/*">
                </label>
                <label class="check">
                    <input type="checkbox" name="is_visible" value="1" checked> ظاهر
                </label>
                <button class="btn btn-primary">إضافة المتغير</button>
            </form>
        </section>
    @endif
@endsection
