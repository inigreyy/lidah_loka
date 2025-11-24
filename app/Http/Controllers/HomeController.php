<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->take(8)->get();
        $testimonials = Testimonial::latest()->take(6)->get(); // ambil maksimal 6 testimoni

        return view('welcome', compact('menus', 'testimonials'));
    }

    public function menu()
    {
        $menus = Menu::all(); // retrieve all menus
        return view('pages.menu', compact('menus'));
    }

    public function kemitraan()
    {
        return view('pages.kemitraan');
    }

    public function blog()
    {
        return view('pages.blog');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }
}
