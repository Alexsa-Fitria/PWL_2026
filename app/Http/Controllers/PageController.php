<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index() {
        return 'Selamat Datang';
    }
    public function about() {
        return 'Nama: Alexsa Fitria Ayu Siswoyo <br> NIM: 244107020020';
    }
    public function articles($id) {
        return 'Halaman Artikel dengan id' . $id;
    }
}
