<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

abstract class PortalController extends Controller
{
    protected function paginate(Collection $items, int $perPage = 6): LengthAwarePaginator
    {
        $page = max(1, (int) request()->query('page', 1));
        $total = $items->count();
        $slice = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return (new LengthAwarePaginator($slice, $total, $perPage, $page, [
            'path' => request()->url(),
        ]))->appends(request()->query());
    }
}
