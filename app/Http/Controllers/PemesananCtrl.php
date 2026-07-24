<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Pemesanan;

class PemesananCtrl extends Controller
{
	public function index()
	{
		$data = Pemesanan::select('pemesanan.*', 'paket.nama AS paket', 'kategori.nama AS ktg', 'pelanggan.nama AS nama', 'pelanggan.no_hp',
			DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') tanggal"),
			DB::raw("DATE_FORMAT(dari, '%H:%i') dari"),
			DB::raw("DATE_FORMAT(sampai, '%H:%i') sampai"),
			DB::raw("DATE_FORMAT(waktu, '%d/%m/%Y %H:%i') waktu"),
			DB::raw("DATE_FORMAT(tgl_bayar, '%d/%m/%Y') tgl_bayar"))
			->join('paket', 'pemesanan.id_paket', 'paket.id_paket')
			->join('kategori', 'paket.id_kategori', 'kategori.id_kategori')
			->join('pelanggan', 'pemesanan.id_pelanggan', 'pelanggan.id_pelanggan')
			->orderBy('id_pemesanan', 'desc')->get();

		return view('pemesanan', compact('data'));
	}

	public function ubah(Request $request, $id)
	{
		$data = Pemesanan::find($id);
		$data->status = $request->status;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}

	public function hapus($id)
	{
		Pemesanan::destroy($id);
		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}