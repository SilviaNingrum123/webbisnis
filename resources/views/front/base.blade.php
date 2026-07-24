@php
	$route = \Request::route()->getName();
	$slide = DB::select("SELECT * FROM slide ORDER BY nomor");
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="description" content="">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Title -->
	<title>Retno Silvia</title>
	<!-- Favicon -->
	<link rel="icon" href="{{ asset('dist/img/favicon.png') }}">
	<!-- Stylesheet -->
	<link rel="stylesheet" href="{{ asset('front/style.css') }}">
	<!-- SweetAlert2 -->
	<link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
</head>
<body>
	<!-- Preloader -->
	<div id="preloader">
		<div class="loader"></div>
	</div>
	<!-- /Preloader -->

	<!-- Header Area Start -->
	<header class="header-area">
		<!-- Main Header Start -->
		<div class="main-header-area">
			<div class="classy-nav-container breakpoint-off">
				<div class="container">
					<!-- Classy Menu -->
					<nav class="classy-navbar justify-content-between" id="alimeNav">

						<!-- Logo -->
						<!-- <a class="nav-brand" href="#"><img src="{{ asset('front/img/logo.png') }}"></a> -->
						<a class="nav-brand" href="{{ route('beranda') }}">
							<strong>
								<span style="color: #ffffff;">Silvia</span><span style="color: #fc6060;">.</span>
							</strong>
						</a>

						<!-- Navbar Toggler -->
						<div class="classy-navbar-toggler">
							<span class="navbarToggler"><span></span><span></span><span></span></span>
						</div>

						<!-- Menu -->
						<div class="classy-menu">
							<!-- Menu Close Button -->
							<div class="classycloseIcon">
								<div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
							</div>
							<!-- Nav Start -->
							<div class="classynav">
								<ul id="nav">
									<li class="{{ $route == 'beranda' ? 'active' : '' }}"><a href="{{ route('beranda') }}">Beranda</a></li>
									<li class="{{ $route == 'galeri' ? 'active' : '' }}"><a href="{{ route('galeri') }}">Galeri</a></li>
									<li class="{{ $route == 'tentang' ? 'active' : '' }}"><a href="{{ route('tentang') }}">Tentang</a></li>
									<li class="{{ $route == 'kontak' ? 'active' : '' }}"><a href="{{ route('kontak') }}">Kontak</a></li>
									<li class="{{ $route == 'order' ? 'active' : '' }}"><a href="{{ route('order') }}">Order</a></li>
									@if (Auth::guard('pelanggan')->check())
										<li class="{{ $route == 'profil' || $route == 'profil.ubah' ? 'active' : '' }}">
											<a href="{{ route('profil') }}">
												<img src="{{ asset('dist/img/foto.png') }}" style="border-radius: 50%; width: 25px;">
												&nbsp;Profil
											</a>
										</li>
									@else
										<li class="{{ $route == 'login' ? 'active' : '' }}">
											<a href="{{ route('login') }}">
												Login
											</a>
										</li>
									@endif
								</ul>
							</div>
							<!-- Nav End -->
						</div>
					</nav>
				</div>
			</div>
		</div>
	</header>
	<!-- Header Area End -->

	@yield('konten')

	<!-- Follow Area Start -->
	<section class="follow-area clearfix">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="section-heading text-center">
						<h2>Follow Instagram</h2>
						<p><a href="#" target="_blank">@retnosilvia</a></p>
					</div>
				</div>
			</div>
		</div>

		<!-- Instagram Feed Area -->
		<div class="instragram-feed-area owl-carousel">
			@foreach ($slide as $x)
				<!-- Single Instagram Item -->
				<div class="single-instagram-item">
					<img src="{{ asset('slide/'.$x->foto) }}" alt="">
					<div class="instagram-hover-content text-center d-flex align-items-center justify-content-center">
						<a href="#">
							<i class="ti-instagram" aria-hidden="true"></i>
							<span>@retnosilvia</span>
						</a>
					</div>
				</div>
			@endforeach
		</div>
	</section>
	<!-- Follow Area End -->

	<!-- Footer Area Start -->
	<footer class="footer-area">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="footer-content d-flex align-items-center justify-content-between">
						<!-- Copywrite Text -->
						<div class="copywrite-text">
							<p>
								Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved by
								<a href="#" target="_blank">Retno Silvia</a>
							</p>
						</div>
						<!-- Social Info -->
						<div class="social-info">
							<a href="https://www.instagram.com/dhimasrifqijunio/" target="_blank"><i class="ti-instagram" aria-hidden="true"></i></a>
							<a href="https://wa.me/6281511522782" target="_blank"><i class="ti-mobile" aria-hidden="true"></i></a>
							<a href="mailto:dhimasrifqijunio@gmail.com"><i class="ti-email" aria-hidden="true"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- Footer Area End -->

	<div class="modal fade" id="modalFoto">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title photo-title"></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<img id="foto" width="100%"/>
				</div>
			</div>
		</div>
	</div>

	<!-- **** All JS Files ***** -->
	<!-- jQuery 2.2.4 -->
	<script src="{{ asset('front/js/jquery.min.js') }}"></script>
	<!-- Popper -->
	<script src="{{ asset('front/js/popper.min.js') }}"></script>
	<!-- Bootstrap -->
	<script src="{{ asset('front/js/bootstrap.min.js') }}"></script>
	<!-- All Plugins -->
	<script src="{{ asset('front/js/alime.bundle.js') }}"></script>
	<!-- Active -->
	<script src="{{ asset('front/js/default-assets/active.js') }}"></script>
	<!-- SweetAlert2 -->
	<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>

	<script>
		$(function () {
			const Toast = Swal.mixin({
				toast: true, position: 'top-end', showConfirmButton: false,
				timer: 3000
			})

			@if ($x = Session::get('success'))
				Toast.fire({ icon: 'success', title: '{{ $x }}' })
			@elseif ($x = Session::get('error'))
				Toast.fire({ icon: 'error', title: '{{ $x }}' })
			@endif
		})

		$(document).on('click', '.foto', function () {
			let nama = $(this).data('nama')
			let foto = $(this).data('foto')
			$('.photo-title').html(nama)
			$('#foto').attr('src', "{{ asset('foto') }}/"+foto)
		})
	</script>
	@yield('js')
</body>
</html>