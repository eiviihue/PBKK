<?php
namespace App\Controllers;
use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $q     = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $model->groupStart()->like('nim', $q)->orLike('nama', $q)->orLike('prodi', $q)->groupEnd();
        }
        return view('mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'mahasiswa' => $model->orderBy('nim', 'ASC')->findAll(),
            'q'         => $q,
        ]);
    }

    public function store()
    {
        $rules = [
            'nim'      => 'required|is_unique[mahasiswa.nim]',
            'nama'     => 'required|min_length[3]',
            'prodi'    => 'required',
            'angkatan' => 'required|integer',
            'email'    => 'required|valid_email',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        (new MahasiswaModel())->insert([
            'nim'      => $this->request->getPost('nim'),
            'nama'     => $this->request->getPost('nama'),
            'prodi'    => $this->request->getPost('prodi'),
            'angkatan' => (int) $this->request->getPost('angkatan'),
            'email'    => $this->request->getPost('email'),
        ]);
        return redirect()->to('/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        (new MahasiswaModel())->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa dihapus.');
    }
}
