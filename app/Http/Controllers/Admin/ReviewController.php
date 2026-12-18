<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $items = MenuItem::needsReview()->with('category')->ordered()->get();

        return view('admin.review.index', compact('items'));
    }

    /** تأكيد صنف بانتظار المراجعة بعد إدخال الاسم المؤكد — يبقى المعرّف كما هو. */
    public function confirm(Request $request, MenuItem $item): RedirectResponse
    {
        abort_unless($item->status === 'needs_review', 404);

        $data = $request->validate([
            'verified_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'target_status' => ['required', Rule::in(['draft', 'visible'])],
        ], [], [
            'verified_name' => 'الاسم المؤكد', 'price' => 'السعر', 'target_status' => 'الحالة بعد التأكيد',
        ]);

        $item->update([
            'name' => $data['verified_name'],
            'alt' => $data['verified_name'],
            'price' => $data['price'],
            'status' => $data['target_status'],
        ]);

        return back()->with('success', 'تم تأكيد الصنف «'.$data['verified_name'].'».');
    }

    public function destroy(MenuItem $item): RedirectResponse
    {
        abort_unless($item->status === 'needs_review', 404);
        $item->delete();

        return back()->with('success', 'تم حذف الصنف من قائمة المراجعة.');
    }
}
