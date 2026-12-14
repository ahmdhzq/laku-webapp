<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Umkm;
use App\Services\QueueEstimationService;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function show(Umkm $umkm, QueueEstimationService $estimation): View
    {
        abort_unless($umkm->is_active, 404);

        $umkm->load(['openingHours', 'menus']);
        $byCategory = $umkm->menus->groupBy('category');

        return view('customer.umkm.show', [
            'umkm' => $umkm,
            'open' => $umkm->isOpenNow(),
            'queue' => $estimation->currentQueue($umkm),
            'wait' => $estimation->waitMinutes($umkm),
            'bestSellers' => $umkm->menus->where('is_best_seller', true),
            'sections' => collect(Menu::CATEGORIES)
                ->map(fn (string $label, string $category) => ['label' => $label, 'menus' => $byCategory->get($category)])
                ->filter(fn (array $section) => $section['menus'] !== null),
        ]);
    }
}
