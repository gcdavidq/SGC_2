<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConvenioController extends Controller
{
    public function index()
    {
        return view('convenios.index');
    }
    public function create()
    {
        return view('convenio.create');
    }
}
