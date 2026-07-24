@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Profil</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Profil</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Breadcrumb Area End -->

	<!-- Contact Area Start -->
	<div class="contact-area section-padding-80-50">
		<div class="container">

			<div class="row">
				<div class="col-md-4">
					<div class="contact-info mb-30">
						<p>Nama</p>
						{{ $profil->nama }}
					</div>
				</div>
				<div class="col-md-4">
					<div class="contact-info mb-30">
						<p>Alamat</p>
						{{ $profil->alamat }}
					</div>
				</div>
				<div class="col-md-4">
					<div class="contact-info mb-30">
						<p>Nomor Hp</p>
						{{ $profil->no_hp }}
					</div>
				</div>
			</div>

			<a class="btn alime-btn btn-2 mt-30 wow fadeInUp" data-wow-delay="500ms" href="{{ route('chat') }}">Chat ke Admin</a>
			<a class="btn alime-btn btn-2 mt-30 wow fadeInUp" data-wow-delay="500ms" href="{{ route('profil.ubah') }}">Ubah Profil</a>
			<a class="btn alime-btn btn-2 mt-30 wow fadeInUp" data-wow-delay="500ms" href="{{ route('logout') }}">Logout</a>

			<br><hr><br>
			<h4 class="mb-30">Riwayat Order</h4>
			<div class="table-responsive">
				<table id="tabel" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No.</th>
							<th>Waktu Order</th>
							<th>Paket</th>
							<th>Tanggal Acara</th>
							<th>Dari Pukul</th>
							<th>Sampai Pukul</th>
							<th>Lokasi Acara</th>
							<th>Status</th>
							<th>Tgl. Bayar</th>
							<th>Bukti Bayar</th>
						</tr>
					</thead>
					<tbody>
						@php $no = 1 @endphp
						@foreach ($pemesanan as $x)
							@php
								if ($x->status == 'Menunggu') {
									$warna = 'primary';
								} else if ($x->status == 'Diterima') {
									$warna = 'success';
								} else {
									$warna = 'danger';
								} 
							@endphp
							<tr>
								<td class="text-center">{{ $no++ }}</td>
								<td>{{ $x->waktu }}</td>
								<td>{{ $x->kategori }} (Paket {{ $x->paket }})</td>
								<td class="text-center">{{ $x->tanggal }}</td>
								<td class="text-center">{{ $x->dari }}</td>
								<td class="text-center">{{ $x->sampai }}</td>
								<td>{{ $x->lokasi }}</td>
								<td class="text-{{ $warna }}">{{ $x->status }}</td>
								<td>{{ $x->tgl_bayar ? $x->tgl_bayar : 'Belum Bayar' }}</td>
								<td class="text-center">
									@if ($x->bukti_bayar)
										<a href="#" class="foto"
											data-toggle="modal"
											data-target="#modalFoto"
											data-nama="Bukti Bayar"
											data-foto="{{ $x->bukti_bayar }}"
										>
											<img src="{{ asset('foto/'.$x->bukti_bayar) }}" style="height: 80px;">
										</a>
									@endif
									<a href="#" class="btn unggah text-info" data-toggle="modal" data-target="#modalUnggah" data-id="{{ $x->id_pemesanan }}">
										Unggah
									</a>
								</td>
							</tr>
						@endforeach
						@if (count($pemesanan) == 0)
							<tr>
								<td colspan="8">Belum Ada Riwayat Order</td>
							</tr>
						@endif
					</tbody>
				</table>
			</div>

		</div>
	</div>
	<!-- Contact Area End -->

	<div class="modal fade" id="modalUnggah">
		<div class="modal-dialog">
			<form class="modal-content" method="POST" enctype="multipart/form-data">
				<div class="modal-header">
					<h4 class="modal-title">Unggah Bukti Bayar</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Tanggal Bayar</label>
						<input type="date" name="tgl_bayar" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Bukti Bayar</label><br>
						<input type="file" name="bukti" required>
					</div>
					<div class="modal-footer text-right">
						<button type="reset" class="btn btn-default">Reset</button>
						<button type="submit" class="btn btn-primary">Simpan</button>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('js')
	<script>
		$(document).on('click', '.unggah', function () {
			let id = $(this).data('id')
			let url = "{{ route('order.bukti', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
		})
	</script>
@endsection