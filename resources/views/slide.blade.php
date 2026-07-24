@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Slide Foto</h1>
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
									<th>Nomor</th>
									<th>Foto</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@foreach ($data as $x)
									<tr>
										<td class="text-center">{{ $x->nomor }}</td>
										<td class="text-center">
											<a href="#" class="foto2"
												data-toggle="modal"
												data-target="#modalFoto"
												data-nama="Nomor {{ $x->nomor }}"
												data-foto="{{ $x->foto }}"
											>
												<img src="{{ asset('slide/'.$x->foto) }}" style="height: 80px;">
											</a>
										</td>
										<td class="text-center">
											<button type="button" class="btn btn-info btn-circle btn-sm ubah" title="Ubah"
												data-toggle="modal"
												data-target="#modalUbah"
												data-id="{{ $x->id_slide }}"
												data-nomor="{{ $x->nomor }}"
												data-foto="{{ $x->foto }}"
											>
												<i class="fas fa-pencil-alt"></i>
											</button>
											<button type="button" class="btn btn-danger btn-circle btn-sm hapus" title="Hapus"
												data-toggle="modal"
												data-target="#modalHapus"
												data-id="{{ $x->id_slide }}"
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
					<h4 class="modal-title">Tambah Slide Foto</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Nomor</label>
						<input type="number" name="nomor" class="form-control" required>
					</div>
					<div class="form-group col-md-8">
						<label>Foto</label><br>
						<input type="file" name="foto" required>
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
					<h4 class="modal-title">Ubah Slide Foto</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					{{ csrf_field() }}
					<div class="form-group">
						<label>Nomor</label>
						<input type="number" name="nomor" class="form-control" id="nomor" required>
					</div>
					<div class="form-group">
						<label>Foto</label><br/>
						<img width="100" id="foto-ori">
						<input type="file" name="foto">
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
			$('form').attr('action', "{{ route('admin.slide.tambah') }}")
		})

		$(document).on('click', '.ubah', function () {
			let id = $(this).data('id')
			let nomor = $(this).data('nomor')
			let foto = $(this).data('foto')
			let url = "{{ route('admin.slide.ubah', ':id') }}"
			url = url.replace(':id', id)
			$('form').attr('action', url)
			$('#nomor').val(nomor)
			$('#foto-ori').attr('src', "{{ asset('slide') }}/"+foto)
		})

		$(document).on('click', '.hapus', function () {
			let id = $(this).data('id')
			let url = "{{ route('admin.slide.hapus', ':id') }}"
			url = url.replace(':id', id)
			$('#hapus').attr('href', url)
		})
	</script>
@endsection