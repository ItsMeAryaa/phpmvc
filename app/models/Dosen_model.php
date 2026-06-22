<?php

class Dosen_model
{
	private $table = 'dosen';
	private $db;

	public function __construct()
	{
		$this->db = new Database();
	}
	public function getAllDosen()
	{
		$this->db->query('SELECT id, nama, slug FROM ' . $this->table);
		return $this->db->resultSet();
	}

	public function getDosenById($id)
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

	public function getDosenBySlug($slug)
	{
		$this->db->query("SELECT * FROM " . $this->table . " WHERE slug = :slug");
		$this->db->bind('slug', $slug);
		return $this->db->single();
	}

	public function tambahDataDosen($data)
	{
		$slug = $this->generateSlug($data['nama']);

		$query = "INSERT INTO " . $this->table . " VALUES (:id, :nidn, :nama, :slug, :alamat)";

		$this->db->query($query);

		$this->db->bind(':id', $data['id']);
		$this->db->bind('nidn', $data['nidn']);
		$this->db->bind('nama', $data['nama']);
		$this->db->bind('alamat', $data['alamat']);
		$this->db->bind('slug', $slug);

		$this->db->execute();

		return $this->db->rowCount();
	}

	public function hapusDataDosen($slug)
	{
		$query = "DELETE FROM " . $this->table . " WHERE slug = :slug";

		$this->db->query($query);

		$this->db->bind('slug', $slug);

		$this->db->execute();

		return $this->db->rowCount();
	}

	public function ubahDataDosen($data)
	{
		$slug = $this->generateSlug($data['nama']);

		$query = "UPDATE " . $this->table . "
              SET
                nidn = :nidn,
                nama = :nama,
                alamat = :alamat,
                slug = :slug
              WHERE id = :id";

		$this->db->query($query);

		$this->db->bind('id', $data['id']);
		$this->db->bind('nidn', $data['nidn']);
		$this->db->bind('nama', $data['nama']);
		$this->db->bind('alamat', $data['alamat']);
		$this->db->bind('slug', $slug);

		$this->db->execute();

		return $this->db->rowCount();
	}
}
