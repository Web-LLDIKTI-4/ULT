<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KabagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kabag.index');
    }
}
