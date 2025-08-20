<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('product');
        $id = is_object($id) ? $id->id : $id;

        return [
            'name'        => ['sometimes','string','max:150'],
            'sku'         => ['sometimes','string','max:50',"unique:products,sku,{$id}"],
            'price'       => ['sometimes','numeric','min:0'],
            'stock'       => ['sometimes','integer','min:0'],
            'description' => ['nullable','string'],
        ];
    }
}
