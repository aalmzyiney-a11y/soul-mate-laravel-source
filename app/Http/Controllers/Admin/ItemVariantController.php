<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemVariant;
use App\Models\MenuItem;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ItemVariantController extends Controller
{
    public function store(Request $request, MenuItem $item): RedirectResponse
    {
        $data = $this->validated($request);
        $data['menu_item_id'] = $item->id;
        $data['slug'] = $data['slug'] ?: Str::slug($data['label']) ?: 'variant-'.Str::lower(Str::random(6));
        $data['sort_order'] = $data['sort_order'] ?? ((int) $item->variants()->max('sort_order') + 1);

        if ($request->hasFile('image_file')) {
            $data['image'] = ImageUploader::store($request->file('image_file'), $item->slug.'-'.$data['slug']);
        }
        unset($data['image_file'], $data['remove_image']);

        ItemVariant::create($data);

        return back()->with('success', 'تمت إضافة المتغير.');
    }

    public function update(Request $request, MenuItem $item, ItemVariant $variant): RedirectResponse
    {
        abort_unless($variant->menu_item_id === $item->id, 404);

        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: $variant->slug;

        if ($request->hasFile('image_file')) {
            ImageUploader::delete($variant->image);
            $data['image'] = ImageUploader::store($request->file('image_file'), $item->slug.'-'.$data['slug']);
        } elseif ($request->boolean('remove_image')) {
            ImageUploader::delete($variant->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }
        unset($data['image_file'], $data['remove_image']);

        $variant->update($data);

        return back()->with('success', 'تم حفظ المتغير.');
    }

    public function destroy(MenuItem $item, ItemVariant $variant): RedirectResponse
    {
        abort_unless($variant->menu_item_id === $item->id, 404);
        ImageUploader::delete($variant->image);
        $variant->delete();

        return back()->with('success', 'تم حذف المتغير.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'label' => 'اسم المتغير', 'slug' => 'المعرّف', 'price' => 'السعر',
            'image' => 'مسار الصورة', 'image_file' => 'الصورة', 'sort_order' => 'الترتيب',
        ]);

        $data['is_visible'] = $request->boolean('is_visible');

        return $data;
    }
}
