<?php

namespace App\Repositories;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Guru;
use App\Repositories\Interfaces\SchoolRepositoryInterface;

class SchoolRepository implements SchoolRepositoryInterface
{
    public function getAllClassesWithRelations()
    {
        return Kelas::with(['siswas', 'gurus'])->get();
    }

    public function createKelas(array $data)
    {
        return Kelas::create($data);
    }

    public function updateKelas($id, array $data)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update($data);
        return $kelas;
    }

    public function deleteKelas($id)
    {
        return Kelas::destroy($id);
    }

    public function createSiswa(array $data)
    {
        return Siswa::create($data);
    }

    public function updateSiswa($id, array $data)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($data);
        return $siswa;
    }

    public function deleteSiswa($id)
    {
        return Siswa::destroy($id);
    }

    public function createGuru(array $data)
    {
        return Guru::create($data);
    }

    public function updateGuru($id, array $data)
    {
        $guru = Guru::findOrFail($id);
        $guru->update($data);
        return $guru;
    }

    public function deleteGuru($id)
    {
        return Guru::destroy($id);
    }
}