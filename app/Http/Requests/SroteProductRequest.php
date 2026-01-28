<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SroteProductRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'price' => 'required | numeric',
            'category_id' => 'required|exists:gini_categories,id',
            'sub_category_id' => 'required|exists:gini_categories,id',
        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'Name is required',
            'price.required' => 'Price is required',
            'price.numeric' => 'Price must be numeric',
            'category_id.required' => 'Category is required',
            'category_id.exists' => 'Category does not exist',
            'sub_category_id.required' => 'Sub Category is required',
            'sub_category_id.exists' => 'Sub Category does not exist',
        ];
    }
}
