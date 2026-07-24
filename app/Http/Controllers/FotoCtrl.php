<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Kategori;

class FotoCtrl extends Controller
{
	public function index()
	{
		$data = Foto::join('kategori', 'foto.id_kategori', 'kategori.id_kategori')
			->orderBy('id_foto', 'desc')->get();
		$kategori = Kategori::orderBy('nama')->get();

		return view('foto', compact('data', 'kategori'));
	}

	public function tambah(Request $request)
	{
		$file = $request->file('foto');
		$nama_file = time().'-'.$file->getClientOriginalName();
		$file->move('foto', $nama_file);

		$data = new Foto;
		$data->id_kategori = $request->kategori;
		$data->foto = $nama_file;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil disimpan.');
	}

	public function ubah(Request $request, $id)
	{
		$file = $request->file('foto');

		$data = Foto::find($id);
		$data->id_kategori = $request->kategori;
		
		if ($file) {
			$nama_file = time().'-'.$file->getClientOriginalName();
			$file->move('foto', $nama_file);
			$data->foto = $nama_file;
		}

		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}

	public function hapus($id)
	{
		Foto::destroy($id);
		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}