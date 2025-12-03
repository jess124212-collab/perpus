<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_peminjaman';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_user', 'tanggal_pinjam'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Get peminjaman dengan detail user dan buku
    public function getPeminjamanWithDetails($id_peminjaman = null)
    {
        $builder = $this->db->table('peminjaman');
        $builder->select('peminjaman.*, user.username, 
                         GROUP_CONCAT(buku.nama_buku SEPARATOR ", ") as nama_buku,
                         GROUP_CONCAT(buku.penerbit SEPARATOR ", ") as penerbit,
                         COUNT(detail_peminjaman.id_buku) as jumlah_buku');
        $builder->join('user', 'user.id_user = peminjaman.id_user');
        $builder->join('detail_peminjaman', 'detail_peminjaman.id_peminjaman = peminjaman.id_peminjaman');
        $builder->join('buku', 'buku.id = detail_peminjaman.id_buku');
        $builder->groupBy('peminjaman.id_peminjaman');
        
        if ($id_peminjaman) {
            $builder->where('peminjaman.id_peminjaman', $id_peminjaman);
            return $builder->get()->getRowArray();
        }
        
        return $builder->orderBy('peminjaman.id_peminjaman', 'DESC')->get()->getResultArray();
    }

    // Get detail buku dari peminjaman tertentu
    public function getDetailBuku($id_peminjaman)
    {
        $builder = $this->db->table('detail_peminjaman');
        $builder->select('detail_peminjaman.*, buku.nama_buku, buku.penerbit');
        $builder->join('buku', 'buku.id = detail_peminjaman.id_buku');
        $builder->where('detail_peminjaman.id_peminjaman', $id_peminjaman);
        
        return $builder->get()->getResultArray();
    }
}
