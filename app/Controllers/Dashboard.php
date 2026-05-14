<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title'     => 'Dashboard',
            'user_nama' => session()->get('user_nama'),
            'pt_name'   => session()->get('active_pt_name'),
        ];

        return view('dashboard/index', $data);
    }
}