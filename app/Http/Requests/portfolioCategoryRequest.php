<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class portfolioCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return 1;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'category_name' => ['required', 'string', 'max:150', 'unique:portfolio_category,category_name']
        ];
    }
}
