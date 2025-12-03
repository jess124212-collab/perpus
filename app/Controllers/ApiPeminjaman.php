<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\DetailPeminjamanModel;
use CodeIgniter\RESTful\ResourceController;

class ApiPeminjaman extends ResourceController
{
    protected $modelName = 'App\Models\PeminjamanModel';
    protected $format    = 'json';

    // GET /api/peminjaman - Get all peminjaman dengan detail
    public function index()
    {
        $data = $this->model->getPeminjamanWithDetails();
        return $this->respond($data);
    }

    // GET /api/peminjaman/:id - Get single peminjaman dengan detail buku
    public function show($id = null)
    {
        $peminjaman = $this->model->getPeminjamanWithDetails($id);
        
        if (!$peminjaman) {
            return $this->failNotFound('Data peminjaman tidak ditemukan');
        }

        // Get detail buku
        $detailBuku = $this->model->getDetailBuku($id);
        $peminjaman['detail_buku'] = $detailBuku;
        
        return $this->respond($peminjaman);
    }

    // POST /api/peminjaman - Create peminjaman baru
    public function create()
    {
        $json = $this->request->getJSON(true);

        // Validasi input
        if (!isset($json['id_user']) || !isset($json['id_buku']) || !isset($json['tanggal_pinjam'])) {
            return $this->fail('Data tidak lengkap', 400);
        }

        // Start transaction
        $db = \Config\Database::connect();
        $db->transStart();

        // Insert ke tabel peminjaman (header)
        $dataPeminjaman = [
            'id_user' => $json['id_user'],
            'tanggal_pinjam' => $json['tanggal_pinjam']
        ];

        $id_peminjaman = $this->model->insert($dataPeminjaman);

        if (!$id_peminjaman) {
            $db->transRollback();
            return $this->fail('Gagal menyimpan peminjaman', 500);
        }

        // Insert ke tabel detail_peminjaman
        $detailModel = new DetailPeminjamanModel();
        
        // Support multiple books (array) atau single book
        $bukuList = is_array($json['id_buku']) ? $json['id_buku'] : [$json['id_buku']];
        
        foreach ($bukuList as $id_buku) {
            $dataDetail = [
                'id_peminjaman' => $id_peminjaman,
                'id_buku' => $id_buku
            ];
            $detailModel->insert($dataDetail);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Gagal menyimpan peminjaman', 500);
        }

        // Get data lengkap yang baru disimpan
        $newData = $this->model->getPeminjamanWithDetails($id_peminjaman);
        $newData['detail_buku'] = $this->model->getDetailBuku($id_peminjaman);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Peminjaman berhasil disimpan',
            'data' => $newData
        ]);
    }
}
