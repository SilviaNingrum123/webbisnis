<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Paket;

class Paket2Ctrl extends Controller
{
	public function index()
	{
		$data = Paket::select('paket.*', 'paket.nama AS nama', 'kategori.nama AS ktg')
			->join('kategori', 'paket.id_kategori', 'kategori.id_kategori')
			->orderBy('kategori.nama')->get();
		$ktg = Kategori::orderBy('nama')->get();

		return view('paket2', compact('data', 'ktg'));
	}

	public function tambah(Request $request)
	{
		$data = new Paket;
		$data->id_kategori = $request->ktg;
		$data->nama = $request->nama;
		$data->ket = $request->ket;
		$data->harga = $request->harga;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil disimpan.');
	}

	public function ubah(Request $request, $id)
	{
		$data = Paket::find($id);
		$data->id_kategori = $request->ktg;
		$data->nama = $request->nama;
		$data->ket = $request->ket;
		$data->harga = $request->harga;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}
}