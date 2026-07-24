<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Foto;
use App\Models\Paket;

class KategoriCtrl extends Controller
{
	public function index()
	{
		$data = Kategori::select('*',
			DB::raw("(SELECT COUNT(id_paket) FROM paket WHERE id_kategori = kategori.id_kategori) paket"),
			DB::raw("(SELECT COUNT(id_foto) FROM foto WHERE id_kategori = kategori.id_kategori) foto"))
			->orderBy('nama')->get();

		return view('kategori', compact('data'));
	}

	public function tambah(Request $request)
	{
		$data = new Kategori;
		$data->nama = $request->nama;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil disimpan.');
	}

	public function ubah(Request $request, $id)
	{
		$data = Kategori::find($id);
		$data->nama = $request->nama;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}

	public function hapus($id)
	{
		Kategori::destroy($id);
		Foto::where('id_kategori', $id)->delete();
		Paket::where('id_kategori', $id)->delete();

		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}