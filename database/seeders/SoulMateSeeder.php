<?php
namespace Database\Seeders;
use App\Models\{Category, DrinkSlide, FeaturedItem, HeroSlide, MenuItem, SiteSetting};
use Illuminate\Database\Seeder;
// بذرة Soul Mate: الإعدادات والأقسام والأصناف والشرائح — آمنة لإعادة التشغيل (updateOrCreate)
class SoulMateSeeder extends Seeder
{
    public function run(): void
    {
        // إعدادات الموقع
        $settings = [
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
        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // الأقسام الأحد عشر (أول ثلاثة أقسام مشروبات)
        $categories = [
            ['slug' => 'cold', 'name' => 'المشروبات الباردة', 'icon' => null, 'is_drink' => true, 'is_visible' => true, 'sort_order' => 1],
            ['slug' => 'hot', 'name' => 'المشروبات الساخنة', 'icon' => null, 'is_drink' => true, 'is_visible' => true, 'sort_order' => 2],
            ['slug' => 'soda', 'name' => 'المشروبات المعدنية والغازية', 'icon' => null, 'is_drink' => true, 'is_visible' => true, 'sort_order' => 3],
            ['slug' => 'desserts', 'name' => 'الحلويات', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 4],
            ['slug' => 'salads-west', 'name' => 'السلطات الغربية', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 5],
            ['slug' => 'salads-east', 'name' => 'السلطات الشرقية', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 6],
            ['slug' => 'appetizers', 'name' => 'المقبلات', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 7],
            ['slug' => 'sandwiches', 'name' => 'السندوتشات', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 8],
            ['slug' => 'light', 'name' => 'الوجبات الخفيفة', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 9],
            ['slug' => 'mains', 'name' => 'الوجبات الرئيسية', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 10],
            ['slug' => 'argila', 'name' => 'الارجيلة', 'icon' => null, 'is_drink' => false, 'is_visible' => true, 'sort_order' => 11],
        ];
        $categoryIds = [];
        foreach ($categories as $row) {
            $categoryIds[$row['slug']] = Category::updateOrCreate(['slug' => $row['slug']], $row)->id;
        }

        // الأصناف: 84 صنفًا ظاهرًا بصوره + 7 أصناف بانتظار المراجعة في مواضعها الأصلية
        $items = [
            ['category' => 'cold', 'slug' => 'cold-mango', 'name' => 'مانجا', 'price' => 20, 'image' => 'images/cold-mango.webp', 'alt' => 'مانجا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'cold', 'slug' => 'cold-pomegranate', 'name' => 'رمان', 'price' => 20, 'image' => 'images/cold-pomegranate.webp', 'alt' => 'رمان', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'cold', 'slug' => 'cold-lemon-mint', 'name' => 'ليمون بالنعناع', 'price' => 20, 'image' => 'images/cold-lemon-mint.webp', 'alt' => 'ليمون بالنعناع', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'cold', 'slug' => 'cold-guava', 'name' => 'جوافة', 'price' => 20, 'image' => 'images/cold-guava.webp', 'alt' => 'جوافة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'cold', 'slug' => 'cold-pineapple', 'name' => 'اناناس', 'price' => 20, 'image' => 'images/cold-pineapple.webp', 'alt' => 'اناناس', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'cold', 'slug' => 'cold-fruit-cocktail', 'name' => 'كوكتيل فواكه', 'price' => 20, 'image' => 'images/cold-fruit-cocktail.webp', 'alt' => 'كوكتيل فواكه', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'cold', 'slug' => 'cold-avocado', 'name' => 'افوكادو', 'price' => 22, 'image' => 'images/cold-avocado.webp', 'alt' => 'افوكادو', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'cold', 'slug' => 'cold-iced-coffee', 'name' => 'ايس كوفي', 'price' => 22, 'image' => 'images/cold-iced-coffee.webp', 'alt' => 'ايس كوفي', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 8],
            ['category' => 'cold', 'slug' => 'cold-milkshake', 'name' => 'ميلك شيك بانواعه', 'price' => 25, 'image' => 'images/cold-milkshake.webp', 'alt' => 'ميلك شيك بانواعه', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 9],
            ['category' => 'cold', 'slug' => 'cold-fakhfakhina', 'name' => 'فخفخينا', 'price' => 22, 'image' => 'images/cold-fakhfakhina.webp', 'alt' => 'فخفخينا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 10],
            ['category' => 'cold', 'slug' => 'cold-mojito', 'name' => 'موهيتو', 'price' => 20, 'image' => 'images/cold-mojito.webp', 'alt' => 'موهيتو', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 11],
            ['category' => 'hot', 'slug' => 'hot-tea', 'name' => 'شاي', 'price' => 10, 'image' => 'images/hot-tea.webp', 'alt' => 'شاي', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'hot', 'slug' => 'hot-turkish-small', 'name' => 'قهوة تركي صغير', 'price' => 10, 'image' => 'images/hot-turkish-small.webp', 'alt' => 'قهوة تركي صغير', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'hot', 'slug' => 'hot-turkish-large', 'name' => 'قهوة تركي كبير', 'price' => 12, 'image' => 'images/hot-turkish-large.webp', 'alt' => 'قهوة تركي كبير', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'hot', 'slug' => 'hot-espresso-small', 'name' => 'اسبريسو صغير', 'price' => 12, 'image' => 'images/hot-espresso-small.webp', 'alt' => 'اسبريسو صغير', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'hot', 'slug' => 'hot-espresso-large', 'name' => 'اسبريسو كبير', 'price' => 14, 'image' => 'images/hot-espresso-large.webp', 'alt' => 'اسبريسو كبير', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'hot', 'slug' => 'hot-nescafe', 'name' => 'نسكافيه', 'price' => 12, 'image' => 'images/hot-nescafe.webp', 'alt' => 'نسكافيه', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'hot', 'slug' => 'hot-cappuccino', 'name' => 'كابتشينو', 'price' => 12, 'image' => 'images/hot-cappuccino.webp', 'alt' => 'كابتشينو', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'hot', 'slug' => 'hot-chocolate', 'name' => 'هوت شوكليت', 'price' => 12, 'image' => 'images/hot-chocolate.webp', 'alt' => 'هوت شوكليت', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 8],
            ['category' => 'hot', 'slug' => 'hot-herbs-honey', 'name' => 'زهورات بالعسل', 'price' => 10, 'image' => 'images/hot-herbs-honey.webp', 'alt' => 'زهورات بالعسل', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 9],
            ['category' => 'hot', 'slug' => 'hot-cafe-nutella', 'name' => 'كافيه نوتيلا', 'price' => 14, 'image' => 'images/hot-cafe-nutella.webp', 'alt' => 'كافيه نوتيلا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 10],
            ['category' => 'hot', 'slug' => 'pending-h11', 'name' => 'فيفر بالمكسرات والعسل', 'price' => 14, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'فيفر بالمكسرات والعسل', 'sort_order' => 11],
            ['category' => 'soda', 'slug' => 'soda-cola', 'name' => 'كوكا كولا', 'price' => 12, 'image' => 'images/soda-cola.webp', 'alt' => 'كوكا كولا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'soda', 'slug' => 'soda-sprite', 'name' => 'سبرايت', 'price' => 12, 'image' => 'images/soda-sprite.webp', 'alt' => 'سبرايت', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'soda', 'slug' => 'soda-fanta', 'name' => 'فانتا', 'price' => 12, 'image' => 'images/soda-fanta.webp', 'alt' => 'فانتا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'soda', 'slug' => 'soda-fayrouz', 'name' => 'فيروز', 'price' => 12, 'image' => 'images/soda-fayrouz.webp', 'alt' => 'فيروز', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'soda', 'slug' => 'soda-blue', 'name' => 'بلو', 'price' => 12, 'image' => 'images/soda-blue.webp', 'alt' => 'بلو', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'soda', 'slug' => 'soda-xl', 'name' => 'XL', 'price' => 12, 'image' => 'images/soda-xl.webp', 'alt' => 'XL', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'soda', 'slug' => 'soda-water-small', 'name' => 'مياه معدنية صغيرة', 'price' => 3, 'image' => 'images/soda-water-small.webp', 'alt' => 'مياه معدنية صغيرة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'soda', 'slug' => 'soda-water-large', 'name' => 'مياه معدنية كبيرة', 'price' => 5, 'image' => 'images/soda-water-large.webp', 'alt' => 'مياه معدنية كبيرة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 8],
            ['category' => 'desserts', 'slug' => 'dessert-cheesecake', 'name' => 'تشيز كيك', 'price' => 25, 'image' => 'images/dessert-cheesecake.webp', 'alt' => 'تشيز كيك', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'desserts', 'slug' => 'dessert-kunafa-nutella', 'name' => 'كنافة نوتيلا', 'price' => 25, 'image' => 'images/dessert-kunafa-nutella.webp', 'alt' => 'كنافة نوتيلا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'desserts', 'slug' => 'dessert-ice-cake', 'name' => 'ايس كيك', 'price' => 25, 'image' => 'images/dessert-ice-cake.webp', 'alt' => 'ايس كيك', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'desserts', 'slug' => 'dessert-nutella-cake', 'name' => 'كيك نوتيلا', 'price' => 30, 'image' => 'images/dessert-nutella-cake.webp', 'alt' => 'كيك نوتيلا', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'desserts', 'slug' => 'dessert-crepe', 'name' => 'كريب', 'price' => 30, 'image' => 'images/dessert-crepe.webp', 'alt' => 'كريب', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'desserts', 'slug' => 'dessert-crepe-mix', 'name' => 'كريب مكس', 'price' => 35, 'image' => 'images/dessert-crepe-mix.webp', 'alt' => 'كريب مكس', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'desserts', 'slug' => 'dessert-pancake', 'name' => 'بان كيك', 'price' => 30, 'image' => 'images/dessert-pancake.webp', 'alt' => 'بان كيك', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'desserts', 'slug' => 'dessert-pancake-mix', 'name' => 'بان كيك مكس', 'price' => 35, 'image' => 'images/dessert-pancake-mix.webp', 'alt' => 'بان كيك مكس', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 8],
            ['category' => 'desserts', 'slug' => 'dessert-umm-ali', 'name' => 'ام علي', 'price' => 35, 'image' => 'images/dessert-umm-ali.webp', 'alt' => 'ام علي', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 9],
            ['category' => 'salads-west', 'slug' => 'salad-greek', 'name' => 'سلطة يونانية', 'price' => 25, 'image' => 'images/salad-greek.webp', 'alt' => 'سلطة يونانية', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'salads-west', 'slug' => 'salad-caesar', 'name' => 'سلطة سيزر', 'price' => 25, 'image' => 'images/salad-caesar.webp', 'alt' => 'سلطة سيزر', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'salads-west', 'slug' => 'salad-caesar-chicken', 'name' => 'سلطة سيزر بالدجاج', 'price' => 28, 'image' => 'images/salad-caesar-chicken.webp', 'alt' => 'سلطة سيزر بالدجاج', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'salads-west', 'slug' => 'salad-french', 'name' => 'سلطة فرنسية', 'price' => 20, 'image' => 'images/salad-french.webp', 'alt' => 'سلطة فرنسية', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'salads-west', 'slug' => 'salad-fattoush', 'name' => 'سلطة فتوش', 'price' => 20, 'image' => 'images/salad-fattoush.webp', 'alt' => 'سلطة فتوش', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'salads-east', 'slug' => 'east-pickles', 'name' => 'مخللات', 'price' => 5, 'image' => 'images/east-pickles.webp', 'alt' => 'مخللات', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'salads-east', 'slug' => 'east-corn-mayo', 'name' => 'ذرة بالمايونيز', 'price' => 7, 'image' => 'images/east-corn-mayo.webp', 'alt' => 'ذرة بالمايونيز', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'salads-east', 'slug' => 'east-red-cabbage', 'name' => 'ملفوف احمر', 'price' => 7, 'image' => 'images/east-red-cabbage.webp', 'alt' => 'ملفوف احمر', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'salads-east', 'slug' => 'east-coleslaw', 'name' => 'كولسلو', 'price' => 7, 'image' => 'images/east-coleslaw.webp', 'alt' => 'كولسلو', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'salads-east', 'slug' => 'east-turkish', 'name' => 'تركية', 'price' => 7, 'image' => 'images/east-turkish.webp', 'alt' => 'تركية', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'salads-east', 'slug' => 'east-mutabal', 'name' => 'متبل', 'price' => 7, 'image' => 'images/east-mutabal.webp', 'alt' => 'متبل', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'salads-east', 'slug' => 'east-hummus', 'name' => 'حمص', 'price' => 7, 'image' => 'images/east-hummus.webp', 'alt' => 'حمص', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'appetizers', 'slug' => 'app-cheese-fingers', 'name' => 'أصابع جبنة', 'price' => 15, 'image' => 'images/app-cheese-fingers.webp', 'alt' => 'أصابع جبنة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'appetizers', 'slug' => 'app-chips', 'name' => 'شيبس', 'price' => 10, 'image' => 'images/app-chips.webp', 'alt' => 'شيبس', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'appetizers', 'slug' => 'pending-a03', 'name' => 'زبدية ذرة بالشطة والجبنة', 'price' => 25, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'زبدية ذرة بالشطة والجبنة', 'sort_order' => 3],
            ['category' => 'appetizers', 'slug' => 'app-musakhan-roll', 'name' => 'مسخن رول', 'price' => 18, 'image' => 'images/app-musakhan-roll.webp', 'alt' => 'مسخن رول', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'appetizers', 'slug' => 'app-indomie', 'name' => 'اندومي بالشطة', 'price' => 15, 'image' => 'images/app-indomie.webp', 'alt' => 'اندومي بالشطة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'appetizers', 'slug' => 'app-cheese-fries', 'name' => 'تشيز فرايز', 'price' => 18, 'image' => 'images/app-cheese-fries.webp', 'alt' => 'تشيز فرايز', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'appetizers', 'slug' => 'app-extra-cheese', 'name' => 'اكسترا جبنة', 'price' => 5, 'image' => 'images/app-extra-cheese.webp', 'alt' => 'اكسترا جبنة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'appetizers', 'slug' => 'app-extra-sauce', 'name' => 'اكسترا صوص خارجي', 'price' => 3, 'image' => 'images/app-extra-sauce.webp', 'alt' => 'اكسترا صوص خارجي', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 8],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-curry', 'name' => 'دجاج بالكاري', 'price' => 30, 'image' => 'images/sand-chicken-curry.webp', 'alt' => 'دجاج بالكاري', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-mushroom', 'name' => 'دجاج بالمشروم', 'price' => 30, 'image' => 'images/sand-chicken-mushroom.webp', 'alt' => 'دجاج بالمشروم', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-corn', 'name' => 'دجاج بالذرة', 'price' => 30, 'image' => 'images/sand-chicken-corn.webp', 'alt' => 'دجاج بالذرة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-thyme', 'name' => 'دجاج بالزعتر', 'price' => 30, 'image' => 'images/sand-chicken-thyme.webp', 'alt' => 'دجاج بالزعتر', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'sandwiches', 'slug' => 'sand-shish-tawook', 'name' => 'شيش طاووق', 'price' => 30, 'image' => 'images/sand-shish-tawook.webp', 'alt' => 'شيش طاووق', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'sandwiches', 'slug' => 'pending-s06', 'name' => 'شاورما عربية (سوري)', 'price' => 30, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'شاورما عربية (سوري)', 'sort_order' => 6],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-cheese', 'name' => 'دجاج بالجبنة', 'price' => 32, 'image' => 'images/sand-chicken-cheese.webp', 'alt' => 'دجاج بالجبنة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'sandwiches', 'slug' => 'pending-s08', 'name' => 'تشيكن بيتزا', 'price' => 32, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'تشيكن بيتزا', 'sort_order' => 8],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-king', 'name' => 'دجاج الكينج', 'price' => 34, 'image' => 'images/sand-chicken-king.webp', 'alt' => 'دجاج الكينج', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 9],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-scaloppini', 'name' => 'دجاج سكالوبيني', 'price' => 34, 'image' => 'images/sand-chicken-scaloppini.webp', 'alt' => 'دجاج سكالوبيني', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 10],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-crispy', 'name' => 'دجاج كرسبي', 'price' => 34, 'image' => 'images/sand-chicken-crispy.webp', 'alt' => 'دجاج كرسبي', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 11],
            ['category' => 'sandwiches', 'slug' => 'sand-chicken-wrap', 'name' => 'تشكن راب', 'price' => 34, 'image' => 'images/sand-chicken-wrap.webp', 'alt' => 'تشكن راب', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 12],
            ['category' => 'light', 'slug' => 'light-pasta-cream-chicken', 'name' => 'مكرونة بالكريمة والدجاج', 'price' => 35, 'image' => 'images/light-pasta-cream-chicken.webp', 'alt' => 'مكرونة بالكريمة والدجاج', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'light', 'slug' => 'pending-l02', 'name' => 'سباجيتي نابوليتانا', 'price' => 35, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'سباجيتي نابوليتانا', 'sort_order' => 2],
            ['category' => 'light', 'slug' => 'light-chicken-fries', 'name' => 'تشكن فرايز', 'price' => 35, 'image' => 'images/light-chicken-fries.webp', 'alt' => 'تشكن فرايز', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'mains', 'slug' => 'main-chicken-scaloppini', 'name' => 'دجاج سكالوبيني', 'price' => 60, 'image' => 'images/main-chicken-scaloppini.webp', 'alt' => 'دجاج سكالوبيني', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'mains', 'slug' => 'pending-m02', 'name' => 'دجاج بيستو', 'price' => 60, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'دجاج بيستو', 'sort_order' => 2],
            ['category' => 'mains', 'slug' => 'pending-m03', 'name' => 'تشيكن بومباس', 'price' => 60, 'image' => null, 'alt' => null, 'status' => 'needs_review', 'review_clue' => 'تشيكن بومباس', 'sort_order' => 3],
            ['category' => 'mains', 'slug' => 'main-cordon-bleu', 'name' => 'كوردن بلو', 'price' => 60, 'image' => 'images/main-cordon-bleu.webp', 'alt' => 'كوردن بلو', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'mains', 'slug' => 'main-chicken-king', 'name' => 'دجاج الكينج', 'price' => 50, 'image' => 'images/main-chicken-king.webp', 'alt' => 'دجاج الكينج', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'mains', 'slug' => 'main-chicken-stroganoff', 'name' => 'دجاج سترجونوف', 'price' => 50, 'image' => 'images/main-chicken-stroganoff.webp', 'alt' => 'دجاج سترجونوف', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'mains', 'slug' => 'main-chicken-mushroom', 'name' => 'دجاج بالمشروم', 'price' => 50, 'image' => 'images/main-chicken-mushroom.webp', 'alt' => 'دجاج بالمشروم', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
            ['category' => 'mains', 'slug' => 'main-chicken-pepper', 'name' => 'دجاج بالفلفل', 'price' => 50, 'image' => 'images/main-chicken-pepper.webp', 'alt' => 'دجاج بالفلفل', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 8],
            ['category' => 'mains', 'slug' => 'main-grill', 'name' => 'مشاوي جريل', 'price' => 50, 'image' => 'images/main-grill.webp', 'alt' => 'مشاوي جريل', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 9],
            ['category' => 'mains', 'slug' => 'main-chicken-thyme', 'name' => 'دجاج بالزعتر', 'price' => 50, 'image' => 'images/main-chicken-thyme.webp', 'alt' => 'دجاج بالزعتر', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 10],
            ['category' => 'argila', 'slug' => 'argila-medical-hose', 'name' => 'بربيش طبي', 'price' => 25, 'image' => 'images/argila-medical-hose.webp', 'alt' => 'بربيش طبي', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 1],
            ['category' => 'argila', 'slug' => 'argila-service', 'name' => 'خدمة ارجيلة', 'price' => 30, 'image' => 'images/argila-service.webp', 'alt' => 'خدمة ارجيلة', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 2],
            ['category' => 'argila', 'slug' => 'argila-service-glass', 'name' => 'خدمة ارجيلة زجاج', 'price' => 40, 'image' => 'images/argila-service-glass.webp', 'alt' => 'خدمة ارجيلة زجاج', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 3],
            ['category' => 'argila', 'slug' => 'argila-premium', 'name' => 'ارجيلة فاخر', 'price' => 100, 'image' => 'images/argila-premium.webp', 'alt' => 'ارجيلة فاخر', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 4],
            ['category' => 'argila', 'slug' => 'argila-premium-glass', 'name' => 'ارجيلة فاخر زجاج', 'price' => 130, 'image' => 'images/argila-premium-glass.webp', 'alt' => 'ارجيلة فاخر زجاج', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 5],
            ['category' => 'argila', 'slug' => 'argila-grape-mint', 'name' => 'ارجيلة عنب ونعنع', 'price' => 90, 'image' => 'images/argila-grape-mint.webp', 'alt' => 'ارجيلة عنب ونعنع', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 6],
            ['category' => 'argila', 'slug' => 'argila-lemon-mint', 'name' => 'ارجيلة ليمون بالنعناع', 'price' => 90, 'image' => 'images/argila-lemon-mint.webp', 'alt' => 'ارجيلة ليمون بالنعناع', 'status' => 'visible', 'review_clue' => null, 'sort_order' => 7],
        ];
        $itemIds = [];
        foreach ($items as $row) {
            $category = $row['category'];
            unset($row['category']);
            $row['category_id'] = $categoryIds[$category];
            $itemIds[$row['slug']] = MenuItem::updateOrCreate(['slug' => $row['slug']], $row)->id;
        }

        // شرائح الهيرو
        $heroSlugs = [
            'light-pasta-cream-chicken',
            'dessert-kunafa-nutella',
            'cold-iced-coffee',
            'salad-caesar-chicken',
            'cold-mojito',
            'dessert-cheesecake',
        ];
        foreach ($heroSlugs as $i => $slug) {
            HeroSlide::updateOrCreate(['menu_item_id' => $itemIds[$slug]], ['sort_order' => $i + 1, 'is_visible' => true]);
        }

        // الأصناف المميزة
        $featuredSlugs = [
            'light-pasta-cream-chicken',
            'dessert-kunafa-nutella',
            'cold-mojito',
            'salad-caesar-chicken',
            'dessert-crepe',
            'sand-chicken-king',
            'cold-iced-coffee',
            'dessert-cheesecake',
        ];
        foreach ($featuredSlugs as $i => $slug) {
            FeaturedItem::updateOrCreate(['menu_item_id' => $itemIds[$slug]], ['sort_order' => $i + 1, 'is_visible' => true]);
        }

        // شرائح المشروبات (كل أصناف أقسام المشروبات الظاهرة)
        $drinkSlugs = [
            'cold-mango',
            'cold-pomegranate',
            'cold-lemon-mint',
            'cold-guava',
            'cold-pineapple',
            'cold-fruit-cocktail',
            'cold-avocado',
            'cold-iced-coffee',
            'cold-milkshake',
            'cold-fakhfakhina',
            'cold-mojito',
            'hot-tea',
            'hot-turkish-small',
            'hot-turkish-large',
            'hot-espresso-small',
            'hot-espresso-large',
            'hot-nescafe',
            'hot-cappuccino',
            'hot-chocolate',
            'hot-herbs-honey',
            'hot-cafe-nutella',
            'soda-cola',
            'soda-sprite',
            'soda-fanta',
            'soda-fayrouz',
            'soda-blue',
            'soda-xl',
            'soda-water-small',
            'soda-water-large',
        ];
        foreach ($drinkSlugs as $i => $slug) {
            DrinkSlide::updateOrCreate(['menu_item_id' => $itemIds[$slug]], ['sort_order' => $i + 1, 'is_visible' => true]);
        }
    }
}
