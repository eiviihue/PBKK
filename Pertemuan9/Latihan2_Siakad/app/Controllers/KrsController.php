<?php
namespace App\Controllers;
use App\Models\{KrsModel, MahasiswaModel, MatakuliahModel};

class KrsController extends BaseController
{
    private const BOBOT = [
        'A' => 4.00, 'AB' => 3.50, 'B' => 3.00, 'BC' => 2.50,
        'C' => 2.00, 'D' => 1.00, 'E' => 0.00,
    ];

    public function index()
    {
        $mhsId = (int) $this->request->getGet('mahasiswa_id');
        $mhsModel = new MahasiswaModel();
        $krsModel = new KrsModel();

        $builder = $krsModel
            ->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mhs, matakuliah.kode_mk, matakuliah.nama_mk, matakuliah.sks')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id');

        if ($mhsId > 0) {
            $builder->where('krs.mahasiswa_id', $mhsId);
        }

        $krsList = $builder->orderBy('krs.id', 'DESC')->findAll();

        $totalSks = 0;
        $totalBobot = 0.0;
        foreach ($krsList as $row) {
            if ($row['nilai_angka'] !== null) {
                $totalSks += (int) $row['sks'];
                $totalBobot += ((int) $row['sks'] * (float) $row['nilai_angka']);
            }
        }
        $ipk = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;

        return view('krs/index', [
            'title'          => 'KRS & Kartu Hasil Studi (KHS)',
            'krsList'        => $krsList,
            'mahasiswaList'  => $mhsModel->findAll(),
            'matakuliahList' => (new MatakuliahModel())->findAll(),
            'selectedMhsId'  => $mhsId,
            'totalSks'       => $totalSks,
            'ipk'            => $ipk,
        ]);
    }

    public function store()
    {
        $mhsId = (int) $this->request->getPost('mahasiswa_id');
        $mkId  = (int) $this->request->getPost('matakuliah_id');

        $krsModel = new KrsModel();
        $exists = $krsModel->where(['mahasiswa_id' => $mhsId, 'matakuliah_id' => $mkId])->first();
        if ($exists) {
            return redirect()->back()->with('error', 'Mahasiswa sudah mengambil mata kuliah tersebut.');
        }

        $krsModel->insert([
            'mahasiswa_id'   => $mhsId,
            'matakuliah_id'  => $mkId,
            'tahun_akademik' => $this->request->getPost('tahun_akademik') ?: '2026/2027 Ganjil',
        ]);

        return redirect()->to('/krs')->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function updateNilai(int $id)
    {
        $huruf = (string) $this->request->getPost('nilai_huruf');
        if (! array_key_exists($huruf, self::BOBOT)) {
            return redirect()->back()->with('error', 'Nilai huruf tidak valid.');
        }

        (new KrsModel())->update($id, [
            'nilai_huruf' => $huruf,
            'nilai_angka' => self::BOBOT[$huruf],
        ]);

        return redirect()->back()->with('success', 'Nilai KHS berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new KrsModel())->delete($id);
        return redirect()->back()->with('success', 'Item KRS dihapus.');
    }
}
