@extends('front.base')
@section('konten')
	<!-- Welcome Area Start -->
	<section class="welcome-area">
		<div class="welcome-slides owl-carousel">
			<!-- Single Slide -->
			<div class="single-welcome-slide bg-img bg-overlay" style="background-image: url('{{ asset('front/img/7.jpg') }}');">
				<div class="container h-100">
					<div class="row h-100 align-items-center">
						<!-- Welcome Text -->
						<div class="col-12 col-lg-8 col-xl-6">
							<div class="welcome-text">
								<h2 data-animation="bounceInDown" data-delay="400ms">Hello, <br>I'm Retno Silvia</h2>
								<p data-animation="bounceInDown" data-delay="200ms">I photograph very instinctively. I see how it is taken like that. I do not follow certain styles, philosophies or teachers.</p>
								<div class="hero-btn-group" data-animation="bounceInDown" data-delay="100ms">
									<a href="{{ route('order') }}" class="btn alime-btn mb-3 mb-sm-0 mr-4">Order Now</a>
									<a class="hero-mail-contact" href="mailto:silvi83004@gmail.com"> silvi83004@gmail.com</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Single Slide -->
			<div class="single-welcome-slide bg-img bg-overlay" style="background-image: url('{{ asset('front/img/8.jpeg') }}');">
				<div class="container h-100">
					<div class="row h-100 align-items-center">
						<!-- Welcome Text -->
						<div class="col-12 col-lg-8 col-xl-6">
							<div class="welcome-text">
								<h2 data-animation="bounceInDown" data-delay="400ms">Hello, <br>I'm Dhimas Rifqi Junio</h2>
								<p data-animation="bounceInDown" data-delay="200ms">I photograph very instinctively. I see how it is taken like that. I do not follow certain styles, philosophies or teachers.</p>
								<div class="hero-btn-group" data-animation="bounceInDown" data-delay="100ms">
									<a href="{{ route('order') }}" class="btn alime-btn mb-3 mb-sm-0 mr-4">Order Now</a>
									<a class="hero-mail-contact" href="mailto:silvi83004@gmail.com">silvi83004@gmail.com</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Welcome Area End -->

	<!-- Gallery Area Start -->
	<div class="alime-portfolio-area section-padding-80 clearfix">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<!-- Projects Menu -->
					<div class="alime-projects-menu">
						<div class="portfolio-menu text-center">
							<button class="btn active" data-filter="*">All</button>
							@foreach ($ktg as $x)
								<button class="btn" data-filter=".{{ $x->id_kategori }}">{{ $x->nama }}</button>
							@endforeach
						</div>
					</div>
				</div>
			</div>

			<div class="row alime-portfolio">
				<!-- Single Gallery Item -->
				@foreach ($foto as $x)
					<div class="col-12 col-sm-6 col-lg-3 single_gallery_item mb-30 wow fadeInUp {{ $x->id_kategori }}" data-wow-delay="300ms">
						<div class="single-portfolio-content">
							<img src="{{ asset('foto/'.$x->foto) }}">
							<div class="hover-content">
								<a href="{{ asset('foto/'.$x->foto) }}" class="portfolio-img">+</a>
							</div>
						</div>
					</div>
				@endforeach
			</div>

			<div class="row">
				<div class="col-12 text-center wow fadeInUp" data-wow-delay="300ms">
					<a href="{{ route('galeri') }}" class="btn alime-btn btn-2 mt-15">View More</a>
				</div>
			</div>
		</div>
	</div>
	<!-- Gallery Area End -->
@endsection