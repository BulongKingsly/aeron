<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('order_number')) {
            $this->merge([
                'order_number' => strtoupper(trim((string) $this->input('order_number'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $order = $this->route('order');

        return [
            'order_number' => [
                'required',
                'string',
                'max:40',
                Rule::unique('orders', 'order_number')->ignore($order),
            ],
            'customer_name' => ['required', 'string', 'max:120'],
            'status' => ['required', 'in:pending,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
