<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\History;
use App\Pos;
use Illuminate\Http\Request;
use App\Tim;
use App\Inventoris;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Events\PenposSubmit;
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
        try {
            $this->authorize('PintuPenpos');
            $history = new History();
            $history->tim_id = $request->get('idtim');
            $history->poses_id = $request->get('idpos');

            $tim = Tim::find($request->get('idtim'));
            $user = User::find($tim->users_id);
            
            if ($request->get('tipe') == "point") {
                
                $user->point += $request->get('point');
                $history->points = $request->get('point');
                $history->keterangan = $request->get('keterangan');
            } elseif ($request->get('tipe') == "saldo") {

                $user->saldo += $request->get('saldo');
                $history->points = $request->get('saldo');
            }
            
            
            $history->save();
            
            $user->update();

            return redirect()->route('penpos.monopoly')->with('success', $request->get('tipe') . ' sebesar ' . (($request->get('point')) ? $request->get('point') : $request->get('saldo')) . ' berhasil ditambahkan ke tim ' . $tim->nama);
        } catch (\Throwable $th) {
            //error
            return redirect()->route('penpos.monopoly')->with('error', 'Oops, ada error nih! Data point sudah ada! Silahkan update data point daripada menambah data point baru!');
        }
    }

    public function changepoint(Request $request)
    {
        $this->authorize('PintuPenposSuper');
        $history = History::where('id', $request->get('id'))->first();
        $history->points = $request->get('point');
        $history->save();
        //DB::table('histories')->where('tim_id', $request->get('tim_id'))->where('poses_id', $request->get('poses_id'))->update(['points' => $request->get('point')]);
        return redirect()->route('penpos.monopoly');
    }

    public function addlandmark(Request $request)
    {
        $this->authorize('PintuPenpos');
        $idpos = $request->get('idpos');
        $pos = Pos::where('id', $idpos)->first();
        $pos->landmark = $request->get('idtim');
        $pos->save();

        $history = new History();
        $history->tim_id = $request->get('idtim');
        $history->poses_id = $request->get('idpos');
        $history->points = 50000;
        $history->save();
        
        return redirect()->route('penpos.monopoly')->with('success', 'Landmark berhasil ditambahkan !');
    }

    public function updatestatus(Request $request)
    {
        $this->authorize('PintuPenpos');
        $pos = Pos::where('id', $request->get('idpos'))->first();
        $poses = Pos::get();
       
        $status = $pos->status;
        if ($status == 'Available') {
            $pos->status = "Unavailable";
        } else if ($status == 'Unavailable') {
            $pos->status = "Waiting";
        } else {
            $pos->status = "Available";
        }

        $pos->save();
        event(new PenposSubmit($poses));
        return redirect()->route('penpos.monopoly');
    }



    public function quiz()
    {
        $this->authorize('PintuPenpos');
    }

    public function bazaar($status = null)
    {
        $this->authorize('PintuPenpos');
        if ($status == null) {
            $invent = Inventoris::all();
            return view('admin.bazaar', compact('invent'));
        }
    }

    public function detailTim()
    {
        $this->authorize('PintuPenpos');
        $users = User::where('role', 'peserta')->get();
        $user = User::where('role', 'peserta')->first();
        $firstTim = Tim::where('users_id', $user->id)->first();
        $inventory = Inventoris::where('users_id', $firstTim->user->id)->get();
        return view('admin.detailTim', compact('users', 'inventory', 'user'));
    }

    public function detailTimMinus(Request $request)
    {
        $this->authorize('PintuPenpos');
        $item = Inventoris::where('id', $request->inpIdBarang)->first();
        
        if($item->tdk_terpakai > 0){
            $item->tdk_terpakai -= 1;
            $item->save();
            return redirect()->back();
        }
        else{
            return redirect()->back();
        }
    }
    public function selectTim(Request $request)
    {
        $this->authorize('PintuPenpos');
        $tim = Tim::where('id', $request->id)->first();
        $inventory = Inventoris::where('users_id', $tim->user->id)->get();
        $user = $tim->user;
        return response()->json(
            view('admin.detailTableTim', compact('inventory', 'user'))->render(),
            200
        );
    }
}
