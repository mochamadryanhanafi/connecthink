<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Services\SchoolService;
use Inertia\Inertia;

class SiswaController extends Controller
{
    protected $schoolService;

    public function __construct(SchoolService $schoolService)
    {
        $this->schoolService = $schoolService;
    }

    public function index()
    {
        return Inertia::render('Siswa/Index', [
            'schoolData' => $this->schoolService->getDashboardData()
        ]);
    }

    public function store(StoreSiswaRequest $request)
    {
        $this->schoolService->storeSiswa($request->validated());
        return back();
    }

    public function update(UpdateSiswaRequest $request, $id)
    {
        $this->schoolService->updateSiswa($id, $request->validated());
        return back();
    }

    public function destroy($id)
    {
        $this->schoolService->deleteSiswa($id);
        return back();
    }
}