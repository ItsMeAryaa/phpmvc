<div class="container">
    <h1 class="display-4 mb-3">
        DAFTAR DOSEN
    </h1>

    <table class="table w-50">
        <tr class="table table-dark">
            <th>Nama</th>
            <th class="text-center">Aksi</th>
        </tr>
        <?php foreach ($data['dosen'] as $dsn) : ?>
            <tr>
                <td>
                    <?= $dsn['nama']; ?>
                </td>
                <td class="text-center">
                    <a href="<?= BASEURL . '/dosen/detail/' . $dsn['slug']; ?>"
                        class="btn btn btn-outline-dark px-3 py-2 w-75">
                        Detail
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>