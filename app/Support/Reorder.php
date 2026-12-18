<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** تحريك صف لأعلى/لأسفل داخل مجموعته مع تطبيع sort_order أولًا. */
class Reorder
{
    public static function move(Builder $query, Model $row, string $direction): void
    {
        $rows = $query->orderBy('sort_order')->orderBy('id')->get();

        foreach ($rows as $i => $r) {
            if ((int) $r->sort_order !== $i + 1) {
                $r->forceFill(['sort_order' => $i + 1])->save();
            }
        }

        $index = $rows->search(fn ($r) => $r->getKey() === $row->getKey());
        if ($index === false) {
            return;
        }

        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;
        if ($swapWith < 0 || $swapWith >= $rows->count()) {
            return;
        }

        $a = $rows[$index];
        $b = $rows[$swapWith];
        $tmp = $a->sort_order;
        $a->forceFill(['sort_order' => $b->sort_order])->save();
        $b->forceFill(['sort_order' => $tmp])->save();
    }
}
