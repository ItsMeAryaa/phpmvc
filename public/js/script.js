const modal = document.getElementById("exampleModal");

modal.addEventListener("hidden.bs.modal", function () {
  document.querySelector(".tombolTambahData")?.focus();
});

$(function () {
  $(".tombolTambahData").on("click", function () {
    $("#exampleModalLabel").html("Tambah Data Mahasiswa");
  });

  $(".tampilModalUbah").on("click", function () {
    $("#exampleModalLabel").html("Ubah Data Mahasiswa");
    $(".modal-body form").attr(
      "action",
      "http://localhost/phpmvc/public/Mahasiswa/update",
    );
    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-info")
      .addClass("btn-outline-success")
      .text("Ubah");

    const id = $(this).data("id");
    $.ajax({
      url: "http://localhost/phpmvc/public/Mahasiswa/getubah",
      data: { id: id },
      method: "post",
      dataType: "json",
      success: function (data) {
        $("#id").val(data.id);
        $("#nim").val(data.nim);
        $("#nama").val(data.nama);
        $("#semester").val(data.semester);
        $("#prodi").val(data.prodi);
      },
    });
  });
});
