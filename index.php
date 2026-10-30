<?php

// mulai session
session_start();

// koneksi database
require_once __DIR__ . '/koneksi.php';

// buat token csrf
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ambil pesan
$pesanSukses = $_SESSION['pesan_sukses'] ?? '';
$pesanError = $_SESSION['pesan_error'] ?? '';

unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);

// nilai awal
$daftarKaryawan = [];
$rekap = [
    'Menikah' => 0,
    'Lajang' => 0
];

try {
// ambil data karyawan
    $queryKaryawan = $pdo->query(
    "SELECT id, nama, jabatan, status_pernikahan, nama_pasangan
     FROM karyawan
     ORDER BY created_at DESC, id DESC"
);

    $daftarKaryawan = $queryKaryawan->fetchAll(PDO::FETCH_ASSOC);

// hitung rekap status
    $queryRekap = $pdo->query(
        "SELECT status_pernikahan, COUNT(*) AS jumlah
         FROM karyawan
         GROUP BY status_pernikahan"
    );

    foreach ($queryRekap->fetchAll(PDO::FETCH_ASSOC) as $baris) {
        $status = $baris['status_pernikahan'];

        if (array_key_exists($status, $rekap)) {
            $rekap[$status] = (int) $baris['jumlah'];
        }
    }

} catch (PDOException $e) {
// catat error
    error_log('Gagal membaca data karyawan: ' . $e->getMessage());

    $pesanError = 'Data karyawan belum bisa ditampilkan.';
}



$daftarLog = [];

try {
    $queryLog = $pdo->query(
        "SELECT id, aksi, nama, jabatan, status_pernikahan,
                nama_pasangan, waktu
         FROM log_aktivitas
         ORDER BY waktu DESC, id DESC"
    );

    $daftarLog = $queryLog->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Gagal membaca log aktivitas: ' . $e->getMessage());
}



// amankan output html
function e(mixed $nilai): string
{
    return htmlspecialchars(
        (string) ($nilai ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manajemen Karyawan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="tambahan/style.css?v=3">
</head>

<body>
    <!-- Toggle tema cerah dan gelap -->
<div class="theme-toggle">
    <input
        type="checkbox"
        id="themeToggle"
        aria-label="Ganti tema cerah atau gelap"
    >

    <label for="themeToggle" class="toggle-track">
        <span class="toggle-icon moon">☾</span>
        <span class="toggle-icon sun">☀</span>
        <span class="toggle-thumb"></span>
    </label>

</div>
    <header class="text-center mb-4">
        <h1>Manajemen Data Karyawan</h1>
        <p>Data karyawan dan status pernikahan</p>
    </header>

    <main class="container app-box">

        <!-- Pesan berasal dari session -->
        <?php if ($pesanSukses !== ''): ?>
            <div class="alert alert-success">
                <?= e($pesanSukses) ?>
            </div>
        <?php endif; ?>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-danger">
                <?= e($pesanError) ?>
            </div>
        <?php endif; ?>


<section class="mb-4">
    <div class="rekap-header">
        <div>
            <h2 class="h5">Rekap Status Pernikahan</h2>

            <p>
                Menikah: <strong><?= $rekap['Menikah'] ?></strong>
                &nbsp; | &nbsp;
                Lajang: <strong><?= $rekap['Lajang'] ?></strong>
            </p>
        </div>

        <button
            type="button"
            id="btnLogAktivitas"
            class="btn-log-aktivitas"
        >
            Log Aktivitas
        </button>
    </div>
</section>


        <section class="mb-4">
            <h2 class="h5">Tambah Karyawan</h2>

            <!-- Form tambah. -->
            <form
                id="formKaryawan"
                action="proses.php"
                method="post"
                novalidate
            >
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <div class="mb-3">
                    <label for="nama" class="form-label"
                    >Nama Karyawan:
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="jabatan"
                    class="form-label"
                    >Jabatan:
                </label>

                    <select
                        class="form-select"
                        id="jabatan"
                        name="jabatan"
                        required>
                    <option value="">Pilih Jabatan</option>
                    <option value="Manajer">Manajer</option>
                    <option value="SuperVisor">SuperVisor</option>
                    <option value="Staff">Staff</option>
                    <option value="Admint">Admint</option>
                    <option value="HRD">HRD</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="status_pernikahan" 
                    class="form-label"
                    >Status Pernikahan:
                    </label>

                    <select
                        class="form-select"
                        id="status_pernikahan"
                        name="status_pernikahan"
                        required
                    >
                        <option value="">Pilih Status</option>
                        <option value="Menikah">Menikah</option>
                        <option value="Lajang">Lajang</option>
                    </select>
                </div>

                <!-- nama pasangan -->
                <div class="mb-3 d-none" id="bagianNamaPasangan">
                    <label for="nama_pasangan" class="form-label">
                        Nama Pasangan
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nama_pasangan"
                        name="nama_pasangan"
                        maxlength="100"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Tambah Karyawan
                </button>
            </form>
        </section>

        <hr>

        <section>
            <h2 class="h5">Daftar Karyawan</h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Nama Pasangan</th>
                        <th class="text-center">Edit</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                    <tbody>
                        <?php if (count($daftarKaryawan) > 0): ?>

                            <?php foreach ($daftarKaryawan as $karyawan): ?>
                                <tr>
                                    <td><?= e($karyawan['nama']) ?></td>
                                    <td><?= e($karyawan['jabatan']) ?></td>
                                    <td><?= e($karyawan['status_pernikahan']) ?></td>
                                    <td>
                                        <?= e($karyawan['nama_pasangan'] ?: '-') ?>
                                    </td>
                                    <td class="text-center">

                                    <!-- tombol edit -->
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        data-id="<?= (int) $karyawan['id'] ?>"
                                        data-nama="<?= e($karyawan['nama']) ?>"
                                        data-jabatan="<?= e($karyawan['jabatan']) ?>"
                                        data-status="<?= e($karyawan['status_pernikahan']) ?>"
                                        data-pasangan="<?= e($karyawan['nama_pasangan']) ?>"
                                        title="Edit karyawan"
                                        aria-label="Edit karyawan"
                                    >
                                        ↻
                                    </button>

                                    </td>
                                    <!-- tombol hapus -->
                                    <td class="text-center">
                                        <form
                                            action="proses.php"
                                            method="post"
                                            class="form-hapus"
                                            data-nama="<?= e($karyawan['nama']) ?>" >
                                            <!-- token keamanan untuk hapus -->
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION['csrf_token']) ?>">

                                            <!-- menandai bahwa ini adalah penghapusan -->
                                            <input type="hidden" name="aksi" value="hapus">

                                            <!-- ID digunakan untuk menentukan data yang dihapus -->
                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $karyawan['id'] ?>" >

                                            <button
                                                type="submit"
                                                class="btn-hapus"
                                                title="Hapus karyawan"
                                                aria-label="Hapus karyawan" >
                                                <!-- ikon tong sampah -->
                                               🗑︎
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data karyawan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
    
<!-- Popup untuk mengedit data karyawan -->
<div
    id="modalEditKaryawan"
    class="modal-overlay"
    hidden
>
    <div
        class="modal-edit"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulModalEdit"
    >
        <!-- popup edit -->
        <div class="modal-edit-header">
            <h2 id="judulModalEdit">Edit Karyawan</h2>

            <button
                type="button"
                class="btn-tutup-modal"
                data-tutup-modal
                aria-label="Tutup popup"
            >
                &times;
            </button>
        </div>

        <!-- Form perubahan data karyawan -->
        <form
            id="formEditKaryawan"
            action="proses.php"
            method="post"
        >
            <!-- Token keamanan -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <!-- Penanda aksi edit -->
            <input
                type="hidden"
                name="aksi"
                value="edit"
            >

            <!-- ID karyawan yang akan diubah -->
            <input
                type="hidden"
                name="id"
                id="editId"
            >

            <!-- Input nama karyawan -->
            <div class="mb-3">
                <label for="editNama" class="form-label">
                    Nama Karyawan:
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="editNama"
                    name="nama"
                    maxlength="100"
                    required
                >
            </div>

            <!-- Pilihan jabatan -->
            <div class="mb-3">
                <label for="editJabatan" class="form-label">
                    Jabatan:
                </label>

                <select
                    class="form-select"
                    id="editJabatan"
                    name="jabatan"
                    required
                >
                    <option value="">Pilih Jabatan</option>
                    <option value="Manajer">Manajer</option>
                    <option value="SuperVisor">SuperVisor</option>
                    <option value="Staff">Staff</option>
                    <option value="Admint">Admint</option>
                    <option value="HRD">HRD</option>
                </select>
            </div>

            <!-- Pilihan status pernikahan -->
            <div class="mb-3">
                <label
                    for="editStatusPernikahan"
                    class="form-label"
                >
                    Status Pernikahan:
                </label>

                <select
                    class="form-select"
                    id="editStatusPernikahan"
                    name="status_pernikahan"
                    required
                >
                    <option value="">Pilih Status</option>
                    <option value="Menikah">Menikah</option>
                    <option value="Lajang">Lajang</option>
                </select>
            </div>

            <!-- Nama pasangan menikah -->
            <div
                class="mb-3 d-none"
                id="bagianEditNamaPasangan"
            >
                <label
                    for="editNamaPasangan"
                    class="form-label"
                >
                    Nama Pasangan:
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="editNamaPasangan"
                    name="nama_pasangan"
                    maxlength="100"
                >
            </div>

            <!-- tombol popup -->
            <div class="modal-edit-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-tutup-modal
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>



<!-- popup log aktivitas -->
<div id="modalLogAktivitas" class="modal-overlay" hidden>
    <div
        class="modal-edit modal-log"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulModalLog"
    >
        <div class="modal-edit-header">
            <h2 id="judulModalLog">Log Aktivitas</h2>

            <button
                type="button"
                class="btn-tutup-modal"
                data-tutup-log
                aria-label="Tutup popup"
            >
                &times;
            </button>
        </div>

        <div class="daftar-log">
            <?php if (count($daftarLog) > 0): ?>

                <?php foreach ($daftarLog as $log): ?>
                    <?php
                    $kelasLog = 'log-menambah';

                    if ($log['aksi'] === 'menghapus') {
                        $kelasLog = 'log-menghapus';
                    } elseif ($log['aksi'] === 'mengupdate') {
                        $kelasLog = 'log-mengupdate';
                    }
                    ?>

                    <div class="log-item <?= $kelasLog ?>">
                        <div class="log-info">
                            <strong><?= e($log['aksi']) ?></strong>

                            <small>
                                <?= e(date(
                                    'd-m-Y H:i:s',
                                    strtotime($log['waktu'])
                                )) ?>
                            </small>
                        </div>

                        <p>
                            <?= e($log['nama']) ?>
                            <?= e($log['jabatan']) ?>
                            <?= e($log['status_pernikahan']) ?>
                            <?= e($log['nama_pasangan'] ?: '-') ?>
                        </p>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <p class="log-kosong">Belum ada aktivitas</p>
            <?php endif; ?>
        </div>

        <div class="modal-edit-actions">
            <button
                type="button"
                class="btn btn-secondary"
                data-tutup-log
            >
                Tutup
            </button>
        </div>
    </div>
</div>



    <footer class="text-center mt-4 mb-3">
        <small>
           Dibuat: Dava Julian Eka Putra (252410103074)
        </small>
    </footer>

    <!-- jQuery dibutuhkan oleh script.js. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="tambahan/script.js?v=2"></script>

</body>
</html>