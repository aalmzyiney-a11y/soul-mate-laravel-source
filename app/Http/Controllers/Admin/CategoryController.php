<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Reorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('items')->ordered()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new Category(['is_visible' => true, 'sort_order' => (int) Category::max('sort_order') + 1]);

        return view('admin.categories.form', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('success', 'تمت إضافة القسم.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'تم حفظ القسم.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $itemsCount = $category->items()->count();

        if ($itemsCount > 0 && ! $request->boolean('confirm_delete_items')) {
            return back()->withErrors([
                'category' => "لا يمكن حذف قسم «{$category->name}» لأنه يحتوي على {$itemsCount} صنفًا. فعّل خيار التأكيد، واختر قسمًا لنقل الأصناف إليه أو اتركه فارغًا لحذفها مع القسم.",
            ]);
        }

        if ($itemsCount > 0) {
            $moveTo = $request->input('move_to_category_id');
            if ($moveTo) {
                $target = Category::whereKey($moveTo)->whereKeyNot($category->id)->first();
                if (! $target) {
                    return back()->withErrors(['category' => 'القسم المستهدف للنقل غير صالح.']);
                }
                $category->items()->update(['category_id' => $target->id]);
            }
            // إن لم يُختر قسم للنقل، تُحذف الأصناف تلقائيًا (cascadeOnDelete)
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'تم حذف القسم.');
    }

    public function move(Request $request, Category $category): RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];
        Reorder::move(Category::query(), $category, $direction);

        return back()->with('success', 'تم تحديث الترتيب.');
    }

    public function toggle(Category $category): RedirectResponse
    {
        $category->update(['is_visible' => ! $category->is_visible]);

        return back()->with('success', $category->is_visible ? 'القسم ظاهر الآن.' : 'تم إخفاء القسم.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], ['name' => 'الاسم', 'slug' => 'المعرّف', 'icon' => 'الأيقونة', 'sort_order' => 'الترتيب']);

        $data['is_drink'] = $request->boolean('is_drink');
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = $data['sort_order'] ?? ((int) Category::max('sort_order') + 1);

        return $data;
    }
}
