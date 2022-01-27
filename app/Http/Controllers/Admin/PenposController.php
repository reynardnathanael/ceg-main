<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\History;
use App\Pos;
use Illuminate\Http\Request;
use App\Tim;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PenposController extends Controller
{
    public function index()
    {
        $this->authorize('PintuPenpos');

        return redirect()->route('penpos.monopoly');
    }

    public function monopoly()
    {
        $this->authorize('PintuPenpos');

        $data = Tim::all();
        $array['data'] = $data;
        $array['detail'] = null;
        $array['history'] = null;
        $array['pos'] = null;
        if (Auth::user()->role == 'acara') {
            $pos = Pos::all();
            $history = History::all();
            $array['history'] = $history;
            $array['pos'] = $pos;
        } else {
            $detail = Pos::where('id', Auth::user()->idposes)->first();
            $array['detail'] = $detail;
        }

        return view('admin.monopoly', compact('array'));
    }

    public function addpoint(Request $request)
    {
        $this->authorize('PintuPenpos');
        $history = new History();
        $history->tim_id = $request->get('idtim');
        $history->poses_id = $request->get('idpos');
        $history->points = $request->get('point');
        $history->save();

        return redirect()->route('penpos.monopoly');
    }

    public function changepoint(Request $request)
    {
        $this->authorize('PintuPenposSuper');
        $history = History::where('id', $request->get('id'))->first();
        $history->points = $request->get('point');
        $history->save();

        return redirect()->route('penpos.monopoly');
    }

    public function addlandmark(Request $request)
    {
        $this->authorize('PintuPenpos');
        $idpos = $request->get('idpos');
        $pos = Pos::where('id', $idpos)->first();
        $pos->landmark = $request->get('idtim');
        $pos->save();

        return redirect()->route('penpos.monopoly');
    }

    public function updatestatus(Request $request)
    {
        $this->authorize('PintuPenpos');
        $pos = Pos::where('id', $request->get('idpos'))->first();
        $status = $pos->status;
        if ($status == 'Available')
            $pos->status = "Unavailable";
        else
            $pos->status = "Available";

        $pos->save();

        return redirect()->route('penpos.monopoly');
    }



    public function quiz()
    {
        $this->authorize('PintuPenpos');
    }
}
