<div class="container">

    <div class="row">
        <?php Flasher::flash(); ?>
    </div>

    <h1 class="display-4 mb-4">
        MAHASISWA
    </h1>

    <a href="<?= BASEURL; ?>/mahasiswa/data" class="text-decoration-none btn btn-outline-info start-50 5rem me-3"
        style="hover{color: white;}">
        Data Mahasiswa
    </a>

    <!-- Button trigger modal -->
    <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <i class="bi bi-plus me-1" style="font-size: 15px;"></i> Tambah Data Mahasiswa
    </button>

    <table class="table mt-4 w-50">
        <tr class="table-info">
            <th>Nama</th>
            <th class="w-50 text-center">Aksi</th>
        </tr>

        <?php foreach ($data['mhs'] as $mhs): ?>
            <tr>
                <td>
                    <?= $mhs['nama']; ?>
                </td>
                <td class="text-center justify-content-between">
                    <a href="<?= BASEURL . '/mahasiswa/detail/' . $mhs['slug']; ?>"
                        class="btn btn-outline-info px-3 py-2 mx-2">
                        Detail
                    </a>

                    <a href="<?= BASEURL . '/mahasiswa/hapus/' . $mhs['slug']; ?>"
                        class="btn btn-outline-danger px-3 py-2 mx-2"
                        onclick="return confirm('Yakin ingin menghapus data?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Mahasiswa</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= BASEURL; ?>/mahasiswa/tambah" method="post" enctype="multipart/form-data"
                        id="uploadForm">
                        <div class="mb-3">
                            <label class="form-label">1. NIM</label>
                            <input class="form-control" type="number" placeholder="2302090000"
                                aria-label="default input example" name="nim">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">2. Nama</label>
                            <input class="form-control" type="text" placeholder="Budi"
                                aria-label="default input example" name="nama">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">3. Semester</label>
                            <input class="form-control" type="text" placeholder="I (Satu)"
                                aria-label="default input example" name="semester">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">4. Prodi</label>
                            <select class="form-select form-control" name="prodi" required>
                                <option value="">-- Pilih Prodi --</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Perencanaan Wilayah dan Kota">Perencanaan Wilayah dan Kota</option>
                                <option value="Kebidanan">Kebidanan</option>
                                <option value="Agroteknologi">Agroteknologi</option>
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-info" value="simpan">Simpan</button>
                            <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Batal</button>
                        </div>

                    </form>
                </div>

                <div class="modal-footer"></div>

            </div>
        </div>
    </div>

</div>