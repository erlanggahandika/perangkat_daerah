<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanModel extends Model
{
    protected $table            = 'permintaan'; 
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nomor',
        'judul',
        'jenis',
        'deskripsi',
        'target_tanggal',
        'prioritas',
        'status',
        'alasan_penolakan',
        'perangkat_daerah_id',
        'pemohon_id',
        'developer_id',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'judul'          => 'required|min_length[5]|max_length[200]',
        'jenis'          => 'required|in_list[aplikasi_baru,pengembangan_fitur,perbaikan_bug]',
        'deskripsi'      => 'required|min_length[10]',
        'target_tanggal' => 'permit_empty|valid_date[Y-m-d]',
    ];
    protected $validationMessages = [
        'judul'     => ['required' => 'Judul wajib diisi', 'min_length' => 'Judul minimal 5 karakter'],
        'jenis'     => ['required' => 'Jenis wajib diisi', 'in_list' => 'Jenis tidak valid'],
        'deskripsi' => ['required' => 'Deskripsi wajib diisi', 'min_length' => 'Deskripsi minimal 10 karakter'],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true; // aturan untuk field yang tidak dikirim dilewati saat update
}