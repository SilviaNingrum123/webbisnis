<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Paket;
use App\Models\Kategori;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Admin;
use Hash;

class DashboardCtrl extends Controller
{
	public function index()
	{
		$pemesanan = [];
		$pemesanan[0] = Pemesanan::where('status', 'Menunggu')->get()->count();
		$pemesanan[1] = Pemesanan::where('status', 'Diterima')->get()->count();
		$pemesanan[2] = Pemesanan::where('status', 'Ditolak')->get()->count();
		$pemesanan[3] = Pemesanan::get()->count();

		$foto = Foto::get()->count();
		$paket = Paket::get()->count();
		$kategori = Kategori::get()->count();
		$pelanggan = Pelanggan::get()->count();
		$admin = Admin::get()->count();

		$query = Pemesanan::whereMonth('waktu', '01')->get()->count();
		$query2 = Pemesanan::whereMonth('waktu', '02')->get()->count();
		$query3 = Pemesanan::whereMonth('waktu', '03')->get()->count();
		$query4 = Pemesanan::whereMonth('waktu', '04')->get()->count();
		$query5 = Pemesanan::whereMonth('waktu', '05')->get()->count();
		$query6 = Pemesanan::whereMonth('waktu', '06')->get()->count();
		$query7 = Pemesanan::whereMonth('waktu', '07')->get()->count();
		$query8 = Pemesanan::whereMonth('waktu', '08')->get()->count();
		$query9 = Pemesanan::whereMonth('waktu', '09')->get()->count();
		$query10 = Pemesanan::whereMonth('waktu', '10')->get()->count();
		$query11 = Pemesanan::whereMonth('waktu', '11')->get()->count();
		$query12 = Pemesanan::whereMonth('waktu', '12')->get()->count();

		$grafik = [$query, $query2, $query3, $query4, $query5, $query6, $query7, $query8, $query9, $query10, $query11, $query12];

		// return $pemesanan;
		return view('dashboard', compact('pemesanan', 'foto', 'paket', 'kategori', 'pelanggan', 'admin', 'grafik'));
	}

	public function ubah()
	{
		$id = Auth::user()->id_admin;
		$data = Admin::where('id_admin', $id)->first();

		return view('ubah', compact('data'));
	}

	public function proses(Request $request)
	{
		$id = Auth::user()->id_admin;

		$data = Admin::find($id);
		$data->nama = $request->nama;
		$data->username = $request->username;
		$request->password ? $data->password = Hash::make($request->password) : null;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}
}