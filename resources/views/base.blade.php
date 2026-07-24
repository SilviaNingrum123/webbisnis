@php $route = \Request::route()->getName(); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Retno Silvia</title>
	<link rel="shortcut icon" href="{{ asset('dist/img/favicon.png') }}">

	<!-- Google Font: Source Sans Pro -->
	<!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"> -->
	<!-- Font Awesome Icons -->
	<link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
	<!-- SweetAlert2 -->
	<link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
	<!-- Theme style -->
	<link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
	<!-- DataTables -->
	<link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
	<!-- summernote -->
	<link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.css') }}">
	<!-- Select2 -->
	<link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">

	<style>
		.b { font-weight: 600; }
		.select2 { height: calc(2.25rem + 2px) !important; width: 100% !important;  }
	</style>
</head>
<body class="hold-transition sidebar-mini">
	<div class="wrapper">

		<!-- Navbar -->
		<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
			<!-- Left navbar links -->
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
				</li>
				<li class="nav-item d-none d-sm-inline-block">
					<a href="#" class="nav-link" style="font-weight: 600; ">
						Retno Silvia
					</a>
				</li>
			</ul>

			<!-- Right navbar links -->
			<ul class="navbar-nav ml-auto">
				<li class="nav-item">
					<a href="{{ route('admin.logout') }}" class="nav-link">
						Logout &nbsp;<i class="fas fa-sign-out-alt"></i>
					</a>
				</li>
			</ul>
		</nav>
		<!-- /.navbar -->

		<!-- Main Sidebar Container -->
		<aside class="main-sidebar sidebar-dark-info elevation-4">
			<!-- Brand Logo -->
			<a href="#" class="brand-link">
				<center><span class="brand-text font-weight-light"><strong>
					A D M I N
				</strong></span></center>
			</a>

			<!-- Sidebar -->
			<div class="sidebar">
				<!-- Sidebar user panel (optional) -->
				<div class="user-panel mt-3 pb-3 mb-3 d-flex">
					<div class="image">
						<img src="{{ asset('dist/img/foto.png') }}" class="img-circle elevation-2">
					</div>
					<div class="info">
						<a href="{{ route('admin.ubah') }}" class="d-block">
							@php
								$nama = Auth::user()->nama;
							@endphp
							@if (strlen($nama) > 18)
								{{ substr($nama, 0, 18) }}...
							@else
								{{ $nama }}
							@endif
						</a>
					</div>
				</div>

				<!-- Sidebar Menu -->
				<nav class="mt-2">
					<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

						<li class="nav-item">
							<a href="{{ route('admin.dashboard') }}" class="nav-link {{ $route == 'admin.dashboard' ? 'active' : '' }}">
								<i class="nav-icon fas fa-tachometer-alt"></i>
								<p>Dashboard</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.foto') }}" class="nav-link {{ $route == 'admin.foto' ? 'active' : '' }}">
								<i class="nav-icon fas fa-camera"></i>
								<p>Foto</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.paket2') }}" class="nav-link {{ $route == 'admin.paket2' ? 'active' : '' }}">
								<i class="nav-icon fas fa-archive"></i>
								<p>Paket</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.kategori') }}" class="nav-link {{ $route == 'admin.kategori' || $route == 'admin.paket' ? 'active' : '' }}">
								<i class="nav-icon fas fa-tags"></i>
								<p>Kategori</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.pemesanan') }}" class="nav-link {{ $route == 'admin.pemesanan' ? 'active' : '' }}">
								<i class="nav-icon fas fa-paper-plane"></i>
								<p>Pemesanan</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.pelanggan') }}" class="nav-link {{ $route == 'admin.pelanggan' ? 'active' : '' }}">
								<i class="nav-icon fas fa-users"></i>
								<p>Pelanggan</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.slide') }}" class="nav-link {{ $route == 'admin.slide' ? 'active' : '' }}">
								<i class="nav-icon fas fa-images"></i>
								<p>Slide Foto</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.chat') }}" class="nav-link {{ $route == 'admin.chat' || $route == 'admin.chat.isi' ? 'active' : '' }}">
								<i class="nav-icon fas fa-comments"></i>
								<p>Chat</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="{{ route('admin.admin') }}" class="nav-link {{ $route == 'admin.admin' ? 'active' : '' }}">
								<i class="nav-icon fas fa-user-circle"></i>
								<p>Admin</p>
							</a>
						</li>
							
					</ul>
				</nav>
				<!-- /.sidebar-menu -->
			</div>
			<!-- /.sidebar -->
		</aside>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper" >
			@yield('konten')
		</div>

		<!-- Main Footer -->
		<footer class="main-footer">
			<!-- Default to the left -->
			<strong>Copyright &copy; 2026 Retno Silvia.</strong> All rights reserved.
		</footer>
	</div>
	<!-- ./wrapper -->

	<div class="modal fade" id="modalHapus">
		<div class="modal-dialog modal-sm">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">Hapus</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<p>Anda yakin ingin menghapus ?</p>
				</div>
				<div class="modal-footer text-right">
					<a class="btn btn-danger" id="hapus">Ya, hapus !</a>
				</div>
			</div>
		</div>
	</div>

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

	@yield('modal')

	<!-- REQUIRED SCRIPTS -->

	<!-- jQuery -->
	<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
	<!-- Bootstrap 4 -->
	<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
	<!-- SweetAlert2 -->
	<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
	<!-- AdminLTE App -->
	<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
	<!-- DataTables  & Plugins -->
	<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
	<script src="{{ asset('plugins/jszip/jszip.min.js')}}"></script>
	<script src="{{ asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
	<script src="{{ asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
	<script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
	<script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
	<!-- ChartJS -->
	<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
	<!-- Summernote -->
	<script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
	<!-- Select2 -->
	<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>

	<script>
		$(function () {
			$('#tabel').DataTable({
				'paging': true,
				'lengthChange': true,
				'searching': true,
				'ordering': true,
				'info': true,
				'autoWidth': false,
				'responsive': true,
				'columnDefs': [
					{ 'orderable' : false, 'targets' : 'ns' }
				]
			})

			$('#tabel2').DataTable({
				'responsive': true, 'lengthChange': false, 'autoWidth': false,
				'buttons': ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
			}).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')

			$('.textarea').summernote()
			$('.select2').select2()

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

		$(document).on('click', '.foto2', function () {
			let nama = $(this).data('nama')
			let foto = $(this).data('foto')
			$('.photo-title').html(nama)
			$('#foto').attr('src', "{{ asset('slide') }}/"+foto)
		})
	</script>
	@yield('js')
</body>
</html>