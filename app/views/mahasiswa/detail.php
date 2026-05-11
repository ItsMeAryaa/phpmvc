<div class="container mt-4">
	<h1 class="display-5 mb-4 text-center">
		Detail Mahasiswa
	</h1>

	<div class="card shadow-sm border-info mx-auto" style="max-width: 400px;">
		<div class="card-header bg-info text-white text-center">
			Informasi Mahasiswa
		</div>

		<div class="card-body">
			<h4 class="card-title text-center mb-3">
				<?= $data['mhs']['nama'] ?>
			</h4>

			<ul class="list-group list-group-flush">
				<li class="list-group-item">
					<strong>NIM:</strong> <?= $data['mhs']['nim'] ?>
				</li>
				<li class="list-group-item">
					<strong>Semester:</strong> <?= $data['mhs']['semester'] ?>
				</li>
				<li class="list-group-item">
					<strong>Prodi:</strong> <?= $data['mhs']['prodi'] ?>
				</li>
			</ul>
		</div>

		<div class="card-footer text-center">
			<a href="<?= BASEURL; ?>/mahasiswa" class="btn btn-outline-info btn-sm">
				Kembali
			</a>
		</div>
	</div>
</div>