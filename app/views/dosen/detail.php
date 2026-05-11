<div class="container mt-4">
	<h1 class="display-5 mb-4 text-center">
		Detail Dosen
	</h1>

	<div class="card shadow-sm border-dark mx-auto" style="max-width: 400px;">
		<div class="card-header bg-dark text-white text-center">
			Informasi Dosen
		</div>

		<div class="card-body">
			<h4 class="card-title text-center mb-3">
				<?= $data['dsn']['nama'] ?>
			</h4>

			<ul class="list-group list-group-flush">
				<li class="list-group-item">
					<strong>NIDN:</strong> <?= $data['dsn']['nidn'] ?>
				</li>
				<li class="list-group-item">
					<strong>Alamat:</strong> <?= $data['dsn']['alamat'] ?>
				</li>
			</ul>
		</div>

		<div class="card-footer text-center">
			<a href="<?= BASEURL; ?>/dosen" class="btn btn-outline-dark btn-sm">
				Kembali
			</a>
		</div>
	</div>
</div>