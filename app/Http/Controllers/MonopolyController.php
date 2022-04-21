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

    public function get_pos_status_ajax(){
		$poses = Pos::get();

        return response()->json(array(
			'msg' => $poses,
		), 200);
	}
}
