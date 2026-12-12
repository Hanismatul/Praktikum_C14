<?php

namespace App\Controllers;

class MataKuliah extends BaseController
{
    public function index()
    {
        $data['mataKuliah'] = [
            ['kode' => 'SIN303', 'nama' => 'Pemrograman'],
        ];

        return view('mata_kuliah', $data);
    }
}