@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-10">
					<h1 class="m-0 text-dark">Isi Chat</h1>
				</div>
				<div class="col-md-2 text-right">
					<a href="{{ route('admin.chat') }}" type="button" class="btn btn-default">
						<i class="fas fa-arrow-left"></i> &nbsp;Kembali
					</a>
				</div>
			</div>
		</div>
	</div>

	<div class="content">
		<div class="container-fluid">
			<div class="card card-outline card-info">
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered table-striped">
							<thead>
								<tr>
									<th>Waktu</th>
									<th>Pengirim</th>
									<th>Pesan</th>
									<th class="ns"></th>
								</tr>
							</thead>
							<tbody>
								@php $no = 1 @endphp
								@foreach ($data as $x)
									<tr>
										<td>{{ $x->waktu }}</td>
										<td>{{ $x->id_admin ? 'Anda' : $x->nama }}</td>
										<td>{{ $x->pesan }}</td>
										<td class="text-center">
											@if ($x->id_admin)
												<a href="{{ route('admin.chat.hapus', $x->id_chat) }}" class="btn btn-default btn-sm">
													<i class="fas fa-trash"></i>
												</a>
											@endif
										</td>
									</tr>
								@endforeach
							</tbody>
							<tfoot>
								<td colspan="4">
									<form method="POST" action="{{ route('admin.chat.kirim', $id) }}">
										{{ csrf_field() }}
										<div class="input-group mb-3">
											<input type="text" name="pesan" class="form-control rounded-0" placeholder="Tulis pesan..." required>
											<span class="input-group-append">
												<button type="submit" class="btn btn-info btn-flat">Kirim</button>
											</span>
										</div>
									</form>
								</td>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection