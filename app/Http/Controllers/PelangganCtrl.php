<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Hash;

class PelangganCtrl extends Controller
{
	public function index()
	{
		$data = Pelanggan::orderBy('nama')->get();
		return view('pelanggan', compact('data'));
	}

	public function ubah(Request $request, $id)
	{
		$no_hp = $request->no_hp;
		$cek = Pelanggan::where('no_hp', $no_hp)->where('id_pelanggan', '!=', $id)->first();

		if ($cek) {
			return redirect()->back()->with('error', 'Gagal, nomor hp sudah ada.');
		} else {
			$data = Pelanggan::find($id);
			$data->nama = $request->nama;
			$data->alamat = $request->alamat;
			$data->no_hp = $no_hp;
			$request->password ? $data->password = Hash::make($request->password) : null;
			$data->save();

			return redirect()->back()->with('success', 'Data berhasil diubah.');
		}
	}

	public function hapus($id)
	{
		Pelanggan::destroy($id);
		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}