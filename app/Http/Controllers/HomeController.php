<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function home()
    {
        return view('home');
    }
    public function clients()
    {
        return view('clients.index');
    }
    public function addClient()
    {
        return view('clients.add');
    }
}
