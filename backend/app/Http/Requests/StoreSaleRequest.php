<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_id'        => 'required|exists:clients,id',
            'sale_date'        => 'nullable|date',
            'notes'            => 'nullable|string',
            'items'            => 'required|array|min:1',
            'items.*.type'     => 'required|in:product,service',
            'items.*.id'       => 'required|integer|min:1',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }
}
