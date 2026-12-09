<?php
namespace App\Controllers;
use App\Models\{DosenModel, KrsModel, MahasiswaModel, MatakuliahModel};

class DashboardController extends BaseController
{
    public function index()
    {
        $mhsModel = new MahasiswaModel();
        $dsnModel = new DosenModel();
        $mkModel  = new MatakuliahModel();
        $krsModel = new KrsModel();

        $recentKrs = $krsModel
            ->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mhs, matakuliah.kode_mk, matakuliah.nama_mk, matakuliah.sks')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->orderBy('krs.id', 'DESC')
            ->findAll(6);

        return view('dashboard/index', [
            'title'       => 'Dashboard SIAKAD',
            'totalMhs'    => $mhsModel->countAllResults(),
            'totalDosen'  => $dsnModel->countAllResults(),
            'totalMk'     => $mkModel->countAllResults(),
            'totalKrs'    => $krsModel->countAllResults(),
            'recentKrs'   => $recentKrs,
        ]);
    }
}
