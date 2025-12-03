<?php

namespace App\Controllers;

use App\Models\bukuModel;
use CodeIgniter\RESTful\ResourceController;

class Api extends ResourceController
{
    protected $modelName = 'App\Models\bukuModel';
    protected $format    = 'json';

    // GET /api
    public function index()
    {
        $data = $this->model->orderBy('id', 'DESC')->findAll();
        return $this->respond($data);
    }

    // POST /api
    public function create()
    {
        $json = $this->request->getJSON(true);

        // cek input
        if (!$json || empty($json['nama_buku']) || empty($json['penerbit'])) {
            return $this->failValidationErrors("Nama buku dan Penerbit wajib di isi");
        }

        $this->model->insert([
            'nama_buku' => $json['nama_buku'],
            'penerbit'  => $json['penerbit'],
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'data'   => $json
        ]);
    }

    // PUT /api/{id}
    public function update($id = null)
    {
        $json = $this->request->getJSON(true);

        if (!$id || !$json) {
            return $this->fail("data tidak ditemukan", 404);
        }

        if (empty($json['nama_buku']) || empty($json['penerbit'])) {
            return $this->failValidationErrors("Nama buku dan penerbit wajib di isi");
        }

        $exist = $this->model->find($id);

        if (!$exist) {
            return $this->failNotFound("data tidak ditemukan");
        }

        $this->model->update($id, [
            'nama_buku' => $json['nama_buku'],
            'penerbit'  => $json['penerbit'],
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'data berhasil di update',
            'data'    => $json
        ]);
    }

    // GET /api/{id}
    public function show($id = null)
    {
        if (!$id) {
            return $this->fail("id tidak boleh kosong");
        }

        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound("data tidak ditemukan");
        }

        return $this->respond($data);
    }

    // DELETE /api/{id}
    public function delete($id = null)
    {
        if (!$id) {
            return $this->fail("id tidak boleh kosong");
        }

        $exist = $this->model->find($id);

        if (!$exist) {
            return $this->failNotFound("data tidak ditemukan");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => 'data berhasil dihapus'
        ]);
    }
}
