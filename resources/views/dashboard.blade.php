@extends('base')
@section('konten')
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-md-12">
					<h1 class="m-0 text-dark">Dashboard</h1>
				</div>
			</div>
		</div>
	</div>

	<div class="content">
		<div class="container-fluid">

			<div class="card card-outline card-info">
				<div class="card-body">
					<i class="fa fa-info-circle text-info"></i>
					&nbsp;&nbsp;Selamat Datang di Halaman Admin Website Retno Silvia</b>.
				</div>
			</div>

			<div class="row">

				<div class="col-md-3">
					<div class="small-box bg-primary">
						<div class="inner">
							<h3>{{ $pemesanan[0] }}</h3>
							<p>Pemesanan Menunggu</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-clock"></i></div>
						<a href="{{ route('admin.pemesanan') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="small-box bg-success">
						<div class="inner">
							<h3>{{ $pemesanan[1] }}</h3>
							<p>Pemesanan Diterima</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-check"></i></div>
						<a href="{{ route('admin.pemesanan') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="small-box bg-danger">
						<div class="inner">
							<h3>{{ $pemesanan[2] }}</h3>
							<p>Pemesanan Ditolak</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-times"></i></div>
						<a href="{{ route('admin.pemesanan') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="small-box bg-info">
						<div class="inner">
							<h3>{{ $pemesanan[3] }}</h3>
							<p>Total Pemesanan</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-paper-plane"></i></div>
						<a href="{{ route('admin.pemesanan') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>
				
				<div class="col-md-3">
					<div class="small-box bg-info">
						<div class="inner">
							<h3>{{ $foto }}</h3>
							<p>Foto</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-camera"></i></div>
						<a href="{{ route('admin.foto') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="small-box bg-info">
						<div class="inner">
							<h3>{{ $paket }}</h3>
							<p>Paket</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-archive"></i></div>
						<a href="{{ route('admin.paket2') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="small-box bg-info">
						<div class="inner">
							<h3>{{ $kategori }}</h3>
							<p>Kategori</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-tags"></i></div>
						<a href="{{ route('admin.kategori') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

				<div class="col-md-3">
					<div class="small-box bg-info">
						<div class="inner">
							<h3>{{ $pelanggan }}</h3>
							<p>Pelanggan</p>
						</div>
						<div class="icon"><i class="nav-icon fas fa-users"></i></div>
						<a href="{{ route('admin.pelanggan') }}" class="small-box-footer">
							Selengkapnya <i class="fas fa-arrow-circle-right"></i>
						</a>
					</div>
				</div>

			</div>

			<div class="card card-outline card-dark">
			<div class="card-header">
				<h3 class="card-title">Grafik Pemesanan</h3>
			</div>
			<div class="card-body">
				<div class="chart">
					<canvas id="pemesanan" style="height:230px"></canvas>
				</div>
			</div>
		</div>

		</div>
	</div>
@endsection

@section('js')
	<script>
		// Pemesanan
		var pemesananChartCanvas = $('#pemesanan').get(0).getContext('2d')
		var pemesananChartData = {
			labels: [
				'Januari (<?= $grafik[0] ?>)',
				'Februari (<?= $grafik[1] ?>)',
				'Maret (<?= $grafik[2] ?>)',
				'April (<?= $grafik[3] ?>)',
				'Mei (<?= $grafik[4] ?>)',
				'Juni (<?= $grafik[5] ?>)',
				'Juli (<?= $grafik[6] ?>)',
				'Agustus (<?= $grafik[7] ?>)',
				'September (<?= $grafik[8] ?>)',
				'Oktober (<?= $grafik[9] ?>)',
				'November (<?= $grafik[10] ?>)',
				'Desember (<?= $grafik[11] ?>)',
			],
			datasets: [
				{
					data: <?= json_encode($grafik) ?>,
					backgroundColor : '#00c0ef',
					label: 'Jumlah Pemesanan'
				}
			]
		}
		var pemesananChartOptions = {
			responsive : true,
			maintainAspectRatio : false,
		}
		var pemesananChart = new Chart(pemesananChartCanvas, {
			type: 'bar', 
			data: pemesananChartData,
			options: pemesananChartOptions
		})
	</script>
@endsection