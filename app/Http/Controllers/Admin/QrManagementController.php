<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrToken;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QrManagementController extends Controller
{
    public function index(Request $request): View
    {
        $activeToken = $this->resolveActiveToken($request->user()?->name ?? 'Admin IT');
        $feedbackUrl = url('/feedback?t='.$activeToken->token);
        $qrSvgDataUri = $this->renderSvgDataUri($feedbackUrl);

        $revokedTokens = QrToken::query()
            ->where('is_active', false)
            ->withCount('feedbacks')
            ->orderByDesc('revoked_at')
            ->limit(15)
            ->get();

        return view('admin.qr.index', [
            'activeToken' => $activeToken,
            'feedbackUrl' => $feedbackUrl,
            'qrSvgDataUri' => $qrSvgDataUri,
            'revokedTokens' => $revokedTokens,
        ]);
    }

    public function print(Request $request): View
    {
        $activeToken = $this->resolveActiveToken($request->user()?->name ?? 'Admin IT');
        $feedbackUrl = url('/feedback?t='.$activeToken->token);

        return view('admin.qr.print', [
            'activeToken' => $activeToken,
            'feedbackUrl' => $feedbackUrl,
            'qrSvgDataUri' => $this->renderSvgDataUri($feedbackUrl),
        ]);
    }

    public function download(Request $request): Response
    {
        $format = strtolower((string) $request->query('format', 'svg'));

        if (! in_array($format, ['svg', 'png'], true)) {
            $format = 'svg';
        }

        $activeToken = $this->resolveActiveToken($request->user()?->name ?? 'Admin IT');
        $feedbackUrl = url('/feedback?t='.$activeToken->token);

        if ($format === 'png') {
            $options = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'eccLevel' => EccLevel::M,
                'outputBase64' => false,
                'scale' => 12,
                'imageTransparent' => false,
            ]);

            $binary = (new QRCode($options))->render($feedbackUrl);

            return response($binary, 200, [
                'Content-Type' => 'image/png',
                'Content-Disposition' => 'attachment; filename="qr-feedback-it-'.$activeToken->id.'.png"',
            ]);
        }

        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'outputBase64' => false,
            'svgAddXmlHeader' => true,
        ]);

        $svg = (new QRCode($options))->render($feedbackUrl);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="qr-feedback-it-'.$activeToken->id.'.svg"',
        ]);
    }

    public function rotate(Request $request): RedirectResponse
    {
        $actorName = $request->user()?->name ?? 'Admin IT';

        DB::transaction(function () use ($actorName): void {
            QrToken::query()
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'revoked_at' => now(),
                ]);

            QrToken::query()->create([
                'token' => Str::random(40),
                'is_active' => true,
                'created_by' => $actorName,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.qr.index')
            ->with('success', 'Kode QR baru berhasil dibuat. Kode QR lama langsung dinonaktifkan.');
    }

    private function resolveActiveToken(string $actorName): QrToken
    {
        $activeToken = QrToken::query()
            ->active()
            ->withCount('feedbacks')
            ->first();

        if ($activeToken !== null) {
            return $activeToken;
        }

        $created = QrToken::query()->create([
            'token' => Str::random(40),
            'is_active' => true,
            'created_by' => $actorName,
            'created_at' => now(),
        ]);

        return $created->loadCount('feedbacks');
    }

    private function renderSvgDataUri(string $payload): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'outputBase64' => true,
        ]);

        return (new QRCode($options))->render($payload);
    }
}
