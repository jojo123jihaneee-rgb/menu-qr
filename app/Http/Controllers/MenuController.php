<?php
namespace App\Http\Controllers;

use App\Models\Categorie;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Categorie::with('plats')->orderBy('ordre')->get();
        return view('menu', compact('categories'));
    }
}