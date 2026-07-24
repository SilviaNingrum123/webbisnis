@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-12">
					<h1 class="m-0 text-dark">Pelanggan</h1>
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
									<th>Nama</th>
									<th>Alamat</th>
									<th>Nomor Hp</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
									<tr>
										<td class="text-center">{{ $no++ }}</td>
										<td>{{ $x->nama }}</td>
										<td>{{ $x->alamat }}</td>
										<td>{{ $x->no_hp }}</td>
										<td class="text-center">
											<button type="button" class="btn btn-info btn-circle btn-sm ubah" title="Ubah"
												data-toggle="modal"
												data-target="#modalUbah"
												data-id="{{ $x->id_pelanggan }}"
												data-nama="{{ $x->nama }}"
												data-alamat="{{ $x->alamat }}"
												data-no_hp="{{ $x->no_hp }}"
											>
												<i class="fas fa-pencil-alt"></i>
											</button>
											<button type="button" class="btn btn-danger btn-circle btn-sm hapus" title="Hapus"
												data-toggle="modal"
												data-target="#modalHapus"
												data-id="{{ $x->id_pelanggan }}"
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
		<div class="modal-dialog">
			<form class="modal-content" method="POST">
				<div class="modal-header">
					<h4 class="modal-title">Ubah Pelanggan</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Nama</label>
						<input type="text" name="nama" class="form-control" id="nama" required>
					</div>
					<div class="form-group">
						<label>Alamat</label>
						<input type="text" name="alamat" class="form-control" id="alamat" required>
					</div>
					<div class="form-group">
						<label>Nomor Hp</label>
						<input type="number" name="no_hp" class="form-control" id="no_hp" required>
					</div>
					<div class="form-group">
						<label>Password <em style="font-weight: 400;">(Kosongi jika tidak diubah)</em></label>
						<input type="text" name="password" class="form-control">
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
			let nama = $(this).data('nama')
			let alamat = $(this).data('alamat')
			let no_hp = $(this).data('no_hp')
			let url = "{{ route('admin.pelanggan.ubah', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
			$('#nama').val(nama)
			$('#alamat').val(alamat)
			$('#no_hp').val(no_hp)
		})

		$(document).on('click', '.hapus', function () {
			let id = $(this).data('id')
			let url = "{{ route('admin.pelanggan.hapus', ':id') }}"
			url = url.replace(':id', id)
			$('#hapus').attr('href', url)
		})
	</script>
@endsection