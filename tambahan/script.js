$(document).ready(function () {

    const status = $("#status_pernikahan");
    const bagianPasangan = $("#bagianNamaPasangan");
    const namaPasangan = $("#nama_pasangan");
    const form = $("#formKaryawan");

// nama pasangan
    function aturFieldPasangan() {
        if (status.val() === "Menikah") {
            bagianPasangan.removeClass("d-none");
            namaPasangan.prop("required", true);
        } else {
            bagianPasangan.addClass("d-none");
            namaPasangan.prop("required", false);
            namaPasangan.val("");
        }
    }

    status.on("change", aturFieldPasangan);

    aturFieldPasangan();

// validasi form tambah
    form.on("submit", function (event) {
        const nama = $("#nama").val().trim();
        const jabatan = $("#jabatan").val().trim();
        const statusPernikahan = status.val();
        const pasangan = namaPasangan.val().trim();

        if (nama === "" || jabatan === "" || statusPernikahan === "") {
            event.preventDefault();
            alert("Nama, jabatan, dan status pernikahan wajib diisi.");
            return;
        }

        if (statusPernikahan === "Menikah" && pasangan === "") {
            event.preventDefault();
            alert("Nama pasangan wajib diisi jika status menikah.");
        }
    });

    // tema
    const themeToggle = document.getElementById("themeToggle");

    const temaTersimpan = localStorage.getItem("temaHalaman");

    if (temaTersimpan === "gelap") {
        document.body.classList.add("dark-mode");
        themeToggle.checked = true;
    }

    themeToggle.addEventListener("change", function () {
        if (themeToggle.checked) {
            document.body.classList.add("dark-mode");
            localStorage.setItem("temaHalaman", "gelap");
        } else {
            document.body.classList.remove("dark-mode");
            localStorage.setItem("temaHalaman", "cerah");
        }
    });

// konfirmasi hapus
    document.addEventListener("submit", function (event) {

        const formHapus = event.target.closest(".form-hapus");

        if (!formHapus) {
            return;
        }

        const nama = formHapus.dataset.nama || "karyawan ini";

        const yakin = window.confirm(
            `Yakin ingin menghapus data "${nama}"?\n` +
            "Data yang dihapus tidak dapat dikembalikan."
        );

        // Batalkan pengiriman jika pengguna memilih Batal
        if (!yakin) {
            event.preventDefault();
        }
    });
    
    
    // popup edit
    const overlayEdit = document.getElementById("modalEditKaryawan");

    const editId = document.getElementById("editId");
    const editNama = document.getElementById("editNama");
    const editJabatan = document.getElementById("editJabatan");
    const editStatus = document.getElementById("editStatusPernikahan");
    const bagianPasanganEdit = document.getElementById(
        "bagianEditNamaPasangan"
    );
    const editNamaPasangan = document.getElementById("editNamaPasangan");

    // Menyimpan tombol yang digunakan untuk membuka popup.
    let tombolPemicuEdit = null;

    // Mengatur field nama pasangan berdasarkan status pernikahan.
    function aturFieldPasanganEdit() {
        if (editStatus.value === "Menikah") {
            bagianPasanganEdit.classList.remove("d-none");
            editNamaPasangan.required = true;
        } else {
            bagianPasanganEdit.classList.add("d-none");
            editNamaPasangan.required = false;
            editNamaPasangan.value = "";
        }
    }

    // Membuka popup saat tombol Edit diklik.
    document.addEventListener("click", function (event) {
        const tombol = event.target.closest(".btn-edit");

        if (!tombol) {
            return;
        }

        tombolPemicuEdit = tombol;

        // isi form edit
        editId.value = tombol.dataset.id;
        editNama.value = tombol.dataset.nama;
        editJabatan.value = tombol.dataset.jabatan;
        editStatus.value = tombol.dataset.status;
        editNamaPasangan.value = tombol.dataset.pasangan || "";

        // Menampilkan atau menyembunyikan nama pasangan.
        aturFieldPasanganEdit();

        // Menampilkan popup tanpa berpindah halaman.
        overlayEdit.hidden = false;

        // Memindahkan fokus ke kolom nama.
        editNama.focus();
    });

    editStatus.addEventListener("change", aturFieldPasanganEdit);

    // tutup popup
    function tutupModalEdit() {
        overlayEdit.hidden = true;

        // Mengembalikan fokus ke tombol Edit sebelumnya.
        if (tombolPemicuEdit) {
            tombolPemicuEdit.focus();
        }
    }

    overlayEdit.querySelectorAll("[data-tutup-modal]").forEach(
        function (tombol) {
            tombol.addEventListener("click", tutupModalEdit);
        }
    );

    overlayEdit.addEventListener("click", function (event) {
        if (event.target === overlayEdit) {
            tutupModalEdit();
        }
    });

    
    document.addEventListener("keydown", function (event) {
        if (event.key !== "Escape") {
            return;
        }

        if (!overlayEdit.hidden) {
            tutupModalEdit();
        }

        if (!modalLog.hidden) {
            tutupModalLog();
        }
    });


    
    // popup log aktivitas
    const modalLog = document.getElementById("modalLogAktivitas");
    const tombolLog = document.getElementById("btnLogAktivitas");

    // buka popup
    tombolLog.addEventListener("click", function () {
        modalLog.hidden = false;
    });

    // tutup popup
    function tutupModalLog() {
        modalLog.hidden = true;
    }

    modalLog.querySelectorAll("[data-tutup-log]").forEach(
        function (tombol) {
            tombol.addEventListener("click", tutupModalLog);
        }
    );

    // klik area luar popup
    modalLog.addEventListener("click", function (event) {
        if (event.target === modalLog) {
            tutupModalLog();
        }
    });

    // tutup dengan tombol escape
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && !modalLog.hidden) {
            tutupModalLog();
        }
    });


});