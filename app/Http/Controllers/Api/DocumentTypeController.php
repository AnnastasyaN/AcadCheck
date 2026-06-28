<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Documents')]
class DocumentTypeController extends Controller
{
    use ApiResponse;

    /**
     * @summary Daftar tipe dokumen
     * @description Mengembalikan seluruh tipe dokumen yang aktif, diurutkan berdasarkan label.
     */
    public function index(): JsonResponse
    {
        return $this->success(
            DocumentType::query()
                ->where('is_active', true)
                ->orderBy('label')
                ->get(['id', 'name', 'label', 'description']),
        );
    }
}
