<?php

class Dosen extends Controller
{
	public function index()
	{
		$data['judul'] = 'Dosen';
		$data['dosen'] = $this->model('Dosen_model')->getAllDosen();
		$this->view('templates/headers', $data);
		$this->view('dosen/index', $data);
		$this->view('templates/footers');
	}

	public function detail($slug)
	{
		$data['judul'] = 'Detail Dosen';
		$data['dsn'] = $this->model('Dosen_model')->getDosenBySlug($slug);

		if (!$data['dsn']) {
			echo "Data tidak ditemukan!";
			exit;
		}

		$this->view('templates/headers', $data);
		$this->view('dosen/detail', $data);
		$this->view('templates/footers');
	}

	public function tambah()
	{
		if ($this->model('Dosen_model')->tambahDataDosen($_POST) > 0) {
			Flasher::setFlash('berhasil', 'ditambahkan', 'success', 'Dosen');
			header('location: ' . BASEURL . '/dosen');
			exit;
		} else {
			Flasher::setFlash('gagal', 'ditambahkan', 'danger', 'Dosen');
			header('location: ' . BASEURL . '/dosen');
			exit;
		}
	}
}
