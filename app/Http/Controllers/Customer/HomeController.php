<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Services\QueueEstimationService;
use App\Support\Geo;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const QUIETEST_LIMIT = 3;

    public function __invoke(QueueEstimationService $estimation): View
    {
        $origin = config('laku.default_origin');

        $cards = Umkm::query()->active()->with('openingHours')->orderBy('name')->get()
            ->map(fn (Umkm $umkm) => [
                'umkm' => $umkm,
                'open' => $umkm->isOpenNow(),
                'queue' => $estimation->currentQueue($umkm),
                'wait' => $estimation->waitMinutes($umkm),
                'distance' => $umkm->latitude === null || $umkm->longitude === null
                    ? null
                    : Geo::formatDistance(Geo::distanceMeters($origin['lat'], $origin['lng'], $umkm->latitude, $umkm->longitude)),
            ]);

        return view('customer.home.index', [
            'cards' => $cards,
            'quietest' => $cards->where('open', true)->sortBy('queue')->take(self::QUIETEST_LIMIT),
            'categories' => Umkm::CATEGORIES,
        ]);
    }
}
