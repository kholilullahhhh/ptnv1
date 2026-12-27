<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Helpers\ResponseHelper;
use App\Http\Requests\ProductsRequest;
use App\Imports\ProductsImport;
use App\Models\CoffeeLot;
use App\Models\CoffeeProcessing;
use App\Models\Media;
use App\Services\FileUploadService;
use App\Services\ProductsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ProductsController extends Controller
{
    public function __construct(
        protected ProductsService $service,
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $this->service->getPaginated($request->all());

        return view('pages.products.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        [$chainLots, $chainProcessings] = $this->chainOptions();

        return view('pages.products.create', compact('chainLots', 'chainProcessings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductsRequest $request)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('cover')) {
            $media = $this->fileUploadService->upload($request->file('cover'), 'products', 'public', [
                'width' => 800,
                'height' => 800,
                'crop' => true,
            ]);
            $data['cover'] = $media->path;
        }

        $this->service->create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = $this->service->find($id);
        if ($data instanceof \Illuminate\Database\Eloquent\Model) {
            $data->load([
                'lot.owner.farmerProfile.group',
                'lot.originLand.farmer.farmerProfile.group',
                'processing.sourceLot.owner.farmerProfile.group',
                'processing.sourceLot.originLand.farmer.farmerProfile.group',
                'processing.processor',
                'processing.cooperative',
                'processing.qcGrade',
                'cooperativeIntake.cooperative',
            ]);
        }

        return view('pages.products.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = $this->service->find($id);
        [$chainLots, $chainProcessings] = $this->chainOptions();

        return view('pages.products.edit', compact('data', 'chainLots', 'chainProcessings'));
    }

    /**
     * Pilihan lot hasil olahan & proses yang sudah masuk gudang Koperasi
     * untuk menautkan produk ke rantai pasok.
     */
    protected function chainOptions(): array
    {
        $chainLots = CoffeeLot::whereHas('warehouseIntake')
            ->orWhereHas('processingOutput')
            ->orderBy('code')
            ->get();

        $chainProcessings = CoffeeProcessing::with(['processor', 'outputLot'])
            ->where('status', 'in_warehouse')
            ->orderByDesc('id')
            ->get();

        return [$chainLots, $chainProcessings];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductsRequest $request, $id)
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('cover')) {
            $media = $this->fileUploadService->upload($request->file('cover'), 'products', 'public', [
                'width' => 800,
                'height' => 800,
                'crop' => true,
            ]);
            $data['cover'] = $media->path;
        }

        $this->service->update($id, $data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = $this->service->find($id);

        // Delete cover image if exists
        if ($product->cover) {
            // Find media by path
            $media = Media::where('path', $product->cover)->first();
            if ($media) {
                $this->fileUploadService->delete($media);
            }
        }

        $this->service->delete($id);

        if (request()->wantsJson()) {
            return ResponseHelper::success(null, 'Produk berhasil dihapus!');
        }

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Export products to Excel
     */
    public function exportExcel()
    {
        return Excel::download(new ProductsExport, 'daftar-produk-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export products to PDF
     */
    public function exportPdf()
    {
        $products = $this->service->all();
        $pdf = Pdf::loadView('pages.products.pdf', compact('products'));

        return $pdf->download('daftar-produk-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Import products from Excel
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('file'));

            return redirect()->back()->with('success', 'Data produk berhasil diimpor!');
        } catch (\Exception $e) {
            report($e);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengimpor data. Silakan periksa format file dan coba lagi.');
        }
    }

    /**
     * Normalisasi input form produk (termasuk field katalog baru).
     */
    protected function prepareData(ProductsRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['lot_id'] = filled($data['lot_id'] ?? null) ? (int) $data['lot_id'] : null;
        $data['processing_id'] = filled($data['processing_id'] ?? null) ? (int) $data['processing_id'] : null;
        $data['unit'] = filled($data['unit'] ?? null) ? $data['unit'] : 'kg';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        } else {
            $data['slug'] = strtolower(trim((string) $data['slug']));
        }

        foreach (['sku', 'category', 'origin', 'weight_grams', 'details'] as $key) {
            if (array_key_exists($key, $data) && blank($data[$key])) {
                $data[$key] = null;
            }
        }

        if (array_key_exists('sku', $data) && $data['sku'] !== null) {
            $data['sku'] = strtoupper(trim((string) $data['sku']));
        }

        return $data;
    }
}
