<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
         
            'id'                ,
            'nama'               ,
            'username'            ,
            'email'               ,
            'password'             , // hash bcrypt
            'peran'                ,
            'perangkat_daerah_id'  ,
            'is_active'            ,
            'created_at'           ,
            'updated_at'           ,
      
    ];


    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
 
    public const PERAN_ADMIN     = 'admin';
    public const PERAN_DEVELOPER = 'developer';
    public const PERAN_OPERATOR  = 'operator';
    public const PERAN           = [self::PERAN_ADMIN, self::PERAN_DEVELOPER, self::PERAN_OPERATOR];


    // Validation
    protected $validationRules      = [
         'nama'                => 'required|max_length[100]',
        'username'            => 'required|alpha_numeric_punct|max_length[50]|is_unique[users.username,id,{id}]',
        'email'               => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
        'peran'               => 'required|in_list[admin,developer,operator]',
        'perangkat_daerah_id' => 'permit_empty|is_natural_no_zero',
    ];

    // Password di-hash otomatis (bcrypt) setiap insert/update.
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $event): array
    {
        if (isset($event['data']['password']) && $event['data']['password'] !== '') {
            $event['data']['password'] = self::hash($event['data']['password']);
        } else {
            unset($event['data']['password']); // jangan menimpa hash lama dengan kosong
        }

        return $event;
    }

     public static function hash(string $plain): string
    {
        return password_hash($plain, PASSWORD_BCRYPT, ['cost' => 10]);
    }

    /**
     * Cari pengguna berdasarkan username ATAU email (tanpa membedakan huruf besar/kecil).
     */
    public function findByLogin(string $login): ?array
    {
        return $this->groupStart()
                ->where('username', $login)
                ->orWhere('email', $login)
            ->groupEnd()
            ->first();
    }

    /**
     * Data pengguna yang aman dikirim ke klien (tanpa password).
     */
    public function toPublic(array $user): array
    {
        $perangkat = null;
        if (! empty($user['perangkat_daerah_id'])) {
            $pd = model(PerangkatDaerahModel::class)->find($user['perangkat_daerah_id']);
            if ($pd) {
                $perangkat = [
                    'id'    => (int) $pd['id'],
                    'nama'  => $pd['nama'],
                    'kode'  => $pd['kode'],
                    'jenis' => $pd['jenis'],
                ];
            }
        }

        return [
            'id'               => (int) $user['id'],
            'nama'             => $user['nama'],
            'username'         => $user['username'],
            'email'            => $user['email'],
            'peran'            => $user['peran'],
            'perangkat_daerah' => $perangkat,
        ];
    }
    

   
}
