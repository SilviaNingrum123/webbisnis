@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Chat ke Admin</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Chat ke Admin</li>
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

			<div class="table-responsive">
				<table id="tabel" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>Waktu</th>
							<th>Pengirim</th>
							<th>Isi Pesan</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						@php $no = 1 @endphp
						@foreach ($data as $x)
							<tr>
								<td>{{ $x->waktu }}</td>
								<td>{{ $x->id_admin ? 'Admin' : 'Anda' }}</td>
								<td>{{ $x->pesan }}</td>
								<td class="text-center">
									@if (!$x->id_admin)
										<a href="{{ route('chat.hapus', $x->id_chat) }}" class="btn btn-default btn-sm">
											<i class="icon_trash"></i>
										</a>
									@endif
								</td>
							</tr>
						@endforeach
					</tbody>
					<tfoot>
						<td colspan="4">
							<form method="POST" action="{{ route('chat.kirim') }}">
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
	<!-- Contact Area End -->
@endsection

@section('js')
	<script>
		
	</script>
@endsection