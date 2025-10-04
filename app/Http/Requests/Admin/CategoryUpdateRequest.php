<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleUserEnum;

class CategoryUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Implement authorization
        // Check if user is authenticated and has admin role
        return Auth::user()->role ===RoleUserEnum::Admin; // Temporarily allow all for testing
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Validation rules for updating categories
        // Get current category ID from route
        $categoryId = $this->route('category');
        return [
            'name' => 'sometimes|string|unique:categories,name,' . $categoryId,
            'parent_id' => 'nullable|exists:categories,id',
        ];
    }
}
