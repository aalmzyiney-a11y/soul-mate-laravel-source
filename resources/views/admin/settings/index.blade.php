@extends('admin.layout')

@section('title', 'الإعدادات')

@section('content')
    <h1>إعدادات الموقع</h1>

    <form method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <section class="card">
            <h2>الهوية</h2>
            <div class="grid-2">
                <label>اسم العلامة
                    <input type="text" name="brand_name" value="{{ old('brand_name', $settings['brand_name']) }}">
                </label>
                <label>الوصف الإنجليزي
                    <input type="text" name="brand_sub" value="{{ old('brand_sub', $settings['brand_sub']) }}">
                </label>
                <label>الوصف العربي
                    <input type="text" name="brand_arabic" value="{{ old('brand_arabic', $settings['brand_arabic']) }}">
                </label>
                <label>رابط إنستغرام
                    <input type="url" name="instagram" value="{{ old('instagram', $settings['instagram']) }}" dir="ltr">
                </label>
            </div>

            <div class="image-field">
                @if (! empty($settings['logo_path']))
                    <img class="preview logo-preview" src="{{ asset($settings['logo_path']) }}" alt="الشعار الحالي">
                    <small class="muted" dir="ltr">{{ $settings['logo_path'] }}</small>
                @endif
                <label>رفع شعار جديد (حتى 4MB)
                    <input type="file" name="logo_file" accept="image/*">
                </label>
                <label>أو مسار الشعار داخل public
                    <input type="text" name="logo_path" value="{{ old('logo_path', $settings['logo_path']) }}" dir="ltr">
                </label>
                <label class="check">
                    <input type="checkbox" name="remove_logo" value="1"> إزالة الشعار
                </label>
            </div>
        </section>

        <section class="card">
            <h2>الألوان</h2>
            <div class="grid-2">
                @foreach ([
                    'color_teal' => 'الأخضر المزرقّ الأساسي',
                    'color_gold' => 'الذهبي',
                    'color_deep' => 'العميق',
                    'color_ink' => 'الحبر (النص)',
                    'color_cream' => 'الكريمي',
                    'color_ivory' => 'العاجي',
                ] as $key => $label)
                    <label>{{ $label }}
                        <span class="color-field">
                            <input type="color" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}">
                            <span dir="ltr">{{ $settings[$key] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </section>

        <section class="card">
            <h2>العملة والمشروبات</h2>
            <div class="grid-2">
                <label>رمز العملة (اتركه فارغًا لإخفائه)
                    <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol']) }}">
                </label>
                <label>موضع الرمز
                    <select name="currency_placement">
                        <option value="after" @selected(old('currency_placement', $settings['currency_placement']) === 'after')>بعد السعر</option>
                        <option value="before" @selected(old('currency_placement', $settings['currency_placement']) === 'before')>قبل السعر</option>
                    </select>
                </label>
                <label>الأرقام
                    <select name="currency_digits">
                        <option value="west" @selected(old('currency_digits', $settings['currency_digits']) === 'west')>غربية 123</option>
                        <option value="arab" @selected(old('currency_digits', $settings['currency_digits']) === 'arab')>عربية ١٢٣</option>
                    </select>
                </label>
            </div>
            <label class="check">
                <input type="checkbox" name="drinks_enabled" value="1" @checked(old('drinks_enabled', $settings['drinks_enabled']) === '1')>
                إظهار قسم المشروبات في الصفحة
            </label>
            <label>نص التنبيه
                <textarea name="notice_text" rows="2">{{ old('notice_text', $settings['notice_text']) }}</textarea>
            </label>
        </section>

        <section class="card">
            <h2>نصوص الصفحة</h2>
            <div class="grid-2">
                @foreach ([
                    'copy_kicker' => 'سطر الترحيب',
                    'copy_hero_cta' => 'زر الهيرو',
                    'copy_menu_link_label' => 'نص رابط المنيو',
                    'copy_featured_title' => 'عنوان المميزة',
                    'copy_featured_sub' => 'وصف المميزة',
                    'copy_drinks_title' => 'عنوان المشروبات',
                    'copy_drinks_sub' => 'وصف المشروبات',
                    'copy_menu_title' => 'عنوان المنيو',
                    'copy_menu_sub' => 'وصف المنيو',
                    'copy_search_placeholder' => 'نص خانة البحث',
                    'copy_search_empty' => 'عنوان لا نتائج',
                    'copy_search_empty_text' => 'نص لا نتائج',
                    'copy_footer_note' => 'ملاحظة التذييل',
                    'copy_sold_out_badge' => 'شارة نفدت الكمية',
                    'copy_preview_label' => 'نص المعاينة',
                ] as $key => $label)
                    <label>{{ $label }}
                        <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}">
                    </label>
                @endforeach
            </div>
        </section>

        <div class="form-actions">
            <button class="btn btn-primary">حفظ الإعدادات</button>
        </div>
    </form>
@endsection
