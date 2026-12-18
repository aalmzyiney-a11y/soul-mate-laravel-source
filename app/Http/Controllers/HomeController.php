<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DrinkSlide;
use App\Models\FeaturedItem;
use App\Models\HeroSlide;
use App\Models\SiteSetting;
use Illuminate\View\View;

/**
 * Visitor page: builds the CATALOG array consumed by public/js/site.js
 * plus the data Blade needs for the server-rendered (no-JS) fallback.
 *
 * Visibility rules enforced here (never trust the JS to hide things):
 *  - only is_visible categories;
 *  - only menu items with status "visible" or "sold_out"
 *    (hidden / draft / needs_review never reach the visitor,
 *    including hero, featured and drink scenes);
 *  - hero / featured / drink slides must themselves be is_visible.
 */
class HomeController extends Controller
{
    /** Item statuses allowed on the visitor page. */
    private const PUBLIC_STATUSES = ['visible', 'sold_out'];

    public function index(): View
    {
        $brand = [
            'name' => SiteSetting::get('brand_name') ?: 'Soul Mate',
            'sub' => SiteSetting::get('brand_sub') ?: 'Café & Restaurant',
            'arabic' => SiteSetting::get('brand_arabic') ?: 'كافيه ومطعم',
            'instagram' => $this->instagramUrl(),
        ];

        $copy = $this->copy();
        $currency = $this->currency();
        $drinksEnabled = $this->boolSetting('drinks_enabled', true);

        $categories = Category::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->with([
                'items' => fn ($q) => $q
                    ->whereIn('status', self::PUBLIC_STATUSES)
                    ->orderBy('sort_order')
                    ->with([
                        'variants' => fn ($v) => $v
                            ->where('is_visible', true)
                            ->orderBy('sort_order'),
                    ]),
            ])
            ->get();

        $catalog = [
            'brand' => $brand,
            'config' => [
                'currency' => $currency,
                'copy' => $copy,
                'drinksEnabled' => $drinksEnabled,
                'hero' => ['motion' => true, 'duration' => 660, 'revealX' => 50, 'revealY' => 92],
                'drinks' => [
                    'motion' => true,
                    'threshold' => 0.25,
                    'duration' => 560,
                    'parallax' => 1,
                    'ambient' => true,
                    'splitDir' => 'normal',
                ],
            ],
            'categories' => $categories->map(fn ($cat) => $this->categoryArray($cat))->all(),
            'hero' => $this->slideSlugs(HeroSlide::class),
            'featured' => $this->slideSlugs(FeaturedItem::class),
        ];

        // Drink scenes: drink_slides controls selection + order. When no
        // usable slide exists we omit drinkOrder entirely and site.js
        // falls back to "all items of drink categories".
        $drinkOrder = $this->drinkOrder();
        if ($drinkOrder !== []) {
            $catalog['drinkOrder'] = $drinkOrder;
        }

        $logoPath = SiteSetting::get('logo_path') ?: 'images/soul-mate-logo.webp';

        return view('home', [
            'catalog' => $catalog,
            'brand' => $brand,
            'copy' => $copy,
            'currency' => $currency,
            'categories' => $categories,
            'logoUrl' => asset(ltrim($logoPath, '/')),
            'noticeText' => SiteSetting::get('notice_text')
                ?: 'الصور مولّدة بالذكاء الاصطناعي للتوضيح وليست صورًا فعلية من الكافيه.',
            'cssVars' => $this->cssVars(),
        ]);
    }

    /** One category in the exact shape site.js expects. */
    private function categoryArray(Category $cat): array
    {
        $out = [
            'id' => $cat->slug,
            'name' => $cat->name,
            // Only drink categories get true; everything else false.
            'drink' => (bool) $cat->is_drink,
            'items' => $cat->items->map(fn ($item) => $this->itemArray($item))->all(),
        ];

        // site.js renders cat.icon as an <img src>; only pass real paths.
        if ($icon = $this->imageUrl($cat->icon)) {
            $out['icon'] = $icon;
        }

        return $out;
    }

    private function itemArray($item): array
    {
        $out = [
            'id' => $item->slug,
            'name' => $item->name,
        ];

        if (! empty($item->name2)) {
            $out['name2'] = $item->name2;
        }
        if (! empty($item->description)) {
            $out['desc'] = $item->description;
        }

        $out['price'] = $this->number($item->price);

        if ($item->status === 'sold_out') {
            $out['soldOut'] = true;
        }
        if ($image = $this->imageUrl($item->image)) {
            $out['image'] = $image;
        }

        $out['alt'] = $item->alt ?: $item->name;
        $out['variants'] = $item->variants->map(function ($variant) {
            $v = [
                'id' => $variant->slug,
                'label' => $variant->label,
                'price' => $this->number($variant->price),
            ];
            if ($image = $this->imageUrl($variant->image)) {
                $v['image'] = $image;
            }
            $v['alt'] = $variant->label;

            return $v;
        })->all();

        return $out;
    }

    /**
     * Ordered item slugs for hero / featured bands.
     * Sold-out items are passed through (site.js filters them out of
     * hero/featured); hidden-status items and items in hidden
     * categories are excluded here so they never reach the page.
     *
     * @param  class-string  $model  HeroSlide or FeaturedItem
     * @return string[]
     */
    private function slideSlugs(string $model): array
    {
        return $model::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->with('item.category')
            ->get()
            ->filter(fn ($slide) => $slide->item
                && in_array($slide->item->status, self::PUBLIC_STATUSES, true)
                && $slide->item->category
                && $slide->item->category->is_visible)
            ->map(fn ($slide) => $slide->item->slug)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Ordered drink-scene slugs from drink_slides: visible slide,
     * item visible/sold_out, in a visible drink category.
     * (site.js additionally drops sold-out items from the scenes,
     * matching its previous behaviour.)
     *
     * @return string[]
     */
    private function drinkOrder(): array
    {
        return DrinkSlide::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->with('item.category')
            ->get()
            ->filter(fn ($slide) => $slide->item
                && in_array($slide->item->status, self::PUBLIC_STATUSES, true)
                && $slide->item->category
                && $slide->item->category->is_visible
                && $slide->item->category->is_drink)
            ->map(fn ($slide) => $slide->item->slug)
            ->unique()
            ->values()
            ->all();
    }

    /** Copy texts from copy_* settings, defaulting to the approved static menu. */
    private function copy(): array
    {
        $defaults = [
            'kicker' => ['copy_kicker', 'أهلاً فيكم في Soul Mate'],
            'heroCta' => ['copy_hero_cta', 'شوف المنيو'],
            'menuLinkLabel' => ['copy_menu_link_label', 'بالمنيو'],
            'featuredTitle' => ['copy_featured_title', 'مختاراتنا'],
            'featuredSub' => ['copy_featured_sub', 'أصناف مختارة من أقسام المنيو — اضغط على أي صنف لتشوفه بمكانه بالمنيو الكامل.'],
            'drinksTitle' => ['copy_drinks_title', 'المشروبات'],
            'drinksSub' => ['copy_drinks_sub', 'اسحب بإصبعك يمين أو شمال لتشوف المشروب اللي بعده، أو اختر من القائمة تحت.'],
            'menuTitle' => ['copy_menu_title', 'المنيو'],
            'menuSub' => ['copy_menu_sub', 'كل الأقسام والأصناف والأسعار كما هي بالمنيو المطبوع.'],
            'searchPlaceholder' => ['copy_search_placeholder', 'ابحث عن صنف… مثال: موهيتو'],
            'searchEmpty' => ['copy_search_empty', 'لا توجد نتائج مطابقة'],
            'searchEmptyText' => ['copy_search_empty_text', 'ما لقينا صنف بهالاسم.'],
            'footerNote' => ['copy_footer_note', 'الأسعار كما هي بالمنيو المطبوع.'],
            'soldOutBadge' => ['copy_sold_out_badge', 'نفدت الكمية'],
            'previewLabel' => ['copy_preview_label', 'معاينة'],
        ];

        $copy = [];
        foreach ($defaults as $key => [$setting, $default]) {
            // ?? (not ?:) so an admin can intentionally blank a text.
            $copy[$key] = SiteSetting::get($setting) ?? $default;
        }

        return $copy;
    }

    private function currency(): array
    {
        $placement = SiteSetting::get('currency_placement');
        $digits = SiteSetting::get('currency_digits');

        return [
            'symbol' => (string) (SiteSetting::get('currency_symbol') ?? ''),
            'placement' => in_array($placement, ['before', 'after'], true) ? $placement : 'after',
            'digits' => in_array($digits, ['west', 'arab'], true) ? $digits : 'west',
        ];
    }

    /**
     * Colour overrides mapped onto the :root variables in site.css
     * (--teal, --teal-deep, --ink, --gold, --cream, --ivory).
     * Only valid hex values pass, so a setting can never break out
     * of the inline <style> block. --price follows --teal, as in site.css.
     *
     * @return array<string, string> CSS variable => hex colour
     */
    private function cssVars(): array
    {
        $map = [
            'color_teal' => '--teal',
            'color_deep' => '--teal-deep',
            'color_ink' => '--ink',
            'color_gold' => '--gold',
            'color_cream' => '--cream',
            'color_ivory' => '--ivory',
        ];

        $vars = [];
        foreach ($map as $setting => $var) {
            $value = trim((string) SiteSetting::get($setting));
            if (preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value)) {
                $vars[$var] = $value;
            }
        }
        if (isset($vars['--teal'])) {
            $vars['--price'] = $vars['--teal'];
        }

        return $vars;
    }

    private function instagramUrl(): string
    {
        $url = trim((string) (SiteSetting::get('instagram') ?? SiteSetting::get('instagram_url')));

        return preg_match('#^https?://#i', $url)
            ? $url
            : 'https://www.instagram.com/cafe_soul_mate/';
    }

    private function boolSetting(string $key, bool $default): bool
    {
        $value = SiteSetting::get($key);
        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $default;
    }

    /** Public-relative image path => absolute asset URL, or null. */
    private function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '' || ! preg_match('#\.(?:svg|png|webp|jpe?g|gif|avif)$#i', $path)) {
            return null;
        }

        return asset(ltrim($path, '/'));
    }

    /** Numeric price for JSON: int when whole, float otherwise. */
    private function number($value): int|float
    {
        $float = (float) ($value ?? 0);

        return floor($float) === $float ? (int) $float : $float;
    }
}
