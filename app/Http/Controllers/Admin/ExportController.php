<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItFeedback;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $filters = $request->only([
            'search',
            'date_from',
            'date_to',
            'department_id',
            'location_id',
            'device_type',
            'category_id',
            'satisfaction_score',
            'verification_status',
        ]);

        $filename = 'it-feedback-export-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filters): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            // UTF-8 BOM so Microsoft Excel renders characters properly
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Waktu',
                'Nama Karyawan',
                'Departemen',
                'Lokasi',
                'Jenis Device',
                'Kategori Asli User',
                'Deskripsi Lainnya',
                'Kategori Terverifikasi',
                'Kategori Final',
                'Self Solvable (Ya/Tidak)',
                'Skor Kepuasan',
                'Label Kepuasan',
                'Catatan Tambahan',
                'QR Token ID',
            ]);

            ItFeedback::query()
                ->with(['department', 'location', 'problemCategory', 'verifiedCategory'])
                ->applyFilters($filters)
                ->orderByDesc('it_feedbacks.created_at')
                ->orderByDesc('it_feedbacks.id')
                ->chunk(500, function ($rows) use ($handle): void {
                    foreach ($rows as $feedback) {
                        $effectiveCategory = $feedback->effectiveCategory();

                        fputcsv($handle, [
                            $feedback->id,
                            $feedback->created_at?->format('Y-m-d H:i:s') ?? '',
                            $feedback->employee_name,
                            $feedback->department?->name ?? '',
                            $feedback->location?->name ?? '',
                            $feedback->device_type,
                            $feedback->problemCategory?->symptom_label ?? '',
                            $feedback->other_problem_desc ?? '',
                            $feedback->verifiedCategory?->symptom_label ?? '',
                            $effectiveCategory?->symptom_label ?? '',
                            ($effectiveCategory?->is_self_solvable ?? false) ? 'Ya' : 'Tidak',
                            $feedback->satisfaction_score,
                            $feedback->satisfactionLabel(),
                            $feedback->additional_notes ?? '',
                            $feedback->qr_token_id,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
