<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Exports\ProductsExport;
use App\Helpers\ResponseHelper;
use App\Http\Requests\ProductsRequest;
use App\Http\Resources\Web\ProductsResource;
use App\Imports\ProductsImport;
use App\Models\Media;
use App\Models\Products;
use App\Services\FileUploadService;
use App\Services\ProductsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Maatwebsite\Excel\Facades\Excel;

class ProductsController extends Controller
{
    public function __construct(
        protected ProductsService $service,
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * GET /api/v1/web/products
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $this->service->getPaginated($request->all());

        return ProductsResource::collection($data)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/products/options
     * Pengganti create() karena tidak terdapat data tambahan
     * yang dibutuhkan untuk form tambah produk.
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [],
        ]);
    }

    /**
     * POST /api/v1/web/products
     */
    public function store(ProductsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('cover')) {
            $media = $this->fileUploadService->upload(
                $request->file('cover'),
                'products',
                'public',
                [
                    'width' => 500,
                    'height' => 500,
                    'crop' => true,
                ]
            );

            $data['cover'] = $media->path;
        }

        $product = $this->service->create($data);

        if ($product instanceof Products) {
            return (new ProductsResource($product))
                ->additional([
                    'success' => true,
                    'message' => 'Produk berhasil ditambahkan!',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan!',
        ], 201);
    }

    /**
     * GET /api/v1/web/products/{id}
     * Detail produk.
     */
    public function show(int $id): JsonResponse|ProductsResource
    {
        $data = $this->service->find($id);

        if (! $data) {
            return $this->notFound();
        }

        return (new ProductsResource($data))
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/products/{id}/edit
     * Detail produk untuk mengisi form edit.
     */
    public function edit(int $id): JsonResponse|ProductsResource
    {
        $data = $this->service->find($id);

        if (! $data) {
            return $this->notFound();
        }

        return (new ProductsResource($data))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/products/{id}
     */
    public function update(ProductsRequest $request, int $id): JsonResponse
    {
        $product = $this->service->find($id);

        if (! $product) {
            return $this->notFound();
        }

        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('cover')) {
            $media = $this->fileUploadService->upload(
                $request->file('cover'),
                'products',
                'public',
                [
                    'width' => 500,
                    'height' => 500,
                    'crop' => true,
                ]
            );

            $data['cover'] = $media->path;
        }

        $this->service->update($id, $data);

        $product = $this->service->find($id);

        if (! $product) {
            return $this->notFound();
        }

        return (new ProductsResource($product))
            ->additional([
                'success' => true,
                'message' => 'Produk berhasil diperbarui!',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/products/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $product = $this->service->find($id);

        if (! $product) {
            return $this->notFound();
        }

        // Delete cover image if exists
        if ($product->cover) {
            // Find media by path
            $media = Media::where('path', $product->cover)->first();

            if ($media) {
                $this->fileUploadService->delete($media);
            }
        }

        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus!',
        ]);
    }

    /**
     * GET /api/v1/web/products/export/excel
     * Export products to Excel.
     */
    public function exportExcel()
    {
        return Excel::download(
            new ProductsExport,
            'daftar-produk-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * GET /api/v1/web/products/export/pdf
     * Export products to PDF.
     */
    public function exportPdf()
    {
        $products = $this->service->all();

        $pdf = Pdf::loadView(
            'pages.products.pdf',
            compact('products')
        );

        return $pdf->download(
            'daftar-produk-' . date('Y-m-d') . '.pdf'
        );
    }

    /**
     * POST /api/v1/web/products/import/excel
     * Import products from Excel.
     */
    public function importExcel(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(
                new ProductsImport,
                $request->file('file')
            );

            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil diimpor!',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengimpor data. Silakan periksa format file dan coba lagi.',
            ], 422);
        }
    }

    /**
     * Response ketika produk tidak ditemukan.
     */
    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Produk tidak ditemukan.',
        ], 404);
    }
}
