@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Admin</h1>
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
									<th>Nama</th>
									<th>Username</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
									<tr>
										<td class="text-center">{{ $no++ }}</td>
										<td>{{ $x->nama }}</td>
										<td>{{ $x->username }}</td>
										<td class="text-center">
											<button type="button" class="btn btn-info btn-circle btn-sm ubah" title="Ubah"
												data-toggle="modal"
												data-target="#modalUbah"
												data-id="{{ $x->id_admin }}"
												data-nama="{{ $x->nama }}"
												data-username="{{ $x->username }}"
											>
												<i class="fas fa-pencil-alt"></i>
											</button>
											<button type="button" class="btn btn-danger btn-circle btn-sm hapus" title="Hapus"
												data-toggle="modal"
												data-target="#modalHapus"
												data-id="{{ $x->id_admin }}"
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
					<h4 class="modal-title">Tambah Admin</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Nama</label>
						<input type="text" name="nama" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Username</label>
						<input type="text" name="username" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Password</label>
						<input type="text" name="password" class="form-control" required>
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
					<h4 class="modal-title">Ubah Admin</h4>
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
						<label>Username</label>
						<input type="text" name="username" class="form-control" id="username" required>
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
		$(document).on('click', '.tambah', function () {
			$('form').attr('action', "{{ route('admin.admin.tambah') }}")
		})

		$(document).on('click', '.ubah', function () {
			let id = $(this).data('id')
			let nama = $(this).data('nama')
			let username = $(this).data('username')
			let url = "{{ route('admin.admin.ubah', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
			$('#nama').val(nama)
			$('#username').val(username)
		})

		$(document).on('click', '.hapus', function () {
			let id = $(this).data('id')
			let url = "{{ route('admin.admin.hapus', ':id') }}"
			url = url.replace(':id', id)
			$('#hapus').attr('href', url)
		})
	</script>
@endsection