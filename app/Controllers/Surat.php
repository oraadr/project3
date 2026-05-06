<?php

namespace App\Controllers;

use App\Models\WargaModel;
use Dompdf\Dompdf;

class Surat extends BaseController
{
    protected $wargaModel;

    public function __construct()
    {
        $this->wargaModel = new WargaModel();
    }

    // halaman utama
    public function index()
    {
        return view('surat/index');
    }

    // =========================
    // BUAT SURAT (PDF)
    // =========================
    public function buat()
    {
        $nama = $this->request->getPost('nama');

        // validasi input
        if (!$nama) {
            return redirect()->to('/surat')->with('error', 'Nama tidak boleh kosong');
        }

        // cari data warga
        $data = $this->wargaModel->like('nama', $nama)->first();

        if (!$data) {
            return redirect()->to('/surat')->with('error', 'Data tidak ditemukan');
        }

        // load HTML view
        $html = view('surat/template', ['data' => $data]);

        // Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream("surat.pdf", ["Attachment" => false]);
    }

    // =========================
    // IMPORT CSV
    // =========================
    public function importExcel()
    {
        $file = $this->request->getFile('file');

        // validasi file
        if (!$file || !$file->isValid()) {
            return redirect()->to('/surat')->with('error', 'File tidak valid');
        }

        $ext = $file->getClientExtension();

        if ($ext != 'csv') {
            return redirect()->to('/surat')->with('error', 'Gunakan file CSV!');
        }

        $handle = fopen($file->getTempName(), 'r');

        if (!$handle) {
            return redirect()->to('/surat')->with('error', 'Gagal membaca file CSV');
        }

        $no = 0;

        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

            // skip header
            if ($no > 0) {

                // skip kalau nama kosong
                if (empty($row[1])) continue;

                // cek duplikat NIK (optional)
                $cek = $this->wargaModel->where('nik', $row[0])->first();
                if ($cek) continue;

                $this->wargaModel->insert([
                    'nik'            => $row[0] ?? '',
                    'nama'           => $row[1] ?? '',
                    'tempat_lahir'   => $row[2] ?? '',
                    'tanggal_lahir'  => $row[3] ?? '',
                    'alamat'         => $row[4] ?? '',
                    'jenis_kelamin'  => $row[5] ?? '',
                    'agama'          => $row[6] ?? '',
                    'pekerjaan'      => $row[7] ?? '',
                ]);
            }

            $no++;
        }

        fclose($handle);

        return redirect()->to('/surat')->with('success', 'Data CSV berhasil diimport!');
    }
}