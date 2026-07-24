<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Pelanggan;
use App\Models\Paket;

class ChatCtrl extends Controller
{
	public function index()
	{
		$data = Pelanggan::select('id_pelanggan', 'nama',
			DB::raw("(SELECT waktu FROM chat WHERE id_pelanggan = pelanggan.id_pelanggan ORDER BY id_chat DESC LIMIT 1) waktu"),
			DB::raw("(SELECT DATE_FORMAT(waktu, '%d/%m/%Y %H:%i') waktu FROM chat WHERE id_pelanggan = pelanggan.id_pelanggan ORDER BY id_chat DESC LIMIT 1) waktu"),
			DB::raw("(SELECT pesan FROM chat WHERE id_pelanggan = pelanggan.id_pelanggan ORDER BY id_chat DESC LIMIT 1) pesan"))
			->orderBy('waktu', 'desc')->get();

		return view('chat', compact('data'));
	}

	public function isi($id)
	{
		$data = Chat::select('id_chat', 'id_admin', 'pesan', DB::raw("DATE_FORMAT(waktu, '%d/%m/%Y %H:%i') waktu"), 'nama')
			->join('pelanggan', 'chat.id_pelanggan', 'pelanggan.id_pelanggan')
			->where('chat.id_pelanggan', $id)->get();

		return view('chat-isi', compact('data', 'id'));
	}

	public function hapus($id)
	{
		Chat::destroy($id);

		return redirect()->back()->with('success', 'Data berhasil dihapus.');
	}

	public function kirim(Request $request, $id)
	{
		$data = new Chat;
		$data->id_admin = Auth::guard('admin')->user()->id_admin;
		$data->id_pelanggan = $id;
		$data->pesan = $request->pesan;
		$data->save();

		return redirect()->back()->with('success', 'Pesan berhasil dikirim.');
	}
}