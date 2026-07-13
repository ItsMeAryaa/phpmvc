<?php

class Mahasiswa extends Controller
{
	public function index()
	{
		$data['judul'] = 'Mahasiswa';
		$data['mhs'] = $this->model('Mahasiswa_model')->getAllMahasiswa();
		$this->view('templates/headers', $data);
		$this->view('mahasiswa/index', $data);
		$this->view('templates/footers');
	}

	public function detail($slug)
	{
		$data['judul'] = 'Detail Mahasiswa';
		$data['mhs'] = $this->model('Mahasiswa_model')->getMahasiswaBySlug($slug);

		if (!$data['mhs']) {
			echo "Data tidak ditemukan!";
			exit;
		}

		$this->view('templates/headers', $data);
		$this->view('mahasiswa/detail', $data);
		$this->view('templates/footers');
	}

	public function data($nim = '246', $nama = 'Hidan Hitis', $prodi = 'PGSD', $alamat = 'Tenau', $tlp = '081 234 778 534', $hobi = 'Game')
	{
		$data['nim'] = $nim;
		$data['nama'] = $nama;
		$data['prodi'] = $prodi;
		$data['alamat'] = $alamat;
		$data['tlp'] = $tlp;
		$data['hobi'] = $hobi;
		$data['judul'] = 'Data Mahasiswa';
		$this->view('templates/headers', $data);
		$this->view('mahasiswa/data', $data);
		$this->view('templates/footers');
	}

	public function tambah()
	{
		if ($this->model('Mahasiswa_model')->tambahDataMahasiswa($_POST) > 0) {
			Flasher::setFlash('berhasil', 'ditambahkan', 'success', 'Mahasiswa');
			header('location: ' . BASEURL . '/mahasiswa');
			exit;
		} else {
			Flasher::setFlash('gagal', 'ditambahkan', 'danger', 'Mahasiswa');
			header('location: ' . BASEURL . '/mahasiswa');
			exit;
		}
	}

	public function hapus($slug)
	{
		if ($this->model('Mahasiswa_model')->hapusDataMahasiswa($slug) > 0) {
			Flasher::setFlash('berhasil', 'dihapus', 'success', 'Mahasiswa');
			header('Location: ' . BASEURL . '/mahasiswa');
			exit;
		} else {
			Flasher::setFlash('gagal', 'dihapus', 'danger', 'Mahasiswa');
			header('Location: ' . BASEURL . '/mahasiswa');
			exit;
		}
	}

	public function update()
	{
		if ($this->model('Mahasiswa_model')->ubahDataMahasiswa($_POST) > 0) {
			Flasher::setFlash('berhasil', 'diubah', 'success', 'Mahasiswa');
		} else {
			Flasher::setFlash('gagal', 'diubah', 'danger', 'Mahasiswa');
		}
		header('Location: ' . BASEURL . '/mahasiswa');
		exit;
	}

	public function getubah()
	{
		echo json_encode(
			$this->model('Mahasiswa_model')
				->getMahasiswaById($_POST['id'])
		);
	}

	public function cari()
	{
		$data['judul'] = 'Mahasiswa';
		$data['mhs'] = $this->model('Mahasiswa_model')->cariDataMahasiswa();
		$this->view('templates/headers', $data);
		$this->view('mahasiswa/index', $data);
		$this->view('templates/footers');
	}
}
