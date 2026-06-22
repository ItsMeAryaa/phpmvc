<div class="container">

    <div class="row">
        <?php Flasher::flash(); ?>
    </div>

    <h1 class="display-4 mb-4">
        DAFTAR DOSEN
    </h1>

    <!-- Button trigger modal -->
    <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <i class="bi bi-plus me-1" style="font-size: 15px;"></i> Tambah Data Dosen
    </button>

    <table class="table mt-4 w-50">
        <tr class="table table-dark">
            <th>Nama</th>
            <th class="w-50 text-center">Aksi</th>
        </tr>
        <?php foreach ($data['dosen'] as $dsn) : ?>
            <tr>
                <td>
                    <?= $dsn['nama']; ?>
                </td>
                <td class="text-center justify-content-between">
                    <a href="<?= BASEURL . '/dosen/detail/' . $dsn['slug']; ?>"
                        class="btn btn-outline-dark px-3 py-2 mx-2">
                        Detail
                    </a>

                    <button
                        type="button"
                        class="btn btn-outline-success px-3 py-2 mx-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalUbah<?= $dsn['id']; ?>">
                        Ubah
                    </button>

                    <a href="<?= BASEURL . '/dosen/hapus/' . $dsn['slug']; ?>"
                        class="btn btn-outline-danger px-3 py-2 mx-2"
                        onclick="return confirm('Yakin ingin menghapus data?');">
                        Delete
                    </a>
                </td>
            </tr>

            <!-- Modal Ubah -->
            <div class="modal fade"
                id="modalUbah<?= $dsn['id']; ?>"
                tabindex="-1">

                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h1 class="modal-title fs-5">
                                Ubah Data Dosen
                            </h1>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            <?php
                            $detail = $this->model('Dosen_model')
                                ->getDosenById($dsn['id']);
                            ?>

                            <form action="<?= BASEURL; ?>/dosen/update"
                                method="post">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $detail['id']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">
                                        NIDN
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="nidn"
                                        value="<?= $detail['nidn']; ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Nama
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="nama"
                                        value="<?= $detail['nama']; ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        Alamat
                                    </label>

                                    <textarea
                                        class="form-control"
                                        rows="4"
                                        name="alamat"><?= $detail['alamat']; ?></textarea>
                                </div>

                                <div class="modal-footer">
                                    <button
                                        type="submit"
                                        class="btn btn-outline-success">
                                        Ubah
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-outline-danger"
                                        data-bs-dismiss="modal">
                                        Batal
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    </table>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Dosen</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= BASEURL; ?>/dosen/tambah" method="post" enctype="multipart/form-data" id="uploadForm">
                        <div class="mb-3">
                            <label class="form-label">1. NIDN</label>
                            <input class="form-control" type="number" placeholder="123..." aria-label="default input example" name="nidn">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">2. Nama</label>
                            <input class="form-control" type="text" placeholder="Budi" aria-label="default input example" name="nama">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">3. Alamat</label>
                            <textarea class="form-control"
                                rows="4"
                                id="floatingTextarea2"
                                name="alamat"
                                placeholder="Alak"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-dark" value="simpan">Simpan</button>
                            <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Batal</button>
                        </div>

                    </form>

                </div>

                <div class="modal-footer"></div>

            </div>
        </div>
    </div>

</div>