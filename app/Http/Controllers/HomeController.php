<?php


namespace App\Http\Controllers;

use App\Models\Home;
// use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index() 
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera',
        ];
        // 
        return inertia_view('home', $data);
    }
    public function about_us()
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera - Tentang Kami'
        ];
        // 
        return inertia_view('about_us', $data);
    }
    public function block()
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera - Blok',
        ];
        // 
        return inertia_view('home.block.block', $data);
    }
    public function show_block()
    {
        $data = [
            'title' => 'Cipta Sinergi Sejahtera - Blok',
        ];
        // 
        return inertia_view('home.block.block', $data);
    }
}
