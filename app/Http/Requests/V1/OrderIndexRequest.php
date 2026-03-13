<?php

namespace App\Http\Requests\V1;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status'      => ['sometimes', 'nullable', 'integer', Rule::enum(OrderStatus::class)],
            'customer_id' => ['sometimes', 'nullable', 'integer', 'exists:customers,id'],
            'date_from'   => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'date_to'     => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'per_page'    => ['sometimes', 'nullable', 'integer', 'min:1', 'max:100'],
            'page'        => ['sometimes', 'nullable', 'integer', 'min:1'],
        ];
    }
}
