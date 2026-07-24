<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Hash;

class AdminCtrl extends Controller
{
	public function index()
	{
		$data = Admin::orderBy('nama')->get();
		return view('admin', compact('data'));
	}

	public function tambah(Request $request)
	{
		$username = $request->username;
		$cek = Admin::where('username', $username)->first();

		if ($cek) {
			return redirect()->back()->with('error', 'Gagal, username sudah ada.');
		} else {
			$data = new Admin;
			$data->nama = $request->nama;
			$data->username = $username;
			$data->password = Hash::make($request->password);
			$data->save();

			return redirect()->back()->with('success', 'Data berhasil disimpan.');
		}
	}

	public function ubah(Request $request, $id)
	{
		$username = $request->username;
		$cek = Admin::where('username', $username)->where('id_admin', '!=', $id)->first();

		if ($cek) {
			return redirect()->back()->with('error', 'Gagal, username sudah ada.');
		} else {
			$data = Admin::find($id);
			$data->nama = $request->nama;
			$data->username = $username;
			$request->password ? $data->password = Hash::make($request->password) : null;
			$data->save();

			return redirect()->back()->with('success', 'Data berhasil diubah.');
		}
	}

	public function hapus($id)
	{
		Admin::destroy($id);
		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}
}