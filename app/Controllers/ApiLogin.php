<?php

namespace App\Controllers;

use App\Models\LoginModel;
use CodeIgniter\RESTful\ResourceController;

class ApiLogin extends ResourceController
{
    protected $modelName = 'App\Models\LoginModel';
    protected $format    = 'json';

    // GET /api/login
    public function index()
    {
        $data = $this->model->orderBy('id_user', 'DESC')->findAll();
        return $this->respond($data);
    }

    // POST /api/login
    public function create()
    {
        $json = $this->request->getJson(true);

        // Validasi input
        if (!isset($json['username']) || !isset($json['password'])) {
            return $this->fail('Username dan password harus diisi', 400);
        }

        // Cari user berdasarkan username
        $user = $this->model
            ->where('username', $json['username'])
            ->first();

        if (!$user) {
            return $this->failUnauthorized("Username atau password salah");
        }

        // Verifikasi password (plain text)
        if ($json['password'] !== $user['password']) {
            return $this->failUnauthorized("Username atau password salah");
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'Login berhasil',
            'user' => $user
        ]);
    }
}
