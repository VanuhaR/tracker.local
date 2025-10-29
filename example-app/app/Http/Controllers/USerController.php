<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class USerController extends Controller
{
    public function create ()
    {
        return viev ( view: 'user.create');
    }

    public function store (Request $request)
    {
        add($request->all());
    }

    public function
    {
        return viev ( view: 'user.login');
    }
}

