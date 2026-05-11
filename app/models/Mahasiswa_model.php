<?php

class Mahasiswa_model
{
	private $table = 'mahasiswa';
	private $db;

	public function __construct()
	{
		$this->db = new Database();
	}

	public function getAllMahasiswa()
	{
		$this->db->query('SELECT id, nama, slug FROM ' . $this->table);
		return $this->db->resultSet();
	}

	public function getMahasiswaById($id)
	{
		$this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
		$this->db->bind('id', $id);
		return $this->db->single();
	}

	public function generateSlug($nama)
	{
		$slug = strtolower($nama);
		$slug = preg_replace('/[^a-z0-9\s-]/', '', $slug); // hapus karakter aneh
		$slug = preg_replace('/[\s-]+/', '-', $slug); // ganti spasi jadi -
		return trim($slug, '-');
	}

	public function getMahasiswaBySlug($slug)
	{
		$this->db->query("SELECT * FROM " . $this->table . " WHERE slug = :slug");
		$this->db->bind('slug', $slug);
		return $this->db->single();
	}
}
