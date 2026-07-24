@extends('front.base')
@section('konten')
	<!-- Breadcrumb Area Start -->
	<section class="breadcrumb-area bg-img bg-overlay jarallax" style="background-image: url('{{ asset('front/img/3.jpg') }}');">
		<div class="container h-100">
			<div class="row h-100 align-items-center">
				<div class="col-12">
					<div class="breadcrumb-content text-center">
						<h2 class="page-title">Galeri</h2>
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb justify-content-center">
								<li class="breadcrumb-item"><a href="{{ route('beranda') }}"><i class="icon_house_alt"></i> Beranda</a></li>
								<li class="breadcrumb-item active" aria-current="page">Galeri</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Breadcrumb Area End -->

	<!-- Gallery Area Start -->
	<div class="alime-portfolio-area section-padding-80 clearfix">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<!-- Projects Menu -->
					<div class="alime-projects-menu wow fadeInUp" data-wow-delay="100ms">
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
		</div>
	</div>
	<!-- Gallery Area End -->
@endsection