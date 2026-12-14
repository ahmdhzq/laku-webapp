<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * TODO(fase-2): dipakai Owner\MenuController@store dan @update.
 */
class StoreMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->umkm_id !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'category' => ['required', Rule::in(array_keys(Menu::CATEGORIES))],
            'is_available' => ['boolean'],
            'is_best_seller' => ['boolean'],
        ];
    }
}
