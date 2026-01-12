<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Services\SchoolService;
use Inertia\Inertia;

class KelasController extends Controller
{
    protected $schoolService;

    public function __construct(SchoolService $schoolService)
    {
        $this->schoolService = $schoolService;
    }

    public function index()
    {
        return Inertia::render('Kelas/Index', [
            'schoolData' => $this->schoolService->getDashboardData()
        ]);
    }

    public function store(StoreKelasRequest $request)
    {
        $this->schoolService->storeKelas($request->validated());
        return back();
    }

    public function update(UpdateKelasRequest $request, $id)
    {
        $this->schoolService->updateKelas($id, $request->validated());
        return back();
    }

    public function destroy($id)
    {
        $this->schoolService->deleteKelas($id);
        return back();
    }
}