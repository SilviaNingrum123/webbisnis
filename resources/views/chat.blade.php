@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Chat</h1>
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
									<th>Waktu Pesan Terakhir</th>
									<th>Pesan Terakhir</th>
									<th>Nama Pelanggan</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
									<tr>
										<td class="text-center">{{ $no++ }}</td>
										<td>{{ $x->waktu }}</td>
										<td>{{ $x->pesan }}</td>
										<td>{{ $x->nama }}</td>
										<td class="text-center">
											<a href="{{ route('admin.chat.isi', $x->id_pelanggan) }}" type="button" class="btn btn-warning btn-circle btn-sm" title="Isi Chat">
												<i class="fas fa-comment"></i>
											</a>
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