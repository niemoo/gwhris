<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\MenuModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $ptConfig = config('PT');
        return view('auth/select_pt', ['ptList' => $ptConfig->list]);
    }

    public function selectPT()
    {
        $selectedPT = $this->request->getPost('pt');
        $ptConfig   = config('PT');

        if (!array_key_exists($selectedPT, $ptConfig->list)) {
            return redirect()->to('/')->with('error', 'PT tidak valid.');
        }

        session()->set('selected_pt_temp', $selectedPT);
        session()->set('selected_pt_name', $ptConfig->list[$selectedPT]['name']);

        return redirect()->to('/login');
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        if (!session()->get('selected_pt_temp')) {
            return redirect()->to('/')->with('error', 'Silakan pilih PT terlebih dahulu.');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username   = $this->request->getPost('username');
        $password   = $this->request->getPost('password');
        $selectedPT = session()->get('selected_pt_temp');

        // Set active_pt sementara agar BaseModel konek ke DB yang benar
        session()->set('active_pt', $selectedPT);

        $userModel = new UserModel();
        $user      = $userModel->getUserWithRole($username);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            session()->remove('active_pt');
            return redirect()->to('/login')->with('error', 'Username atau password salah.');
        }

        // Decode permissions dari JSON
        $permissions = json_decode($user['permissions'], true) ?? [];

        // Ambil menu yang bisa diakses
        $menuModel     = new MenuModel();
        $accessibleMenus = $menuModel->getAccessibleMenus($permissions);

        // Set semua session
        session()->set([
            'isLoggedIn'     => true,
            'active_pt'      => $selectedPT,
            'active_pt_name' => session()->get('selected_pt_name'),
            'user_id'        => $user['id'],
            'user_nik'       => $user['nik'],
            'user_nama'      => $user['username'],
            'user_role'      => $user['role_name'],
            'permissions'    => $permissions,
            'menus'          => array_values($accessibleMenus),
        ]);

        // Update last login
        $userModel->updateLastLogin($user['id']);

        // Hapus session sementara
        session()->remove('selected_pt_temp');
        session()->remove('selected_pt_name');

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}