<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\portfolioModel;
use App\Models\blogModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman depan (Home)
     */
    public function index()
    {
        $portfolios = portfolioModel::with('category')->latest()->take(6)->get();
        $categories = DB::table('portfolio_category')->get();
        $blogs = blogModel::latest()->take(3)->get();

        $admin = User::first();

        return view('frontend.pages.index', compact('portfolios', 'categories', 'blogs', 'admin'));
    }
}