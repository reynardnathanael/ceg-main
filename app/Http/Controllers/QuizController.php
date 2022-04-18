<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Soal;
use App\Jawaban;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function index()
    {
        $this->authorize('PintuPenpos');
        $soals = Soal::get();
        $jawabans = Jawaban::get();
        $load_soal = 'no';
        return view('quiz', compact('soals', 'jawabans', 'load_soal'));
    }

    public function getSoal(Request $request)
    {
        $this->authorize('PintuPenpos');
        $soals = Soal::get();
        $jawabans = Jawaban::get();
        $soal_sekarang = Soal::find($request->get('nomorSoal'));
        $jawaban_sekarang = Jawaban::where('soals_id', $request->get('nomorSoal'))->get();
        $jawaban_benar = DB::table('jawabans')->where('soals_id', '=', $request->get('nomorSoal'))->where('kebenaran', '=', 'benar')->first();
        $load_soal = 'yes';
        return view('quiz', compact('soals', 'jawabans', 'soal_sekarang', 'jawaban_sekarang', 'jawaban_benar', 'load_soal'));
        // return response()->json(array(
        //     'soals' => $soals,
        //     'jawabans' => $jawabans,
        //     'soal_sekarang' => $soal_sekarang,
        //     'jawaban_sekarang' => $jawaban_sekarang,
        //     'jawaban_benar' => $jawaban_benar,
        //     'load_soal' => $load_soal
        // ), 200);
    }

    public function postSoal(Request $request)
    {
        $this->authorize('PintuPenpos');
        $soal_sekarang = Soal::find($request['id']);
        $jawabans = Jawaban::where('soals_id', $request['id'])->get();
        $jawaban_benar = Jawaban::where('soals_id', $request['id'])->where('kebenaran', 'benar')->first();
        return response()->json(array(
            'soal_sekarang' => $soal_sekarang,
            'jawabans' => $jawabans,
            'jawaban_benar' => $jawaban_benar
        ), 200);
        // $jawaban_sekarang = Jawaban::where('soals_id', $request->get('nomorSoal'))->get();
        // $jawaban_benar = DB::table('jawabans')->where('soals_id', '=', $request->get('nomorSoal'))->where('kebenaran', '=', 'benar')->first();
        // $load_soal = 'yes';
        // // return view('quiz', compact('soals', 'jawabans', 'soal_sekarang','jawaban_sekarang','jawaban_benar','load_soal'));
        // return response()->json(array(
        //     'soals' => $soals,
        //     'jawabans' => $jawabans,
        //     'soal_sekarang' => $soal_sekarang,
        //     'jawaban_sekarang' => $jawaban_sekarang,
        //     'jawaban_benar' => $jawaban_benar,
        //     'load_soal' => $load_soal
        // ), 200);
    }
}
