<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProblemCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'group_name' => ['required', 'string', 'max:50'],
            'symptom_label' => ['required', 'string', 'max:150'],
            'is_self_solvable' => ['nullable', 'boolean'],
            'device_category_ids' => ['nullable', 'array'],
            'device_category_ids.*' => [
                'integer',
                Rule::exists('device_categories', 'id')->where('is_other', false),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'group_name.required' => 'Grup kategori wajib diisi.',
            'group_name.max' => 'Grup kategori maksimal 50 karakter.',
            'symptom_label.required' => 'Label gejala wajib diisi.',
            'symptom_label.max' => 'Label gejala maksimal 150 karakter.',
            'device_category_ids.*.exists' => 'Tipe device yang dipilih tidak valid.',
        ];
    }
}
