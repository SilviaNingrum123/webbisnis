@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Kontak</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Kontak</li>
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
			<div class="row">
				<div class="col-12 col-lg-6">
					<h2 class="contact-title mb-30">Let’s Work <br>Together</h2>
				</div>
				<div class="col-12 col-md-6 col-lg-3">
					<!-- Contact Info -->
					<div class="contact-info mb-30">
						<p>Email</p>
						<a href="mailto:silvi83004@gmail.com">silvi83004@gmail.com</a>
					</div>
					<!-- Contact Info -->
					<div class="contact-info mb-30">
						<p>Call Me</p>
						<a href="#">+6285726397650</a>
					</div>
				</div>
				<div class="col-12 col-md-6 col-lg-3">
					<!-- Contact Info -->
					<div class="contact-info mb-30">
						<p>Visit Me</p>
						<a href="#">Jl. Laks. Yos Sudarso No. 117, Kelurahan Kepatihan, Kec. Wiradesa, Kabupaten Pekalongan, Jawa Tengah 51161</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Contact Area End -->

	<!-- Map Area Start -->
	<div class="map-area section-padding-0-80">
		<div class="container">
			<div id="map">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.0238133595967!2d109.61790637475679!3d-6.887750893111281!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70265592c869eb%3A0xc1184f33153d8f1f!2sJl.%20Yos%20Sudarso%20No.117%2C%20Kemplong%20Timur%2C%20Kemplong%2C%20Kec.%20Wiradesa%2C%20Kabupaten%20Pekalongan%2C%20Jawa%20Tengah%2051152!5e0!3m2!1sen!2sid!4v1784860592796!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
			</div>
		</div>
	</div>
	<!-- Map Area End -->
@endsection