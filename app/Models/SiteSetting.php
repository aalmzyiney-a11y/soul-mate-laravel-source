<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /** القيم الافتراضية عند غياب أي مفتاح من قاعدة البيانات. */
    public static function defaults(): array
    {
        return [
            'brand_name' => 'Soul Mate',
            'brand_sub' => 'Café & Restaurant',
            'brand_arabic' => 'كافيه ومطعم',
            'instagram' => 'https://www.instagram.com/cafe_soul_mate/',
            'logo_path' => 'images/soul-mate-logo.webp',
            'currency_symbol' => '',
            'currency_placement' => 'after',
            'currency_digits' => 'west',
            'color_teal' => '#115C61',
            'color_gold' => '#D9BD6E',
            'color_deep' => '#073E43',
            'color_ink' => '#102E30',
            'color_cream' => '#FAF4E8',
            'color_ivory' => '#FFFDF8',
            'notice_text' => 'الصور مولّدة بالذكاء الاصطناعي للتوضيح وليست صورًا فعلية من الكافيه.',
            'copy_kicker' => 'أهلاً فيكم في Soul Mate',
            'copy_hero_cta' => 'شوف المنيو',
            'copy_menu_link_label' => 'بالمنيو',
            'copy_featured_title' => 'مختاراتنا',
            'copy_featured_sub' => 'أصناف مختارة من أقسام المنيو — اضغط على أي صنف لتشوفه بمكانه بالمنيو الكامل.',
            'copy_drinks_title' => 'المشروبات',
            'copy_drinks_sub' => 'اسحب بإصبعك يمين أو شمال لتشوف المشروب اللي بعده، أو اختر من القائمة تحت.',
            'copy_menu_title' => 'المنيو',
            'copy_menu_sub' => 'كل الأقسام والأصناف والأسعار كما هي بالمنيو المطبوع.',
            'copy_search_placeholder' => 'ابحث عن صنف… مثال: موهيتو',
            'copy_search_empty' => 'لا توجد نتائج مطابقة',
            'copy_search_empty_text' => 'ما لقينا صنف بهالاسم.',
            'copy_footer_note' => 'الأسعار كما هي بالمنيو المطبوع.',
            'copy_sold_out_badge' => 'نفدت الكمية',
            'copy_preview_label' => 'معاينة',
            'drinks_enabled' => '1',
        ];
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        if ($value !== null) {
            return $value;
        }

        return $default ?? (static::defaults()[$key] ?? null);
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** كل الإعدادات كمصفوفة مفتاح/قيمة مدمجة مع الافتراضيات. */
    public static function allValues(): array
    {
        return array_merge(static::defaults(), static::query()->pluck('value', 'key')->all());
    }
}
