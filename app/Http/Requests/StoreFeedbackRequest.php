<?php

namespace App\Http\Requests;

use App\Models\ProblemCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isOtherCategory = ProblemCategory::query()
            ->whereKey($this->input('problem_category_id'))
            ->where('is_other', true)
            ->exists();

        return [
            'token' => ['required', 'string', 'max:64'],
            'employee_name' => ['required', 'string', 'max:100'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'device_type' => ['required', 'string', 'max:50', Rule::exists('device_categories', 'name')],
            'problem_category_id' => ['required', 'integer', 'exists:problem_categories,id'],
            'other_problem_desc' => [
                Rule::requiredIf($isOtherCategory),
                'nullable',
                'string',
                'max:1000',
            ],
            'satisfaction_score' => ['required', 'integer', 'in:1,2,3'],
            'additional_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['device_type', 'problem_category_id'])) {
                    return;
                }

                $deviceType = trim((string) $this->input('device_type'));
                $category = ProblemCategory::query()
                    ->with('deviceCategories:id,name')
                    ->find($this->integer('problem_category_id'));

                if ($category !== null && ! $category->appliesToDevice($deviceType)) {
                    $validator->errors()->add(
                        'problem_category_id',
                        'Kendala / masalah yang dipilih tidak sesuai dengan tipe device.',
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'token.required' => 'Token QR tidak ditemukan.',
            'employee_name.required' => 'Nama karyawan wajib diisi.',
            'employee_name.max' => 'Nama karyawan maksimal 100 karakter.',
            'department_id.required' => 'Departemen wajib dipilih.',
            'department_id.exists' => 'Departemen yang dipilih tidak valid.',
            'location_id.required' => 'Lokasi wajib dipilih.',
            'location_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'device_type.required' => 'Tipe device wajib dipilih.',
            'device_type.exists' => 'Tipe device yang dipilih tidak valid.',
            'problem_category_id.required' => 'Kendala / masalah wajib dipilih.',
            'problem_category_id.exists' => 'Kategori kendala yang dipilih tidak valid.',
            'other_problem_desc.required' => 'Mohon jelaskan kendala Anda saat memilih opsi Lainnya.',
            'other_problem_desc.max' => 'Deskripsi kendala maksimal 1000 karakter.',
            'satisfaction_score.required' => 'Kepuasan layanan wajib dipilih.',
            'satisfaction_score.in' => 'Pilihan kepuasan layanan tidak valid.',
            'additional_notes.max' => 'Catatan tambahan maksimal 1000 karakter.',
        ];
    }
}
