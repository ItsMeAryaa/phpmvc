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
}
