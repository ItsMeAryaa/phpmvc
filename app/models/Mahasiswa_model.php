<?php

class Mahasiswa_model
{
  // private $mhs = [
  //   [
  //     "nim" => "2302090001",
  //     "nama" => "Danar A. Dida",
  //     "semester" => "VI",
  //     "prodi" => "Teknik Informatika"
  //   ],
  //   [
  //     "nim" => "11222333809",
  //     "nama" => "Suzuki Hayashi",
  //     "semester" => "II",
  //     "prodi" => "Sistem Informasi"
  //   ]
  // ];

  private $dbh;
  private $stmt;

  public function __construct()
  {
    $dsn = 'mysql:host=localhost;dbname=phpmvc';

    try {
      $this->dbh = new PDO($dsn, 'root', '');
    } catch (PDOException $e) {
      die($e->getMessage());
    }
  }

  public function getAllMahasiswa()
  {
    // return $this->mhs;

    $this->stmt = $this->dbh->prepare('SELECT * FROM mahasiswa');
    $this->stmt->execute();
    return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
