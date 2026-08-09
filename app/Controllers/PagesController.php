<?php

namespace App\Controllers;

class PagesController extends Controller {

    public function index() {
        return view('index');
    }

    public function docs() {
        return view('docs');
    }
}
