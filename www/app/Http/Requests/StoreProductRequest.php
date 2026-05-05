<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3',
            'price' => 'required|integer|min:1',
            'sku' => [
                'required',
                'unique:products,sku',
                'regex:/^PROD-\d+$/'
            ],
            'category' => 'required|in:electronics,food,other'
        ];
    }

    public function messages(): array
    {
        return [
            'price.numeric' => 'Цена должна быть числом',
            'price.gt' => 'Цена должна быть больше 0',
            'name.required' => 'Название обязательно',
            'name.min' => 'Название должно содержать минимум 3 символа',
            'sku.unique' => 'Такой SKU уже существует',
            'sku.regex' => 'SKU должен быть в формате PROD-123',
            'category.in' => 'Категория может быть только: electronics, food, other'
        ];
    }
}
