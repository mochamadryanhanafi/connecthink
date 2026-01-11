<?php

namespace App\Services;

use App\Repositories\Interfaces\SchoolRepositoryInterface;
use Illuminate\Support\Facades\DB;

class SchoolService
{
    protected $repository;

    public function __construct(SchoolRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getDashboardData()
    {
        return $this->repository->getAllClassesWithRelations();
    }

    public function storeKelas(array $data)
    {
        return DB::transaction(fn() => $this->repository->createKelas($data));
    }

    public function updateKelas($id, array $data)
    {
        return DB::transaction(fn() => $this->repository->updateKelas($id, $data));
    }

    public function deleteKelas($id)
    {
        return DB::transaction(fn() => $this->repository->deleteKelas($id));
    }

    public function storeSiswa(array $data)
    {
        return DB::transaction(fn() => $this->repository->createSiswa($data));
    }

    public function updateSiswa($id, array $data)
    {
        return DB::transaction(fn() => $this->repository->updateSiswa($id, $data));
    }

    public function deleteSiswa($id)
    {
        return DB::transaction(fn() => $this->repository->deleteSiswa($id));
    }

    public function storeGuru(array $data)
    {
        return DB::transaction(fn() => $this->repository->createGuru($data));
    }

    public function updateGuru($id, array $data)
    {
        return DB::transaction(fn() => $this->repository->updateGuru($id, $data));
    }

    public function deleteGuru($id)
    {
        return DB::transaction(fn() => $this->repository->deleteGuru($id));
    }
}