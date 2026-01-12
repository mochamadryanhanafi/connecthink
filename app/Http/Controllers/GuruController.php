<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Services\SchoolService;
use Inertia\Inertia;

class GuruController extends Controller
{
    protected $schoolService;

    public function __construct(SchoolService $schoolService)
    {
        $this->schoolService = $schoolService;
    }

    public function index()
    {
        return Inertia::render('Guru/Index', [
            'schoolData' => $this->schoolService->getDashboardData()
        ]);
    }

    public function store(StoreGuruRequest $request)
    {
        $this->schoolService->storeGuru($request->validated());
        return back();
    }

    public function update(UpdateGuruRequest $request, $id)
    {
        $this->schoolService->updateGuru($id, $request->validated());
        return back();
    }

    public function destroy($id)
    {
        $this->schoolService->deleteGuru($id);
        return back();
    }
}