<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Dedoc\Scramble\Attributes\Group;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Group('Reviewer')]
class ResponseLetterController extends Controller
{
    use ApiResponse;

    /**
     * @summary Unduh Response to Reviewers PDF
     * @description Membuat dan mengunduh dokumen PDF Response to Reviewers dalam format landscape A4. Dokumen berisi matriks komentar reviewer dan respons penulis yang diurutkan berdasarkan label reviewer. File disimpan di storage lokal dan diunduh sebagai response_to_reviewers_document_{id}.pdf. Hanya tersedia untuk artikel ilmiah yang memiliki komentar reviewer.
     */
    public function download(Request $request, Document $document): JsonResponse|StreamedResponse
    {
        if (! $this->canAccess($request, $document)) {
            return $this->forbidden('Anda tidak memiliki akses ke dokumen ini.');
        }

        if (! $document->documentType()->where('name', 'article')->exists()) {
            return $this->validationError(null, 'Response to Reviewers hanya tersedia untuk artikel ilmiah.');
        }

        $comments = $document->reviewerComments()
            ->with(['response.revisedVersion'])
            ->orderBy('reviewer_label')
            ->orderBy('comment_number')
            ->orderBy('id')
            ->get();

        if ($comments->isEmpty()) {
            return $this->validationError(null, 'Belum ada komentar reviewer untuk artikel ini.');
        }

        $fileName = "response_to_reviewers_document_{$document->id}.pdf";
        $filePath = "response-letters/user_{$document->user_id}/document_{$document->id}/{$fileName}";
        $pdfContent = Pdf::loadView('reports.response-letter', [
            'document' => $document,
            'comments' => $comments,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape')->output();

        if (! Storage::disk('local')->put($filePath, $pdfContent)) {
            return $this->serverError('Response to Reviewers gagal dibuat.');
        }

        return Storage::disk('local')->download($filePath, $fileName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function canAccess(Request $request, Document $document): bool
    {
        return $document->user_id === $request->user()->id || $request->user()->isAdmin();
    }
}
