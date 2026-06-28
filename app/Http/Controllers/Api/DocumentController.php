<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\TextExtractionException;
use App\Http\Controllers\Api\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentType;
use App\Services\DocumentVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Dedoc\Scramble\Attributes\Group;
use Throwable;

#[Group('Documents')]
class DocumentController extends Controller
{
    use ApiResponse;

    public function __construct(
        private DocumentVersionService $documentVersionService,
    ) {}

    /**
     * @summary Daftar dokumen pengguna
     * @description Mengembalikan seluruh dokumen milik pengguna yang sedang terautentikasi, termasuk tipe dokumen dan versi terbaru.
     */
    public function index(Request $request): JsonResponse
    {
        $documents = Document::query()
            ->with(['documentType', 'latestVersion'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return $this->success($documents);
    }

    /**
     * @summary Unggah dokumen baru
     * @description Menerima unggahan file PDF/DOCX beserta metadata dokumen, membuat dokumen baru beserta versi pertamanya, dan mengekstrak teks dari file.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'document_type_id' => [
                'required',
                Rule::exists(DocumentType::class, 'id')->where('is_active', true),
            ],
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'keywords' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,docx', 'max:10240'],
        ]);

        try {
            [$document, $version] = DB::transaction(function () use ($request, $validated): array {
                $document = Document::create([
                    'user_id' => $request->user()->id,
                    'document_type_id' => $validated['document_type_id'],
                    'title' => $validated['title'],
                    'topic' => $validated['topic'] ?? null,
                    'keywords' => $validated['keywords'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'status' => Document::STATUS_UPLOADED,
                ]);

                $version = $this->documentVersionService->createInitialVersion(
                    $document,
                    $request->file('file'),
                );

                return [$document, $version];
            });
        } catch (TextExtractionException $exception) {
            report($exception);

            return $this->validationError(null, $exception->getMessage());
        } catch (Throwable $exception) {
            throw $exception;
        }

        return $this->created([
            'document' => $document->load('documentType'),
            'version' => $version,
            'extracted_text_preview' => mb_substr($version->extracted_text, 0, 500),
        ], 'Dokumen berhasil diunggah dan teks berhasil diekstrak.');
    }

    /**
     * @summary Detail dokumen
     * @description Mengembalikan informasi lengkap dokumen termasuk versi, hasil analisis, skor aspek, dan jumlah komentar reviewer. Hanya pemilik dokumen atau admin yang dapat mengakses.
     */
    public function show(Request $request, Document $document): JsonResponse
    {
        if ($document->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return $this->forbidden('Anda tidak memiliki akses ke dokumen ini.');
        }

        return $this->success($document->load([
            'documentType',
            'versions',
            'latestVersion',
            'analysisResults.aspectScores',
        ])->loadCount('reviewerComments'));
    }

    /**
     * @summary Perbarui metadata dokumen
     * @description Memperbarui judul, topik, kata kunci, deskripsi, atau tipe dokumen. Hanya pemilik dokumen yang dapat melakukan perubahan.
     */
    public function update(Request $request, Document $document): JsonResponse
    {
        if ($document->user_id !== $request->user()->id) {
            return $this->forbidden('Anda tidak memiliki akses untuk memperbarui dokumen ini.');
        }

        $validated = $request->validate([
            'document_type_id' => [
                'sometimes',
                'required',
                Rule::exists(DocumentType::class, 'id')->where('is_active', true),
            ],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'topic' => ['sometimes', 'nullable', 'string', 'max:255'],
            'keywords' => ['sometimes', 'nullable', 'string'],
            'description' => ['sometimes', 'nullable', 'string'],
        ]);

        $document->update($validated);

        return $this->success(
            $document->fresh(['documentType']),
            'Dokumen berhasil diperbarui.',
        );
    }

    /**
     * @summary Hapus dokumen
     * @description Menghapus dokumen beserta seluruh versi dan file terkait dari penyimpanan. Hanya pemilik dokumen yang dapat menghapus.
     */
    public function destroy(Request $request, Document $document): JsonResponse
    {
        if ($document->user_id !== $request->user()->id) {
            return $this->forbidden('Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        $paths = $document->versions()
            ->pluck('file_path')
            ->filter()
            ->values()
            ->all();

        DB::transaction(fn () => $document->delete());

        if ($paths !== []) {
            Storage::disk('local')->delete($paths);
        }

        return $this->success(null, 'Dokumen berhasil dihapus.');
    }
}
