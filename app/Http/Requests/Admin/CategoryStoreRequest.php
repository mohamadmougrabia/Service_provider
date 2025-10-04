<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleUserEnum;

class CategoryStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
    // السماح فقط للمستخدمين المسجّلين الذين لديهم دور admin (باستخدام Enum)
    return Auth::user()->role === RoleUserEnum::Admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // قواعد التحقق:
        // - الاسم مطلوب وفريد في جدول التصنيفات
        // - parent_id اختياري ويجب أن يكون موجودًا في جدول التصنيفات إذا تم إدخاله
        return [
            'name' => 'required|string|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Custom validation messages
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.unique' => 'This name is already in use.',
            'parent_id.exists' => 'The selected parent category does not exist.',
        ];
    }
}
