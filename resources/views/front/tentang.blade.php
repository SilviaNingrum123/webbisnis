@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Tentang</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Tentang</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Breadcrumb Area End -->

	<!-- About Us Area Start -->
	<div class="about-us-area section-padding-80-0 clearfix">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-12 col-lg-6">
					<div class="about-us-content mb-80">
						<h3 class="wow fadeInUp" data-wow-delay="100ms">I Live For Passion</h3>
						<div class="line wow fadeInUp" data-wow-delay="200ms"></div>
						<p class="wow fadeInUp" data-wow-delay="300ms">Kami adalah penyedia jasa fotografi yang berkomitmen mengabadikan setiap momen berharga dengan hasil foto berkualitas dan penuh makna. Melalui perpaduan kreativitas, teknik fotografi profesional, dan perhatian terhadap detail, kami menghadirkan layanan untuk berbagai kebutuhan seperti wisuda, engagement, prewedding, pernikahan, acara keluarga, hingga foto produk.</p>
						<p class="wow fadeInUp" data-wow-delay="400ms">Kami percaya bahwa setiap momen memiliki cerita yang layak dikenang. Oleh karena itu, kami selalu mengutamakan pelayanan yang ramah, proses pemesanan yang mudah, serta hasil foto yang sesuai dengan harapan pelanggan. Kepuasan klien adalah prioritas kami, sehingga setiap sesi pemotretan menjadi pengalaman yang menyenangkan sekaligus menghasilkan kenangan yang dapat dinikmati sepanjang waktu.</p>
						<a class="btn alime-btn btn-2 mt-30 wow fadeInUp" data-wow-delay="500ms" href="{{ route('order') }}">Order Now</a>
					</div>
				</div>
				<div class="col-12 col-lg-6">
					<div class="about-video-area mb-80 wow fadeInUp" data-wow-delay="100ms">
						<img src="{{ asset('front/img/1.png') }}" style="width:70%;">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- About Us Area End -->

	<!-- Why Choose Us Area Start -->
	<section class="why-choose-us-area bg-gray section-padding-80-0 clearfix">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="section-heading text-center wow fadeInUp" data-wow-delay="100ms">
						<h2>Why Choose Me</h2>
					</div>
				</div>
			</div>

			<div class="row">
				<!-- Single Why Choose Area -->
				<div class="col-md-6 col-lg-4">
					<div class="why-choose-us-content text-center mb-80 wow fadeInUp" data-wow-delay="100ms">
						<div class="chosse-us-icon">
							<i class="fa fa-film" aria-hidden="true"></i>
						</div>
						<h4>High Quality Images</h4>
						<p>Lorem ipsum dolor sit amet, consectetur isicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut elit, sed do eiusmod te</p>
					</div>
				</div>

				<!-- Single Why Choose Area -->
				<div class="col-md-6 col-lg-4">
					<div class="why-choose-us-content text-center mb-80 wow fadeInUp" data-wow-delay="300ms">
						<div class="chosse-us-icon">
							<i class="fa fa-pencil" aria-hidden="true"></i>
						</div>
						<h4>Abundant Experience</h4>
						<p>Lorem ipsum dolor sit amet, consectetur isicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut elit, sed do eiusmod te</p>
					</div>
				</div>

				<!-- Single Why Choose Area -->
				<div class="col-md-6 col-lg-4">
					<div class="why-choose-us-content text-center mb-80 wow fadeInUp" data-wow-delay="500ms">
						<div class="chosse-us-icon">
							<i class="fa fa-camera" aria-hidden="true"></i>
						</div>
						<h4>Modern Equipments</h4>
						<p>Lorem ipsum dolor sit amet, consectetur isicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut elit, sed do eiusmod te</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Why Choose  us Area End -->
	<br><br>
@endsection