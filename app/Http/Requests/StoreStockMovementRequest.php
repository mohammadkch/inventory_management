<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Support\TenantContext;
use Illuminate\Validation\Rule;


class StoreStockMovementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $tenantId = app(TenantContext::class)->get()->id;

        return [
            'type' => ['required', Rule::in(['in', 'out', 'transfer'])],

            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where('tenant_id', $tenantId),
            ],

            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id')->where('tenant_id', $tenantId),
            ],

            'to_warehouse_id' => [
                'required_if:type,transfer',
                'prohibited_unless:type,transfer',
                'integer',
                'different:warehouse_id',
                Rule::exists('warehouses', 'id')->where('tenant_id', $tenantId),
            ],

            'quantity' => ['required', 'integer', 'min:1'],

            'reference' => ['nullable', 'string', 'max:255'],
        ];
    }
}
