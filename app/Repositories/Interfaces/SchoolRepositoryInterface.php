<?php

namespace App\Repositories\Interfaces;

interface SchoolRepositoryInterface
{
    public function getAllClassesWithRelations();
    public function createKelas(array $data);
    public function updateKelas($id, array $data);
    public function deleteKelas($id);
    
    public function createSiswa(array $data);
    public function updateSiswa($id, array $data);
    public function deleteSiswa($id);

    public function createGuru(array $data);
    public function updateGuru($id, array $data);
    public function deleteGuru($id);
}