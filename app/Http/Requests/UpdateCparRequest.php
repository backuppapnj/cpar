<?php

namespace App\Http\Requests;

use App\Enums\UrgencyLevel;
use App\Http\Requests\Concerns\SanitizesInput;
use App\Rules\SecureFileUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCparRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['sometimes', 'exists:categories,id'],
            'description' => ['sometimes', 'string', 'min:10', 'max:5000'],
            'urgency_level' => ['sometimes', Rule::enum(UrgencyLevel::class)],
            'detected_at' => ['sometimes', 'date', 'before_or_equal:today'],
            'root_cause_analysis' => ['nullable', 'string', 'max:5000'],
            'corrective_action' => ['nullable', 'string', 'max:5000'],
            'preventive_action' => ['nullable', 'string', 'max:5000'],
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
            'category_id.exists' => 'Kategori CPAR tidak valid.',
            'description.min' => 'Deskripsi masalah minimal 10 karakter.',
            'description.max' => 'Deskripsi masalah maksimal 5000 karakter.',
            'detected_at.before_or_equal' => 'Tanggal deteksi tidak boleh di masa depan.',
            'root_cause_analysis.max' => 'Root Cause Analysis maksimal 5000 karakter.',
            'corrective_action.max' => 'Tindakan korektif maksimal 5000 karakter.',
            'preventive_action.max' => 'Tindakan preventif maksimal 5000 karakter.',
            'attachments.max' => 'Maksimal 5 file lampiran.',
            'attachments.*.file' => 'Lampiran harus berupa file.',
        ];
    }
}
