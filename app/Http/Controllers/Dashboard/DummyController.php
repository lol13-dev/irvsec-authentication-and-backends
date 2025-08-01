<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DummyController extends Controller
{
    public function index()
    {
        
        return view('backend.templates.index');
    }

    public function create()
    {
        return view('backend.templates.create');
    }

    public function edit(Request $request)
    {
        return view('backend.templates.edit');
    }
}
