@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Paket</h1>
				</div>
				<div class="col-md-2 text-right">
					<button type="button" class="btn btn-success tambah" data-toggle="modal" data-target="#modalTambah">
						<i class="fas fa-plus-circle"></i> &nbsp;Tambah
					</button>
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
									<th>Kategori</th>
									<th>Nama Paket</th>
									<th>Keterangan</th>
									<th>Harga (Rp)</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
									<tr>
										<td class="text-center">{{ $no++ }}</td>
										<td>{{ $x->ktg }}</td>
										<td>{{ $x->nama }}</td>
										<td>{{ $x->ket }}</td>
										<td class="text-right">{{ number_format($x->harga, 0, ",", ".") }}</td>
										<td class="text-center"">
											<button type="button" class="btn btn-info btn-circle btn-sm ubah" title="Ubah"
												data-toggle="modal"
												data-target="#modalUbah"
												data-id="{{ $x->id_paket }}"
												data-ktg="{{ $x->id_kategori }}"
												data-nama="{{ $x->nama }}"
												data-ket="{{ $x->ket }}"
												data-harga="{{ $x->harga }}"
											>
												<i class="fas fa-pencil-alt"></i>
											</button>
											<button type="button" class="btn btn-danger btn-circle btn-sm hapus" title="Hapus"
												data-toggle="modal"
												data-target="#modalHapus"
												data-id="{{ $x->id_paket }}"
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
	<div class="modal fade" id="modalTambah">
		<div class="modal-dialog">
			<form class="modal-content" method="POST">
				<div class="modal-header">
					<h4 class="modal-title">Tambah Paket</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Kategori</label>
						<select name="ktg" class="form-control" required>
							@foreach ($ktg as $x)
								<option value="{{ $x->id_kategori }}">{{ $x->nama }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group">
						<label>Nama Paket</label>
						<input type="text" name="nama" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Keterangan</label>
						<textarea type="text" name="ket" class="form-control" required></textarea>
					</div>
					<div class="form-group">
						<label>Harga</label>
						<input type="number" name="harga" class="form-control" required>
					</div>
				</div>
				<div class="modal-footer text-right">
					<button type="reset" class="btn btn-default">Reset</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>

	<div class="modal fade" id="modalUbah">
		<div class="modal-dialog">
			<form class="modal-content" method="POST">
				<div class="modal-header">
					<h4 class="modal-title">Ubah Paket</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Kategori</label>
						<select name="ktg" class="form-control" id="ktg" required>
							@foreach ($ktg as $x)
								<option value="{{ $x->id_kategori }}">{{ $x->nama }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group">
						<label>Nama Paket</label>
						<input type="text" name="nama" class="form-control" id="nama" required>
					</div>
					<div class="form-group">
						<label>Keterangan</label>
						<textarea type="text" name="ket" class="form-control" id="ket" required></textarea>
					</div>
					<div class="form-group">
						<label>Harga</label>
						<input type="number" name="harga" class="form-control" id="harga" required>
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
		$(document).on('click', '.tambah', function () {
			$('form').attr('action', "{{ route('admin.paket2.tambah') }}")
		})

		$(document).on('click', '.ubah', function () {
			let id = $(this).data('id')
			let ktg = $(this).data('ktg')
			let nama = $(this).data('nama')
			let ket = $(this).data('ket')
			let harga = $(this).data('harga')
			let url = "{{ route('admin.paket2.ubah', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
			$('#ktg').val(ktg)
			$('#nama').val(nama)
			$('#ket').val(ket)
			$('#harga').val(harga)
		})

		$(document).on('click', '.hapus', function () {
			let id = $(this).data('id')
			let url = "{{ route('admin.paket.hapus', ':id') }}"
			url = url.replace(':id', id)
			$('#hapus').attr('href', url)
		})
	</script>
@endsection