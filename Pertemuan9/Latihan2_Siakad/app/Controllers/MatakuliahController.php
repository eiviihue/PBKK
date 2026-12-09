<?php
namespace App\Controllers;
use App\Models\{DosenModel, MatakuliahModel};

class MatakuliahController extends BaseController
{
    public function index()
    {
        $mkModel = new MatakuliahModel();
        $list = $mkModel
            ->select('matakuliah.*, dosen.nama AS nama_dosen')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id')
            ->orderBy('semester', 'ASC')
            ->findAll();

        return view('matakuliah/index', [
            'title'      => 'Data Mata Kuliah',
            'matakuliah' => $list,
            'dosenList'  => (new DosenModel())->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['kode_mk' => 'required|is_unique[matakuliah.kode_mk]', 'nama_mk' => 'required', 'sks' => 'required|integer', 'semester' => 'required|integer', 'dosen_id' => 'required|integer'])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        (new MatakuliahModel())->insert([
            'kode_mk'  => $this->request->getPost('kode_mk'),
            'nama_mk'  => $this->request->getPost('nama_mk'),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
            'dosen_id' => (int) $this->request->getPost('dosen_id'),
        ]);
        return redirect()->to('/matakuliah')->with('success', 'Mata kuliah ditambahkan.');
    }

    public function delete(int $id)
    {
        (new MatakuliahModel())->delete($id);
        return redirect()->to('/matakuliah')->with('success', 'Mata kuliah dihapus.');
    }
}
