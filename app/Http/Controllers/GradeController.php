<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\GradeRequest;
use App\Models\CoffeeCommodity;
use App\Services\CoffeeGradeService;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function __construct(
        protected CoffeeGradeService $service
    ) {}

    public function index(Request $request)
    {
        $grades = $this->service->getPaginated($request->all());

        return view('pages.grades.index', compact('grades'));
    }

    public function create()
    {
        $commodities = CoffeeCommodity::orderBy('name')->get();

        return view('pages.grades.create', compact('commodities'));
    }

    public function store(GradeRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('grades.index')->with('success', 'Grade berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $grade = $this->service->find($id);
        $commodities = CoffeeCommodity::orderBy('name')->get();

        return view('pages.grades.edit', compact('grade', 'commodities'));
    }

    public function update(GradeRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('grades.index')->with('success', 'Grade berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Grade berhasil dihapus');
            }

            return redirect()->route('grades.index')->with('success', 'Grade berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus grade: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus grade');
        }
    }
}
