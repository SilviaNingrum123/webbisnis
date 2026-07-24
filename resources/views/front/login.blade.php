@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Login</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Login</li>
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
				<form action="{{ route('login.proses') }}" method="post">
					{{ csrf_field() }}
					<div class="row">
						<div class="col-12 col-md-6">
							<label>Nomor Hp :</label>
							<input type="number" name="no_hp" class="form-control mb-30" required>
						</div>
						<div class="col-12 col-md-6">
							<label>Password :</label>
							<input type="password" name="password" class="form-control mb-30" required>
						</div>
						<div class="col-12">
							<button type="submit" class="btn alime-btn btn-2 mt-30 wow fadeInUp" data-wow-delay="500ms">Login</button>
						</div>
					</div>
				</form>
			</div>

			<br><hr><br>
			<h4 class="mb-30">Atau Buat Akun</h4>

			<div class="alime-contact-form mt-50">
				<!-- Form -->
				<form action="{{ route('login.buat') }}" method="post">
					{{ csrf_field() }}
					<div class="row">
						<div class="col-12 col-md-6">
							<label>Nama :</label>
							<input type="test" name="nama" class="form-control mb-30" required>
						</div>
						<div class="col-12 col-md-6">
							<label>Alamat :</label>
							<input type="text" name="alamat" class="form-control mb-30" required>
						</div>
						<div class="col-12 col-md-6">
							<label>Nomor Hp :</label>
							<input type="number" name="no_hp" class="form-control mb-30" required>
						</div>
						<div class="col-12 col-md-6">
							<label>Password :</label>
							<input type="text" name="password" class="form-control mb-30" required>
						</div>
						<div class="col-12">
							<button type="submit" class="btn alime-btn btn-2 mt-30 wow fadeInUp" data-wow-delay="500ms">Simpan</button>
						</div>
					</div>
				</form>
			</div>

		</div>
	</div>
@endsection