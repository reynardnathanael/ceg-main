<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\History;
use App\Pos;
use App\Tim;

class MonopolyController extends Controller
{
    public function index()
    {
        $poses = Pos::get();
        return view('monopoly', compact('poses'));
    }

}
