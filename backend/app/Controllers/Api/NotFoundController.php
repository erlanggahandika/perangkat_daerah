<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class NotFoundController extends BaseController
{
    public function index()
    {
        return $this->response->setStatusCode(404)->setJSON([
            'success' => false,
            'message' => 'Endpoint tidak ditemukan',
            'data'    => null,
        ]);
    }
}