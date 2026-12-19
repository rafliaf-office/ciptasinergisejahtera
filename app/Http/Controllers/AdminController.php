<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard | Admin - Cipta Sinergi Sejahtera',
        ];
        // 
        return inertia_view('admin.dashboard', $data);
    }

    public function dashboard()
    {
        return $this->index();
    }
}
