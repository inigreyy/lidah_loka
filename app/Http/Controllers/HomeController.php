<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function menu()
    {
        return view('menu');
    }

    public function kemitraan()
    {
        return view('kemitraan');
    }

    public function blog()
    {
        return view('blog');
    }

    public function showBlog($blog)
    {
        return view('blog-show', [
            'blog' => $blog
        ]);
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function profile()
    {
        return view('profile');
    }
}
