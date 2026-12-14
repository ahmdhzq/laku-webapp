<?php

namespace App\Http\Resources;

use App\Models\Order;
use App\Services\OrderStatusPayloadBuilder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderStatusResource extends JsonResource
{
    /** Kontrak payload tidak memakai pembungkus "data". */
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return app(OrderStatusPayloadBuilder::class)->build($this->resource);
    }
}
