<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Paket;

class PaketCtrl extends Controller
{
	public function index($ktg)
	{
		$data = Paket::where('id_kategori', $ktg)->orderBy('nama')->get();
		$ket = Kategori::where('id_kategori', $ktg)->first();

		return view('paket', compact('data', 'ket', 'ktg'));
	}

	public function tambah(Request $request, $ktg)
	{
		$data = new Paket;
		$data->id_kategori = $ktg;
		$data->nama = $request->nama;
		$data->ket = $request->ket;
		$data->harga = $request->harga;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil disimpan.');
	}

	public function ubah(Request $request, $id)
	{
		$data = Paket::find($id);
		$data->nama = $request->nama;
		$data->ket = $request->ket;
		$data->harga = $request->harga;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}

	public function hapus($id)
	{
		Paket::destroy($id);
		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}