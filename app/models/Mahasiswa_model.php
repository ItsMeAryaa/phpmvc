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
		// slug dasar
		$slug = strtolower($nama);
		$slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
		$slug = preg_replace('/[\s-]+/', '-', $slug);
		$slug = trim($slug, '-');

		// simpan slug asli
		$originalSlug = $slug;

		$i = 1;

		// cek apakah slug sudah ada
		while ($this->slugExists($slug)) {
			$i++;
			$slug = $originalSlug . '-' . $i;
		}

		return $slug;
	}

	private function slugExists($slug)
	{
		$this->db->query("SELECT slug FROM " . $this->table . " WHERE slug = :slug");

		$this->db->bind('slug', $slug);

		return $this->db->single() ? true : false;
	}

	public function getMahasiswaBySlug($slug)
	{
		$this->db->query("SELECT * FROM " . $this->table . " WHERE slug = :slug");
		$this->db->bind('slug', $slug);
		return $this->db->single();
	}

	public function tambahDataMahasiswa($data)
	{
		$slug = $this->generateSlug($data['nama']);

		$query = "INSERT INTO " . $this->table . " VALUES(:id, :nim, :nama, :slug, :semester, :prodi)";

		$this->db->query($query);

		$this->db->bind(':id', $data['id']);
		$this->db->bind('nim', $data['nim']);
		$this->db->bind('nama', $data['nama']);
		$this->db->bind('semester', $data['semester']);
		$this->db->bind('prodi', $data['prodi']);
		$this->db->bind('slug', $slug);

		$this->db->execute();

		return $this->db->rowCount();
	}

	public function hapusDataMahasiswa($slug)
	{
		$query = "DELETE FROM " . $this->table . " WHERE slug = :slug";

		$this->db->query($query);

		$this->db->bind('slug', $slug);

		$this->db->execute();

		return $this->db->rowCount();
	}

	public function ubahDataMahasiswa($data)
	{
		$slug = $this->generateSlug($data['nama']);

		$query = "UPDATE mahasiswa
              SET
                nim = :nim,
                nama = :nama,
                slug = :slug,
                semester = :semester,
                prodi = :prodi
              WHERE id = :id";

		$this->db->query($query);

		$this->db->bind('id', $data['id']);
		$this->db->bind('nim', $data['nim']);
		$this->db->bind('nama', $data['nama']);
		$this->db->bind('slug', $slug);
		$this->db->bind('semester', $data['semester']);
		$this->db->bind('prodi', $data['prodi']);

		$this->db->execute();

		return $this->db->rowCount();
	}

	public function cariDataMahasiswa()
	{
		$keyword = $_POST['keyword'];
		$query = "SELECT * FROM " . $this->table . " WHERE nama LIKE :keyword OR nim LIKE :keyword";
		$this->db->query($query);
		$this->db->bind('keyword', "%$keyword%");
		return $this->db->resultSet();
	}
}
