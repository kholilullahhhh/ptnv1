<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\OrganizationRequest;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Services\OrganizationService;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function __construct(
        protected OrganizationService $service
    ) {}

    public function index(Request $request)
    {
        $organizations = $this->service->getPaginated($request->all());

        return view('pages.organizations.index', compact('organizations'));
    }

    public function create()
    {
        $users = $this->availableUsers();

        return view('pages.organizations.create', compact('users'));
    }

    public function store(OrganizationRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('organizations.index')->with('success', 'Organisasi berhasil ditambahkan');
    }

    public function show(int $id)
    {
        $organization = $this->service->find($id);

        return view('pages.organizations.show', compact('organization'));
    }

    public function edit(int $id)
    {
        $organization = $this->service->find($id);

        return view('pages.organizations.edit', compact('organization'));
    }

    public function update(OrganizationRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('organizations.index')->with('success', 'Organisasi berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Organisasi berhasil dihapus');
            }

            return redirect()->route('organizations.index')->with('success', 'Organisasi berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus organisasi: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus organisasi');
        }
    }

    /**
     * User dengan role kelompok/cooperative/exporter/prosesor yang belum terhubung ke organisasi manapun.
     */
    private function availableUsers()
    {
        $linkedUserIds = Organization::withTrashed()->pluck('user_id');

        return User::whereIn('role_id', Role::whereIn('slug', ['kelompok', 'cooperative', 'exporter', 'prosesor'])->pluck('id'))
            ->whereNotIn('id', $linkedUserIds)
            ->with('role')
            ->get();
    }
}
