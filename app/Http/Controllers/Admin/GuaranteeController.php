<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\RentalGuarantee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuaranteeController extends Controller
{
    public function reveal(Request $request, RentalGuarantee $guarantee): JsonResponse
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'unblur_guarantee',
            'target_type' => 'RentalGuarantee',
            'target_id' => $guarantee->id,
            'ip_address' => $request->ip(),
            'metadata' => [
                'rental_id' => $guarantee->rental_id,
                'guarantee_type' => $guarantee->guarantee_type,
                'owner_name' => $guarantee->owner_name,
            ],
        ]);

        $signedUrl = URL::temporarySignedRoute(
            'admin.guarantees.stream',
            now()->addMinutes(5),
            ['guarantee' => $guarantee->id]
        );

        return response()->json([
            'signed_url' => $signedUrl,
            'expires_in_seconds' => 300,
        ]);
    }

    public function stream(Request $request, RentalGuarantee $guarantee): StreamedResponse
    {
        abort_unless($request->hasValidSignature(), 403, 'Signed URL tidak valid atau sudah kedaluwarsa.');
        abort_unless(Storage::disk('local')->exists($guarantee->file_path), 404, 'File dokumen tidak ditemukan.');

        $mime = Storage::disk('local')->mimeType($guarantee->file_path) ?: 'application/octet-stream';

        return Storage::disk('local')->response($guarantee->file_path, null, [
            'Content-Type' => $mime,
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
