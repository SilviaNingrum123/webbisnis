@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Foto</h1>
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
									<th>Foto</th>
									<th>Kategori</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
									<tr>
										<td class="text-center">{{ $no++ }}</td>
										<td class="text-center">
											<a href="#" class="foto"
												data-toggle="modal"
												data-target="#modalFoto"
												data-nama="{{ $x->nama }}"
												data-foto="{{ $x->foto }}"
											>
												<img src="{{ asset('foto/'.$x->foto) }}" style="height: 80px;">
											</a>
										</td>
										<td>{{ $x->nama }}</td>
										<td class="text-center">
											<button type="button" class="btn btn-info btn-circle btn-sm ubah" title="Ubah"
												data-toggle="modal"
												data-target="#modalUbah"
												data-id="{{ $x->id_foto }}"
												data-foto="{{ $x->foto }}"
												data-kategori="{{ $x->id_kategori }}"
											>
												<i class="fas fa-pencil-alt"></i>
											</button>
											<button type="button" class="btn btn-danger btn-circle btn-sm hapus" title="Hapus"
												data-toggle="modal"
												data-target="#modalHapus"
												data-id="{{ $x->id_foto }}"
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
			<form class="modal-content" method="POST" enctype="multipart/form-data">
				<div class="modal-header">
					<h4 class="modal-title">Tambah Foto</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group col-md-8">
						<label>Foto</label><br>
						<input type="file" name="foto" required>
					</div>
					<div class="form-group">
						<label>Kategori</label>
						<select name="kategori" class="form-control" required>
							@foreach ($kategori as $x)
								<option value="{{ $x->id_kategori }}">{{ $x->nama }}</option>
							@endforeach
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

	<div class="modal fade" id="modalUbah">
		<div class="modal-dialog">
			<form class="modal-content" method="POST" enctype="multipart/form-data">
				<div class="modal-header">
					<h4 class="modal-title">Ubah Foto</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Foto</label><br/>
						<img width="100" id="foto-ori">
						<input type="file" name="foto">
					</div>
					<div class="form-group">
						<label>Kategori</label>
						<select name="kategori" class="form-control" id="kategori" required>
							@foreach ($kategori as $x)
								<option value="{{ $x->id_kategori }}">{{ $x->nama }}</option>
							@endforeach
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
		$(document).on('click', '.tambah', function () {
			$('form').attr('action', "{{ route('admin.foto.tambah') }}")
		})

		$(document).on('click', '.ubah', function () {
			let id = $(this).data('id')
			let foto = $(this).data('foto')
			let ket = $(this).data('ket')
			let kategori = $(this).data('kategori')
			let url = "{{ route('admin.foto.ubah', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
			$('#foto-ori').attr('src', "{{ asset('foto') }}/"+foto)
			$('#ket').val(ket)
			$('#kategori').val(kategori)
		})

		$(document).on('click', '.hapus', function () {
			let id = $(this).data('id')
			let url = "{{ route('admin.foto.hapus', ':id') }}"
			url = url.replace(':id', id)
			$('#hapus').attr('href', url)
		})
	</script>
@endsection