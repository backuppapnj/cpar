<?php

namespace App\Http\Requests;

use App\Enums\UrgencyLevel;
use App\Http\Requests\Concerns\SanitizesInput;
use App\Rules\SecureFileUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCparRequest extends FormRequest
{
    use SanitizesInput;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('urgency_level')) {
            $this->merge([
                'urgency' => $this->input('urgency_level'),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'urgency' => ['required', Rule::enum(UrgencyLevel::class)],
            'detected_at' => ['required', 'date', 'before_or_equal:today'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', new SecureFileUpload],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul CPAR wajib diisi.',
            'title.min' => 'Judul CPAR minimal 5 karakter.',
            'title.max' => 'Judul CPAR maksimal 255 karakter.',
            'category_id.required' => 'Kategori CPAR wajib dipilih.',
            'category_id.exists' => 'Kategori CPAR tidak valid.',
            'department_id.required' => 'Departemen wajib dipilih.',
            'department_id.exists' => 'Departemen tidak valid.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'description.min' => 'Deskripsi masalah minimal 10 karakter.',
            'description.max' => 'Deskripsi masalah maksimal 5000 karakter.',
            'urgency.required' => 'Tingkat urgensi wajib dipilih.',
            'detected_at.required' => 'Tanggal deteksi wajib diisi.',
            'detected_at.before_or_equal' => 'Tanggal deteksi tidak boleh di masa depan.',
            'attachments.max' => 'Maksimal 5 file lampiran.',
            'attachments.*.file' => 'Lampiran harus berupa file.',
        ];
    }
}
