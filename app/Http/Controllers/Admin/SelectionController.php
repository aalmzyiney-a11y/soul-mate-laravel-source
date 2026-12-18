<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DrinkSlide;
use App\Models\FeaturedItem;
use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Support\Reorder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** إدارة اختيارات الهيرو / المشروبات / المميزة بمنطق واحد. */
class SelectionController extends Controller
{
    private const TYPES = [
        'hero' => ['model' => HeroSlide::class, 'title' => 'شرائح الهيرو'],
        'drinks' => ['model' => DrinkSlide::class, 'title' => 'شرائح المشروبات'],
        'featured' => ['model' => FeaturedItem::class, 'title' => 'الأصناف المميزة'],
    ];

    public function index(string $type): View
    {
        $config = $this->config($type);
        $model = $config['model'];

        $rows = $model::with('item.category')->ordered()->get();
        $selectedIds = $rows->pluck('menu_item_id')->all();

        $candidates = MenuItem::with('category')
            ->whereNotIn('id', $selectedIds)
            ->where('status', '!=', 'needs_review')
            ->when($type === 'drinks', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('is_drink', true)))
            ->orderByRaw('(select sort_order from categories where categories.id = menu_items.category_id)')->ordered()
            ->get();

        $categories = Category::ordered()->get();

        return view('admin.selections.index', [
            'type' => $type,
            'title' => $config['title'],
            'rows' => $rows,
            'candidates' => $candidates,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $config = $this->config($type);
        $model = $config['model'];

        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
        ], [], ['menu_item_id' => 'الصنف']);

        if ($model::where('menu_item_id', $data['menu_item_id'])->exists()) {
            return back()->withErrors(['menu_item_id' => 'هذا الصنف مضاف مسبقًا.']);
        }

        $model::create([
            'menu_item_id' => $data['menu_item_id'],
            'sort_order' => (int) $model::max('sort_order') + 1,
            'is_visible' => true,
        ]);

        return back()->with('success', 'تمت الإضافة.');
    }

    public function move(Request $request, string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $model = $config['model'];
        $row = $model::findOrFail($id);
        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];

        Reorder::move($model::query(), $row, $direction);

        return back()->with('success', 'تم تحديث الترتيب.');
    }

    public function toggle(string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $model = $config['model'];
        /** @var Model $row */
        $row = $model::findOrFail($id);
        $row->update(['is_visible' => ! $row->is_visible]);

        return back()->with('success', $row->is_visible ? 'أصبح ظاهرًا.' : 'تم الإخفاء.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $model = $config['model'];
        $model::findOrFail($id)->delete();

        return back()->with('success', 'تمت الإزالة.');
    }

    private function config(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }
}
