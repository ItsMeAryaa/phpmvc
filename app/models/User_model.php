<?php

class User_model extends Controller
{
  private $nama = 'Aryaa';

  public function getUser()
  {
    return $this->nama;
  }
}
