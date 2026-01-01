<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role === UserRole::Admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $departmentId = $this->route('department')->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($departmentId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'exists:departments,id', function ($attribute, $value, $fail) use ($departmentId) {
                // Prevent department from being its own parent
                if ($value == $departmentId) {
                    $fail('Departemen tidak boleh menjadi induk dari dirinya sendiri.');
                }
            }],
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama departemen wajib diisi.',
            'name.unique' => 'Nama departemen sudah digunakan.',
            'name.max' => 'Nama departemen maksimal 255 karakter.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'parent_id.exists' => 'Departemen induk tidak ditemukan.',
        ];
    }
}
