<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Services\SchoolService;
use Inertia\Inertia;

class DashboardController extends Controller
{
    protected $schoolService;

    public function __construct(SchoolService $schoolService)
    {
        $this->schoolService = $schoolService;
    }

    public function index()
    {
        $data = $this->schoolService->getDashboardData();
        return Inertia::render('Dashboard', [
            'schoolData' => $data
        ]);
    }

    public function storeKelas(StoreKelasRequest $request)
    {
        $this->schoolService->storeKelas($request->validated());
        return to_route('dashboard');
    }

    public function updateKelas(UpdateKelasRequest $request, $id)
    {
        $this->schoolService->updateKelas($id, $request->validated());
        return to_route('dashboard');
    }

    public function destroyKelas($id)
    {
        $this->schoolService->deleteKelas($id);
        return to_route('dashboard');
    }

    public function storeGuru(StoreGuruRequest $request)
    {
        $this->schoolService->storeGuru($request->validated());
        return to_route('dashboard');
    }

    public function updateGuru(UpdateGuruRequest $request, $id)
    {
        $this->schoolService->updateGuru($id, $request->validated());
        return to_route('dashboard');
    }

    public function destroyGuru($id)
    {
        $this->schoolService->deleteGuru($id);
        return to_route('dashboard');
    }

    public function storeSiswa(StoreSiswaRequest $request)
    {
        $this->schoolService->storeSiswa($request->validated());
        return to_route('dashboard');
    }

    public function updateSiswa(UpdateSiswaRequest $request, $id)
    {
        $this->schoolService->updateSiswa($id, $request->validated());
        return to_route('dashboard');
    }

    public function destroySiswa($id)
    {
        $this->schoolService->deleteSiswa($id);
        return to_route('dashboard');
    }
}