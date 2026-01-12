<?php

namespace App\Http\Controllers;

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
        // Dashboard tetap butuh data untuk Ringkasan Statistik
        return Inertia::render('Dashboard', [
            'schoolData' => $this->schoolService->getDashboardData()
        ]);
    }
}