<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Slide;

class SlideCtrl extends Controller
{
	public function index()
	{
		$data = Slide::orderBy('nomor')->get();
		return view('slide', compact('data'));
	}

	public function tambah(Request $request)
	{
		$file = $request->file('foto');
		$nama_file = time().'-'.$file->getClientOriginalName();
		$file->move('slide', $nama_file);

		$data = new Slide;
		$data->nomor = $request->nomor;
		$data->foto = $nama_file;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil disimpan.');
	}

	public function ubah(Request $request, $id)
	{
		$file = $request->file('foto');

		$data = Slide::find($id);
		$data->nomor = $request->nomor;
		
		if ($file) {
			$nama_file = time().'-'.$file->getClientOriginalName();
			$file->move('slide', $nama_file);
			$data->foto = $nama_file;
		}

		$data->save();

		return redirect()->back()->with('success', 'Data berhasil diubah.');
	}

	public function hapus($id)
	{
		Slide::destroy($id);
		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}