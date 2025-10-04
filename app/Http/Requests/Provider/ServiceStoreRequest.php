<?php

namespace App\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleUserEnum;

class ServiceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only allow providers to create services
        return Auth::user()->role === RoleUserEnum::Provider;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // TODO: Implement validation rules for provider creating services
        // Required fields: name, category_id
        // Optional fields: description, price
        // Validation: valid category_id
         return [
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // TODO: Add custom validation messages
        return [
            'name.required'        => 'The service name is required.',
            'name.string'          => 'The service name must be a valid text.',
            'name.max'             => 'The service name may not be greater than 255 characters.',
            
            'description.string'   => 'The description must be a valid text.',
            
            'price.required'       => 'The price field is required.',
            'price.integer'        => 'The price must be a valid number.',
            'price.min'            => 'The price must be at least 0.',
            
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'The selected category does not exist.',
        ];
    }
}
