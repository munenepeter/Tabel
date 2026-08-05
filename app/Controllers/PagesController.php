<?php

namespace App\Controllers;

use Tabel\Controllers\MainController;

class PagesController extends MainController {

    public function index() {
        return view('index');
    }

    public function docs() {
        return view('docs');
    }
}
