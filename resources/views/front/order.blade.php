@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Order</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Order</li>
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

			<div class="alime-contact-form mt-50">
				<!-- Form -->
				<form action="{{ route('order.simpan') }}" method="post">
					{{ csrf_field() }}
					<div class="row">
						<div class="col-12 col-md-6">
							<label>Pilih Paket :</label>
							<select name="paket" class="form-control mb-30" required>
								@foreach ($data as $x)
									<option value="{{ $x->id_paket }}">{{ $x->ktg }} (Paket {{ $x->nama }})</option>
								@endforeach
							</select>
						</div>
						<div class="col-12 col-md-6">
							<label>Tanggal Acara :</label>
							<input type="date" name="tanggal" class="form-control mb-30" required>
						</div>
						<div class="col-12 col-md-6">
							<label>Dari Pukul :</label>
							<input type="time" name="dari" class="form-control mb-30" required>
						</div>
						<div class="col-12 col-md-6">
							<label>Sampai Pukul :</label>
							<input type="time" name="sampai" class="form-control mb-30" required>
						</div>
						<div class="col-12">
							<label>Lokasi Acara :</label>
							<textarea name="lokasi" class="form-control mb-30" required></textarea>
						</div>
						<div class="col-12">
							@if (Auth::guard('pelanggan')->check())
								<button type="submit" class="btn alime-btn btn-2 mt-15">Order Sekarang</button>
							@else
								<button type="submit" class="btn alime-btn btn-2 mt-15" disabled>Order Sekarang</button>
								<em>*Anda Belum Login</em>
							@endif
							
						</div>
					</div>
				</form>
			</div>

			<br><hr><br>
			<h4 class="mb-30">Pricelist</h4>
			<div class="table-responsive">
				<table id="tabel" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>No.</th>
							<th>Kategori</th>
							<th>Nama Paket</th>
							<th>Keterangan</th>
							<th>Harga (Rp)</th>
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
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>

		</div>
	</div>
@endsection