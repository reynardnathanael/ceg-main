<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Soal;
use App\Jawaban;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function index(){
        $soals = Soal::get();
        $jawabans = Jawaban::get();
        $load_soal = 'no';
        return view('quiz', compact('soals', 'jawabans', 'load_soal'));
    }

    public function getSoal(Request $request){

        $soals = Soal::get();
        $jawabans = Jawaban::get();
        $soal_sekarang = Soal::find($request->get('nomorSoal'));
        $jawaban_sekarang = Jawaban::where('soals_id', $request->get('nomorSoal'))->get();
        $jawaban_benar = DB::table('jawabans')->where('soals_id', '=', $request->get('nomorSoal'))->where('kebenaran', '=', 'benar')->first();
        $load_soal = 'yes';
        // return view('quiz', compact('soals', 'jawabans', 'soal_sekarang','jawaban_sekarang','jawaban_benar','load_soal'));
        return response()->json(array(
            'soals' => $soals,
            'jawabans' => $jawabans,
            'soal_sekarang' => $soal_sekarang,
            'jawaban_sekarang' => $jawaban_sekarang,
            'jawaban_benar' => $jawaban_benar,
            'load_soal' => $load_soal
        ), 200);
    }
}
