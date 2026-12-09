<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $userModel   = new UserModel();

        $allBarang = $barangModel->findAll();
        $totalStok = array_sum(array_column($allBarang, 'stok'));
        $totalNilai = 0;
        foreach ($allBarang as $b) {
            $totalNilai += ((int) $b['harga'] * (int) $b['stok']);
        }

        $data = [
            'title'       => 'Dashboard - SBAdmin CI4',
            'totalBarang' => count($allBarang),
            'totalStok'   => $totalStok,
            'totalNilai'  => $totalNilai,
            'totalUsers'  => $userModel->countAllResults(),
            'recentItems' => $barangModel->orderBy('id', 'DESC')->findAll(5),
        ];

        return view('dashboard/index', $data);
    }
}
