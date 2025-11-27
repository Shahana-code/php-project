<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Contain_controller extends Controller
{
    //
    function index()
    {
        return view('contain');

    }
    function add(Request $request)
    {

        print_r("hello!");
        exit;
    }

}
