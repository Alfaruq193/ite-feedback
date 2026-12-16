<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyFeedbackRequest extends FormRequest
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
        $isNewMode = $this->input('mode') === 'new';

        return [
            'mode' => ['required', 'string', Rule::in(['existing', 'new'])],
            'verified_category_id' => [
                Rule::requiredIf(! $isNewMode),
                'nullable',
                'integer',
                Rule::exists('problem_categories', 'id')->where('is_other', false),
            ],
            'group_name' => [
                Rule::requiredIf($isNewMode),
                'nullable',
                'string',
                'max:50',
            ],
            'symptom_label' => [
                Rule::requiredIf($isNewMode),
                'nullable',
                'string',
                'max:150',
            ],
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
            'mode.required' => 'Mode verifikasi wajib dipilih.',
            'mode.in' => 'Mode verifikasi tidak valid.',
            'verified_category_id.required' => 'Silakan pilih kategori masalah yang sesuai.',
            'verified_category_id.exists' => 'Kategori tujuan harus berupa kategori baku (bukan Lainnya).',
            'group_name.required' => 'Grup kategori baru wajib diisi.',
            'group_name.max' => 'Grup kategori maksimal 50 karakter.',
            'symptom_label.required' => 'Nama gejala / kategori baru wajib diisi.',
            'symptom_label.max' => 'Nama gejala maksimal 150 karakter.',
            'device_category_ids.*.exists' => 'Tipe device yang dipilih tidak valid.',
        ];
    }
}
