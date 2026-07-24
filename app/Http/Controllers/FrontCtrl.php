<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Kategori;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Chat;
use Hash;

class FrontCtrl extends Controller
{
	public function index()
	{
		$ktg = Kategori::orderBy('nama')->get();

		$foto = [];
		foreach ($ktg as $x) {
			$query = Foto::where('id_kategori', $x->id_kategori)->orderBy('id_foto', 'desc')->limit(2)->get();

			foreach ($query as $y) {
				array_push($foto, (object) $y);
			}
		}

		return view('front.beranda', compact('ktg', 'foto'));
	}

	public function galeri()
	{
		$ktg = Kategori::orderBy('nama')->get();
		$foto = Foto::orderBy('id_foto', 'desc')->get();

		return view('front.galeri', compact('ktg', 'foto'));
	}

	public function tentang()
	{
		return view('front.tentang');
	}

	public function kontak()
	{
		return view('front.kontak');
	}

	public function order()
	{
		$data = Paket::select('paket.*', 'paket.nama AS nama', 'kategori.nama AS ktg')
			->join('kategori', 'paket.id_kategori', 'kategori.id_kategori')
			->orderBy('kategori.nama')->get();

		return view('front.order', compact('data'));	
	}

	public function order_simpan(Request $request)
	{
		$data = new Pemesanan;
		$data->id_paket = $request->paket;
		$data->id_pelanggan = Auth::guard('pelanggan')->user()->id_pelanggan;
		$data->lokasi = $request->lokasi;
		$data->tanggal = $request->tanggal;
		$data->dari = $request->dari;
		$data->sampai = $request->sampai;
		$data->status = 'Menunggu';
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil dikirim.');
	}

	public function order_bukti(Request $request, $id)
	{
		$file = $request->file('bukti');
		$nama_file = time().'-'.$file->getClientOriginalName();
		$file->move('foto', $nama_file);

		$data = Pemesanan::find($id);
		$data->tgl_bayar = $request->tgl_bayar;
		$data->bukti_bayar = $nama_file;
		$data->save();

		return redirect()->back()->with('success', 'Data berhasil dikirim.');
	}

	public function login()
	{
		return view('front.login');
	}

	public function login_proses(Request $request)
	{
		$credentials = ['no_hp' => $request->no_hp, 'password' => $request->password];

		if (Auth::guard('pelanggan')->attempt($credentials)) {
			return redirect(route('profil'))->with('success', 'Login berhasil.');
		} else {
			return redirect(route('login'))->with('error', 'Login gagal, silahkan coba lagi.');
		}
	}

	public function login_buat(Request $request)
	{
		$no_hp = $request->no_hp;
		$cek = Pelanggan::where('no_hp', $no_hp)->first();

		if ($cek) {
			return redirect()->back()->with('error', 'Gagal, nomor hp sudah ada.');
		} else {
			$data = new Pelanggan;
			$data->nama = $request->nama;
			$data->alamat = $request->alamat;
			$data->no_hp = $no_hp;
			$data->password = Hash::make($request->password);
			$data->save();

			return redirect()->back()->with('success', 'Akun berhasil dibuat.');
		}
	}

	public function logout()
	{
		Auth::guard('pelanggan')->logout();
		return redirect(route('login'));
	}

	public function profil()
	{
		$id = Auth::guard('pelanggan')->user()->id_pelanggan;

		$profil = Pelanggan::where('id_pelanggan', $id)->first();

		$pemesanan = Pemesanan::select('id_pemesanan', 'lokasi', 'status', 'paket.nama AS paket', 'paket.ket', 'paket.harga', 'kategori.nama AS kategori', 'bukti_bayar',
			DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') tanggal"),
			DB::raw("DATE_FORMAT(dari, '%H:%i') dari"),
			DB::raw("DATE_FORMAT(sampai, '%H:%i') sampai"),
			DB::raw("DATE_FORMAT(waktu, '%d/%m/%Y %H:%i') waktu"),
			DB::raw("DATE_FORMAT(tgl_bayar, '%d/%m/%Y') tgl_bayar"),)
			->join('paket', 'pemesanan.id_paket', 'paket.id_paket')
			->join('kategori', 'paket.id_kategori', 'kategori.id_kategori')
			->where('id_pelanggan', $id)
			->orderBy('id_pemesanan', 'desc')->get();

		return view('front.profil', compact('profil', 'pemesanan'));
	}

	public function profil_ubah()
	{
		$id = Auth::guard('pelanggan')->user()->id_pelanggan;
		$data = Pelanggan::where('id_pelanggan', $id)->first();

		return view('front.ubah', compact('data'));
	}

	public function profil_ubah_proses(Request $request)
	{
		$id = Auth::guard('pelanggan')->user()->id_pelanggan;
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

			return redirect()->back()->with('success', 'Profil berhasil diubah.');
		}
	}

	public function chat()
	{
		$id = Auth::guard('pelanggan')->user()->id_pelanggan;
		$data = Chat::select('id_chat', 'id_admin', 'pesan', DB::raw("DATE_FORMAT(waktu, '%d/%m/%Y %H:%i') waktu"))
			->where('id_pelanggan', $id)->get();

		return view('front.chat', compact('data'));
	}

	public function chat_kirim(Request $request)
	{
		$id = Auth::guard('pelanggan')->user()->id_pelanggan;

		$data = new Chat;
		$data->id_pelanggan = $id;
		$data->pesan = $request->pesan;
		$data->save();

		return redirect()->back()->with('success', 'Pesan berhasil dikirim.');
	}

	public function chat_hapus($id)
	{
		Chat::destroy($id);
		return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
	}
}