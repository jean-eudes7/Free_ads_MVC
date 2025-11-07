<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index()
    {
        return view('annonces.index'); // Vue pour afficher la liste
    }

    public function create()
    {
        return view('annonces.create'); // Vue pour créer une annonce
    }
}
