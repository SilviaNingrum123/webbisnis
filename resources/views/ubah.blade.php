@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-12">
					<h1 class="m-0 text-dark">Ubah Profil</h1>
				</div>
			</div>
		</div>
	</div>

	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-6">
					<form class="card card-outline card-info" method="POST" action="{{ route('admin.ubah.proses') }}">
						<div class="card-body">
							{{ csrf_field() }}
							<div class="form-group">
								<label>Nama</label>
								<input type="text" name="nama" class="form-control" value="{{ $data->nama }}" required>
							</div>
							<div class="form-group">
								<label>Username</label>
								<input type="text" name="username" class="form-control" value="{{ $data->username }}" required>
							</div>
							<div class="form-group">
								<label>Password <em style="font-weight: 400;">(Kosongi jika tidak diubah)</em></label>
								<input type="text" name="password" class="form-control">
							</div>
						</div>
						<div class="card-footer">
							<button type="submit" class="btn btn-primary">Simpan</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
@endsection