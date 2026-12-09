<?php
namespace App\Controllers;
use App\Models\DosenModel;

class DosenController extends BaseController
{
    public function index()
    {
        return view('dosen/index', [
            'title' => 'Data Dosen',
            'dosen' => (new DosenModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['nidn' => 'required|is_unique[dosen.nidn]', 'nama' => 'required', 'bidang' => 'required', 'email' => 'required|valid_email'])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        (new DosenModel())->insert([
            'nidn'   => $this->request->getPost('nidn'),
            'nama'   => $this->request->getPost('nama'),
            'bidang' => $this->request->getPost('bidang'),
            'email'  => $this->request->getPost('email'),
        ]);
        return redirect()->to('/dosen')->with('success', 'Data dosen ditambahkan.');
    }

    public function delete(int $id)
    {
        (new DosenModel())->delete($id);
        return redirect()->to('/dosen')->with('success', 'Data dosen dihapus.');
    }
}
