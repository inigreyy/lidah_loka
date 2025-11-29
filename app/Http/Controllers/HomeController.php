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
        $menus = Menu::all();
        $testimonials = Testimonial::all();
        return view('welcome', compact('menus', 'testimonials'));
    }

    public function menu()
    {
        $menus = Menu::all();
        return view('pages.menu', compact('menus'));
    }

    public function kemitraan()
    {
        return view('pages.kemitraan');
    }

    public function blog()
    {
        $blogs = Blog::orderBy('id', 'DESC')->paginate(10);
        return view('pages.blog', compact('blogs'));
    }

    public function showBlog($id)
    {
        $blog = Blog::findOrFail($id);
        return view('pages.blog-detail', compact('blog'));
    }

    public function gallery()
    {
        $galleries = Gallery::orderBy('id', 'DESC')->paginate(10);
        return view('pages.gallery', compact('galleries'));
    }

    public function kontak()
    {
        $menus = Menu::all();
        return view('pages.kontak', compact('menus'));
    }

    public function profile()
    {
        $galleries = Gallery::orderBy('id', 'DESC')->get();
        return view('profile', compact('galleries'));
    }
}
