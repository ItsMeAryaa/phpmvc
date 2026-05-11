<div class="container">
    <h1 class="display-4 mb-3">
        MAHASISWA
    </h1>

    <table class="table">
        <tr class="table-info">
            <th>Nama</th>
            <th class="text-center">Aksi</th>
        </tr>

        <?php foreach ($data['mhs'] as $mhs) : ?>
            <tr>
                <td>
                    <?= $mhs['nama']; ?>
                </td>
                <td class="text-center">
                    <a href="<?= BASEURL . '/mahasiswa/detail/' . $mhs['slug']; ?>"
                        class="btn btn-outline-info px-3 py-2 w-50">
                        Detail
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="<?= BASEURL; ?>/mahasiswa/data"
        class="text-decoration-none btn btn-outline-info start-50 5rem"
        style="hover{color: white;}">
        Data Mahasiswa
    </a>
</div>