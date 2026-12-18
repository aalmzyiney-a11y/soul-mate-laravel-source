<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Support\ImageUploader;
use App\Support\Reorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', Rule::in(MenuItem::STATUSES)],
        ]);

        $items = MenuItem::with('category')
            ->when(! empty($filters['q']), fn ($q) => $q->where(function ($w) use ($filters) {
                $w->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('slug', 'like', '%'.$filters['q'].'%');
            }))
            ->when(! empty($filters['category_id']), fn ($q) => $q->where('category_id', $filters['category_id']))
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->orderByRaw('(select sort_order from categories where categories.id = menu_items.category_id)')->ordered()
            ->paginate(50)->withQueryString();

        $categories = Category::ordered()->get();

        return view('admin.items.index', compact('items', 'categories', 'filters'));
    }

    public function create(Request $request): View
    {
        $item = new MenuItem([
            'status' => 'visible',
            'category_id' => $request->integer('category_id') ?: null,
            'sort_order' => 0,
        ]);
        $categories = Category::ordered()->get();

        return view('admin.items.form', compact('item', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = ImageUploader::store($request->file('image_file'), $data['slug']);
        }
        unset($data['image_file'], $data['remove_image']);

        if (empty($data['sort_order'])) {
            $data['sort_order'] = (int) MenuItem::where('category_id', $data['category_id'])->max('sort_order') + 1;
        }
        if (empty($data['alt'])) {
            $data['alt'] = $data['name'];
        }

        $item = MenuItem::create($data);

        return redirect()->route('admin.items.edit', $item)->with('success', 'تمت إضافة الصنف.');
    }

    public function edit(MenuItem $item): View
    {
        $item->load('variants');
        $categories = Category::ordered()->get();

        return view('admin.items.form', compact('item', 'categories'));
    }

    public function update(Request $request, MenuItem $item): RedirectResponse
    {
        $data = $this->validated($request, $item);

        if ($request->hasFile('image_file')) {
            ImageUploader::delete($item->image);
            $data['image'] = ImageUploader::store($request->file('image_file'), $data['slug']);
        } elseif ($request->boolean('remove_image')) {
            ImageUploader::delete($item->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }
        unset($data['image_file'], $data['remove_image']);

        if (empty($data['alt'])) {
            $data['alt'] = $data['name'];
        }

        $item->update($data);

        return redirect()->route('admin.items.edit', $item)->with('success', 'تم حفظ الصنف.');
    }

    public function destroy(MenuItem $item): RedirectResponse
    {
        ImageUploader::delete($item->image);
        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'تم حذف الصنف.');
    }

    public function move(Request $request, MenuItem $item): RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]])['direction'];
        Reorder::move(MenuItem::where('category_id', $item->category_id), $item, $direction);

        return back()->with('success', 'تم تحديث الترتيب.');
    }

    private function validated(Request $request, ?MenuItem $item = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'name2' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('menu_items', 'slug')->ignore($item?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'alt' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(MenuItem::STATUSES)],
            'review_clue' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'category_id' => 'القسم', 'name' => 'الاسم', 'name2' => 'الاسم الثاني',
            'slug' => 'المعرّف', 'description' => 'الوصف', 'price' => 'السعر',
            'image' => 'مسار الصورة', 'image_file' => 'الصورة', 'alt' => 'النص البديل',
            'status' => 'الحالة', 'review_clue' => 'دليل المراجعة', 'sort_order' => 'الترتيب',
        ]);
    }
}
