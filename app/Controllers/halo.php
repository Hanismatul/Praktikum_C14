<?php

namespace App\Controllers;

class Halo extends BaseController
{
    public function index(): string
    {
        $data = ['nama' => 'Isma'];
        return view('halo', $data);
    }
}