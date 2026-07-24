@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Pemesanan</h1>
				</div>
			</div>
		</div>
	</div>

	<div class="content">
		<div class="container-fluid">
			<div class="card card-outline card-info">
				<div class="card-body">
					<div class="table-responsive">
						<table id="tabel" class="table table-bordered table-striped">
							<thead>
								<tr>
									<th>No.</th>
									<th>Waktu Order</th>
									<th>Nama</th>
									<th>No. Hp</th>
									<th>Paket</th>
									<th>Tanggal Acara</th>
									<th>Dari Pukul</th>
									<th>Sampai Pukul</th>
									<th>Lokasi Acara</th>
									<th>Status</th>
									<th>Tgl. Bayar</th>
									<th>Bukti Bayar</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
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
										<td>{{ $x->nama }}</td>
										<td>{{ $x->no_hp }}</td>
										<td>{{ $x->ktg }} (Paket {{ $x->paket }})</td>
										<td class="text-center">{{ $x->tanggal }}</td>
										<td class="text-center">{{ $x->dari }}</td>
										<td class="text-center">{{ $x->sampai }}</td>
										<td>{{ $x->lokasi }}</td>
										<td class="text-{{ $warna }}" style="font-weight: 600;">{{ $x->status }}</td>
										<td>{{ $x->tgl_bayar }}</td>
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
										</td>
										<td class="text-center">
											<button type="button" class="btn btn-info btn-circle btn-sm ubah" title="Ubah"
												data-toggle="modal"
												data-target="#modalUbah"
												data-id="{{ $x->id_pemesanan }}"
												data-status="{{ $x->status }}"
											>
												<i class="fas fa-pencil-alt"></i>
											</button>
											<button type="button" class="btn btn-danger btn-circle btn-sm hapus" title="Hapus"
												data-toggle="modal"
												data-target="#modalHapus"
												data-id="{{ $x->id_pemesanan }}"
											>
												<i class="fas fa-trash"></i>
											</button>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('modal')
	<div class="modal fade" id="modalUbah">
		<div class="modal-dialog modal-sm">
			<form class="modal-content" method="POST">
				<div class="modal-header">
					<h4 class="modal-title">Ubah Status</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<select name="status" class="form-control" id="status" required>
							<option>Menunggu</option>
							<option>Diterima</option>
							<option>Ditolak</option>
						</select>
					</div>
				</div>
				<div class="modal-footer text-right">
					<button type="reset" class="btn btn-default">Reset</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
@endsection

@section('js')
	<script>
		$(document).on('click', '.ubah', function () {
			let id = $(this).data('id')
			let status = $(this).data('status')
			let url = "{{ route('admin.pemesanan.ubah', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
			$('#status').val(status)
		})

		$(document).on('click', '.hapus', function () {
			let id = $(this).data('id')
			let url = "{{ route('admin.pemesanan.hapus', ':id') }}"
			url = url.replace(':id', id)
			$('#hapus').attr('href', url)
		})
	</script>
@endsection