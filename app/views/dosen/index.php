<div class="container">
  <h1 class="display-4 mb-3">
    DAFTAR DOSEN
  </h1>

  <table class="table table-striped-columns" border="1">
    <tr class="table table-dark">
      <th>NIDN</th>
      <th>Nama</th>
      <th>Alamat</th>
    </tr>
    <?php foreach ($data['dosen'] as $dsn) : ?>
      <tr>
        <th>
          <?= $dsn['nidn']; ?>
        </th>
        <th>
          <?= $dsn['nama']; ?>
        </th>
        <th>
          <?= $dsn['alamat']; ?>
        </th>
      </tr>
    <?php endforeach; ?>
  </table>

</div>