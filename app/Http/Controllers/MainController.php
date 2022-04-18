<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Tim;
use App\Peserta;
use App\Artikel;
use Mail;
use App\Mail\SendAccountInfoPeserta;
use App\ActiveSession;
use App\Link;
use Carbon\Carbon;
use App\Pelanggaran;
use App\ListPelanggaran;
use DB;
use App\GantiAnggota;
use App\KodeVideo;
use App\Barang;
use App\Inventoris;
use App\User;
use App\ShopHistory;

class MainController extends Controller
{
	// public function test() {
	//      Mail::to('anasthasyaaverina@gmail.com')->send(new SendAccountInfoPeserta('email', 'password', 'namatim'));
	// }

	public function coming_soon_page()
	{
		return view('comingsoon');
	}

	public function home_page()
	{
		return view('welcome');
	}

	public function about_us_page()
	{
		return view('aboutus');
	}

	public function faq_page()
	{
		return view('faq');
	}

	public function regis_page()
	{
		return view('registration');
	}

	public function announcement_page()
	{
		if (Auth::user()->tim->status_lomba == 'peserta') {
			$article = Artikel::where('status', 'active')->where('view_role', 'all')->orderBy('created_at', 'desc')->paginate(5);
		} elseif (Auth::user()->tim->status_lomba == 'semifinal') {
			$article = Artikel::where('status', 'active')->whereIn('view_role', ['all', 'semifinal'])->orderBy('created_at', 'desc')->paginate(5);
		} elseif (Auth::user()->tim->status_lomba == 'final') {
			$article = Artikel::where('status', 'active')->orderBy('created_at', 'desc')->paginate(5);
		}

		return view('announcement', compact('article'));
	}

	public function article_page($id)
	{
		$article = Artikel::findOrFail($id);
		if ($article->status != "active") {
			return redirect(route('announcement'));
		}
		if (Auth::user()->tim->status_lomba == 'peserta') {
			if ($article->view_role != "all") {
				return redirect(route('announcement'));
			}
		} elseif (Auth::user()->tim->status_lomba == 'semifinal') {
			if ($article->view_role == "final") {
				return redirect(route('announcement'));
			}
		}
		return view('article', compact('article'));
	}



	public function profile_page()
	{
		$user = Auth::user();
		if ($user->role == 'peserta') {
			$tim = Tim::where('nama', $user->name)->where('users_id', $user->id)->first();
			$pesertas = Peserta::where('tim_id', $tim->id)->get();

			$status = 'belum';
			if ($tim->status == 'confirmed') {
				$status = 'lunas';
			}

			if ($tim->tiga_tim != null) {
				$tims = Tim::where('tiga_tim', $tim->tiga_tim)->get();

				foreach ($tims as $t) {
					if ($tim->status == 'confirmed') {
						$status = 'lunas';
					}
				}
			}

			$listPelanggaran = ListPelanggaran::where('tim_id', $tim->id)->get();
			$daftarPelanggaran = Pelanggaran::all();

			$pelanggarans = array();

			foreach ($listPelanggaran as $key) {
				foreach ($daftarPelanggaran as $plg) {
					if ($key->pelanggaran_id == $plg->id) {
						$pelanggarannya = array(
							'id' => $plg->id,
							'pelanggaran' => $plg->pelanggaran,
							'jenis' => $plg->jenis,
							'created_at' => $key->created_at,
							'screenshot' => $key->screenshot
						);
						array_push($pelanggarans, $pelanggarannya);
					}
				}
			}

			return view('profile', compact('tim', 'pesertas', 'status', 'pelanggarans'));
		} else {
			return view('profile');
		}
	}

	public function changemember_page()
	{
		$user = Auth::user();
		if ($user->role == 'peserta') {
			$tim = Tim::where('nama', $user->name)->where('users_id', $user->id)->first();
			$pesertas = Peserta::where('tim_id', $tim->id)->get();

			return view('changemember', compact('tim', 'pesertas'));
		}
	}

	public function changedata_page()
	{
		$user = Auth::user();
		if ($user->role == 'peserta') {
			$tim = Tim::where('nama', $user->name)->where('users_id', $user->id)->first();
			$pesertas = Peserta::where('tim_id', $tim->id)->get();

			return view('changedata', compact('tim', 'pesertas'));
		}
	}

	public function active_session()
	{
		if (Auth::user()->tim->status_peserta == 'inactive') {
			return redirect('/');
		}
		$user = Auth::user();
		$tim = Tim::where('nama', $user->name)->where('users_id', $user->id)->first();

		$sekarang = Carbon::now();
		//aktif
		$sessions = ActiveSession::where('mulai', '<=', $sekarang)->where('selesai', '>=', $sekarang)->first();
		//dd($sekarang);
		//sudah absen?
		$kepastian = false;

		if ($sessions == null) {
			$sessions = ActiveSession::where('tipe', "kosong")->first();
			$link = "";
		} else {
			$link = Link::where('session_id', $sessions->id)->get();

			if ($sessions->tipe == 'absen') {

				if (strpos($sessions->kegiatan, 'tm') !== false) {
					if ($tim->absen_tm != null) {
						$kepastian = true;
					}
				} else if (strpos($sessions->kegiatan, '1') !== false) {
					if ($tim->absen_day1 != null) {
						$kepastian = true;
					}
				} else if (strpos($sessions->kegiatan, '2') !== false) {
					if ($tim->absen_day2  != null) {
						$kepastian = true;
					}
				} else if (strpos($sessions->kegiatan, '3') !== false) {
					if ($tim->absen_day3  != null) {
						$kepastian = true;
					}
				}
			} elseif ($sessions->tipe == 'semifinal') {
				$link = Link::where('tipe', 'semifinal')->get();
			} elseif ($sessions->tipe == 'rally') {
				$status_rally = ActiveSession::where('kegiatan', 'status rally')->first();
				$status_gambes = ActiveSession::where('kegiatan', 'status gambes')->first();
				return view('activesession', compact('user', 'link', 'kepastian', 'sessions', 'sekarang', 'status_rally', 'status_gambes'));
			}
		}

		return view('activesession', compact('user', 'link', 'kepastian', 'sessions', 'sekarang'));
		// $sessions = ActiveSession::all();

		// return view('activesession', compact('sessions'));
	}
	public function absen(Request $request)
	{
		try {
			DB::beginTransaction();
			$idUser = $request->get('idUser');
			$idSesi = $request->get('idSesi');
			$sessions = ActiveSession::where('id', $idSesi)->first();
			$sekarang = Carbon::now();
			$tim = Tim::where('users_id', $idUser)->first();

			if (strpos($sessions->kegiatan, 'tm') !== false) {
				$tim->absen_tm = $sekarang;
			} else if (strpos($sessions->kegiatan, '1') !== false) {
				$tim->absen_day1 = $sekarang;
			} else if (strpos($sessions->kegiatan, '2') !== false) {
				$tim->absen_day2 = $sekarang;
			} else if (strpos($sessions->kegiatan, '3') !== false) {
				$tim->absen_day3 = $sekarang;
			}
			if ($tim->save()) {
				DB::commit();
				return response()->json(array(
					'status' => 'sudah',
					'msg' => 'Absensi Berhasil!'
				), 200);
			} else {
				DB::rollback();
				return redirect()->back()->with('error', 'Terdapat error saat melakukan absensi!');
			}
		} catch (\Throwable $th) {
			return response()->json(array(
				'status' => 'error',
				'msg' => 'Absensi Gagal!'
			), 200);
		}
	}
	public function redeemCode(Request $request)
	{
		$kode = $request->kode_video;
		$sekarang = Carbon::now();
		$sessions = ActiveSession::where('mulai', '<=', $sekarang)->where('selesai', '>=', $sekarang)->first();
		if ($sessions == null) {
			$sessions = ActiveSession::where('tipe', "kosong")->first();
			$link = "";
		}
		$kepastian = false;
		$user = Auth::user();

		$validatorKode = KodeVideo::where('kode', $kode)->where('status', 'valid')->first();
		if ($validatorKode == null) {
			return redirect()->back()->with('error', 'Redeem kode video gagal!');
		} else {
			return view('link_kode', compact('validatorKode', 'sessions', 'sekarang', 'kepastian', 'user'));
			//dd($validatorKode);
			//return redirect()->back()->with('success', 'Redeem kode video berhasil!', compact('validatorKode'));
		}
	}

	public function bazaar($status = 'beli')
	{
		$sekarang = Carbon::now();
		//aktif
		$sessions = ActiveSession::where('mulai', '<=', $sekarang)->where('selesai', '>=', $sekarang)->first();

		if ($sessions != null && $sessions->kegiatan == "Jungle Trading Post") {
			if ($status != null && ($status != 'beli' && $status != 'jual')) {
				return redirect()->back();
			}
			$location = 'bazaar';
			if ($status == 'beli') {
				$barang = Barang::where('jenis', '<>', 'produk')->get();
				$history = ShopHistory::where('tim_id', Tim::where('users_id', Auth::user()->id)->first()->id)->where('sesi_id', $sessions->id)->pluck('barang_id');
				return view('bazaar', compact('location', 'barang', 'status', 'history'));
			} elseif ($status == null) {
				$history = HistoryBazaar::where('users_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
				return view('bazaar', compact('location', 'status', 'history'));
			}
		} else {
			return redirect()->back()->with('error', 'sesi Jungle Trading Post belum dibuka');
		}
	}

	public function bazaar_post(Request $request)
	{
		$sekarang = Carbon::now();
		//aktif
		$sessions = ActiveSession::where('mulai', '<=', $sekarang)->where('selesai', '>=', $sekarang)->first();
		if ($request->arr_id != null) {

			if ($request->status == 'beli') {
				$total = 0;
				foreach ($request->arr_id as $key => $value) {
					$barang = Barang::find($value);
					$total += $barang->harga_beli;
				}
				if ($total <= Auth::user()->point) {
					$now = date('H:i:s');

					foreach ($request->arr_id as $key => $value) {
						$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
						if ($old != null) {
							$old->tdk_terpakai += 1;
							$old->save();
						} else {
							$new = new Inventoris;
							$new->users_id = Auth::user()->id;
							$new->barang_id = $value;
							$new->tdk_terpakai = 1;
							$new->save();
						}

						$barang = Barang::find($value);

						$history = new ShopHistory;
						$history->tim_id = Tim::where('users_id', Auth::user()->id)->first()->id;
						$history->barang_id = $barang->id;
						$history->sesi_id = $sessions->id;
						$history->save();
					}
					$user = User::find(Auth::user()->id);
					$user->point -= $total;
					$user->save();
				} else {
					return redirect()->back()->with('error', 'Point sekarang tidak mencukupi ! Total pembelian : ' . number_format($total));
				}
				return redirect()->back()->with('success', 'Barang berhasil dibeli ! Cek Inventori sekarang');
			} else {
				$total = 0;
				$now = date('H:i:s');

				foreach ($request->arr_id as $key => $value) {
					$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
					if ($request->arr_qty[$key] != null && $request->arr_qty[$key] > 0 && $request->arr_qty[$key] <= $old->tdk_terpakai) {
						if ($old != null) {
							$old->tdk_terpakai -= $request->arr_qty[$key];
							$old->terpakai += $request->arr_qty[$key];
							$old->save();
						}
						$barang = Barang::find($value);
						$total += $barang->harga_jual * $request->arr_qty[$key];
					} else {
						return redirect()->back()->with('error', 'Gagal jual produk');
					}
				}
				$user = User::find(Auth::user()->id);
				$user->saldo += $total;
				$user->save();

				return redirect()->back()->with('success', 'Barang berhasil dijual ! Cek Inventori sekarang');
			}
		} else {
			return redirect()->back()->with('error', 'Kamu tidak membeli apa-apa');
		}
	}

	public function bazaar_getPrice(Request $request)
	{
		$barang = Barang::find($request->id);
		$temp_price = $barang->harga_beli * (int)$request->qty;
		$price = number_format($temp_price);
		return response()->json(array(
			'msg' => $price,
		), 200);
	}

	public function inventory(Request $request)
	{
		$inventory = Inventoris::where('users_id', Auth::user()->id)->get();
		return view('inventory', compact('inventory'));
	}
}
