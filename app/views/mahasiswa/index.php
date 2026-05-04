<div class="container">
  <h1 class="display-4 mb-3">
    MAHASISWA
  </h1>
  <table class="table table-striped-columns" border="1">
    <tr class="table table-info">
      <th>NIM</th>
      <th>Nama</th>
      <th>Semester</th>
      <th>Prodi</th>
    </tr>
    <?php foreach ($data['mhs'] as $mhs) : ?>
      <tr>
        <th>
          <?= $mhs['nim']; ?>
        </th>
        <th>
          <?= $mhs['nama']; ?>
        </th>
        <th>
          <?= $mhs['semester']; ?>
        </th>
        <th>
          <?= $mhs['prodi']; ?>
        </th>
      </tr>
    <?php endforeach; ?>
  </table>

  <!-- <?php foreach ($data['mhs'] as $mhs) : ?>
    <ul>
      <li>
        <?= $mhs['nim']; ?>
      </li>
      <li>
        <?= $mhs['nama']; ?>
      </li>
      <li>
        <?= $mhs['semester']; ?>
      </li>
      <li>
        <?= $mhs['prodi']; ?>
      </li>
    </ul>
  <?php endforeach; ?> -->

  <button class="btn btn-primary start-50 5rem">
    <a href="<?= BASEURL; ?>/mahasiswa/data" class="text-white text-decoration-none">
      Data Mahasiswa
    </a>
  </button>
</div>