<?php

class About extends Controller
{
  public function index($nama = 'Danar', $pekerjaan = 'Programmer', $umur = '20')
  {
    $data['nama'] = $nama;
    $data['pekerjaan'] = $pekerjaan;
    $data['umur'] = $umur;
    $data['judul'] = 'About Me';
    $this->view('templates/headers', $data);
    $this->view('about/index', $data);
    $this->view('templates/footers');
  }

  public function page()
  {
    $data['judul'] = 'My Page';
    $this->view('templates/headers', $data);
    $this->view('about/page');
    $this->view('templates/footers');
  }
}
