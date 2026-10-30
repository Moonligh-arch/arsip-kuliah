<?php

session_start();

// Koneksi database
require_once __DIR__ . '/koneksi.php';

// Tolak akses langsung tidak post
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function catatLog(
    PDO $pdo,
    string $aksi,
    ?int $karyawanId,
    string $nama,
    string $jabatan,
    string $status,
    ?string $pasangan
): void {
    try {
        $queryLog = $pdo->prepare(
            "INSERT INTO log_aktivitas
                (karyawan_id, aksi, nama, jabatan,
                 status_pernikahan, nama_pasangan)
             VALUES
                (:id, :aksi, :nama, :jabatan, :status, :pasangan)"
        );

        $queryLog->execute([
            ':id' => $karyawanId,
            ':aksi' => $aksi,
            ':nama' => $nama,
            ':jabatan' => $jabatan,
            ':status' => $status,
            ':pasangan' => $pasangan
        ]);
    } catch (PDOException $e) {
        error_log('Gagal mencatat log: ' . $e->getMessage());
    }
}


// Simpan pesan error dan kembali ke halaman utama
function kembaliDenganPesan(string $pesan): void
{
    $_SESSION['pesan_error'] = $pesan;

    header('Location: index.php');
    exit;
}

// Validasi token CSRF
$tokenForm = $_POST['csrf_token'] ?? '';
$tokenSesi = $_SESSION['csrf_token'] ?? '';

if (
    !is_string($tokenForm) ||
    !is_string($tokenSesi) ||
    $tokenSesi === '' ||
    !hash_equals($tokenSesi, $tokenForm)
) {
    kembaliDenganPesan(
        'Form tidak valid. Silakan muat ulang halaman dan coba lagi.'
    );
}

// tentukan jenis aksi (default: tambah)
$aksi = $_POST['aksi'] ?? 'tambah';

if (!is_string($aksi)) {
    kembaliDenganPesan('Aksi tidak valid.');
}

// proses hapus karyawan
if ($aksi === 'hapus') {

    // ambil dan validasi ID karyawan
    $idHapus = $_POST['id'] ?? '';

    if (
        !is_string($idHapus) ||
        !ctype_digit($idHapus) ||
        (int) $idHapus < 1
    ) {
        kembaliDenganPesan('ID karyawan tidak valid.');
    }

    try {
        
        $queryData = $pdo->prepare(
            "SELECT id, nama, jabatan, status_pernikahan, nama_pasangan
            FROM karyawan
            WHERE id = :id"
        );

        $queryData->bindValue(':id', (int) $idHapus, PDO::PARAM_INT);
        $queryData->execute();

        $dataKaryawan = $queryData->fetch(PDO::FETCH_ASSOC);

        // Hapus data menggunakan prepared statement
        $queryHapus = $pdo->prepare(
            "DELETE FROM karyawan WHERE id = :id"
        );

        $queryHapus->bindValue(
            ':id',
            (int) $idHapus,
            PDO::PARAM_INT
        );

        $queryHapus->execute();

        if ($queryHapus->rowCount() > 0) {
            if ($dataKaryawan) {
                catatLog(
                    $pdo,
                    'menghapus',
                    (int) $dataKaryawan['id'],
                    $dataKaryawan['nama'],
                    $dataKaryawan['jabatan'],
                    $dataKaryawan['status_pernikahan'],
                    $dataKaryawan['nama_pasangan']
                );
            }

            $_SESSION['pesan_sukses'] =
                'Data karyawan berhasil dihapus!';

        } else {
            $_SESSION['pesan_error'] =
                'Data tidak ditemukan atau sudah dihapus.';
        }

        // Reset token CSRF dan kembali ke halaman utama
        unset($_SESSION['csrf_token']);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        // Catat error ke log dan berikan pesan
        error_log('Gagal menghapus karyawan: ' . $e->getMessage());

        kembaliDenganPesan('Data karyawan gagal dihapus.');
    }
}

// Aksi yang diperbolehkan setelah proses hapus
if (!in_array($aksi, ['tambah', 'edit'], true)) {
    kembaliDenganPesan('Aksi tidak valid.');
}

// Ambil dan bersihkan input teks
function ambilInput(string $namaField): string
{
    $nilai = $_POST[$namaField] ?? '';

    return is_string($nilai) ? trim($nilai) : '';
}

$nama = ambilInput('nama');
$jabatan = ambilInput('jabatan');
$status = ambilInput('status_pernikahan');
$namaPasangan = ambilInput('nama_pasangan');

// ID digunakan untuk menentukan karyawan yang diedit
$idEdit = null;

if ($aksi === 'edit') {
    $idInput = $_POST['id'] ?? '';

    // Pastikan ID berupa bilangan positif
    if (
        !is_string($idInput) ||
        !ctype_digit($idInput) ||
        (int) $idInput < 1
    ) {
        kembaliDenganPesan('ID karyawan tidak valid.');
    }

    $idEdit = (int) $idInput;
}


// Validasi field 
if ($nama === '' || $jabatan === '' || $status === '') {
    kembaliDenganPesan(
        'Nama, jabatan, dan status pernikahan wajib diisi.'
    );
}

// Whitelist jabatan yang 
$daftarJabatan = [
    'Manajer',
    'SuperVisor',
    'Staff',
    'Admint',
    'HRD'
];

// Validasi pilihan jabatan
if (!in_array($jabatan, $daftarJabatan, true)) {
    kembaliDenganPesan('Jabatan tidak valid.');
}

// Validasi pilihan status pernikahan
if (!in_array($status, ['Menikah', 'Lajang'], true)) {
    kembaliDenganPesan('Status pernikahan tidak valid.');
}

// Hitung panjang karakter teks
function panjangTeks(string $teks): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($teks, 'UTF-8')
        : strlen($teks);
}

// Batasi panjang nama dan jabatan 
if (
    panjangTeks($nama) > 100 ||
    panjangTeks($jabatan) > 100
) {
    kembaliDenganPesan(
        'Nama dan jabatan maksimal 100 karakter.'
    );
}

// Atur nama pasangan 
if ($status === 'Menikah') {
    if ($namaPasangan === '') {
        kembaliDenganPesan(
            'Nama pasangan wajib diisi jika status Menikah.'
        );
    }

    if (panjangTeks($namaPasangan) > 100) {
        kembaliDenganPesan(
            'Nama pasangan maksimal 100 karakter.'
        );
    }

} else {
    $namaPasangan = null;
}


try {
    if ($aksi === 'edit') {
        // Pastikan karyawan yang dipilih masih ada.
        $cekKaryawan = $pdo->prepare(
            "SELECT id FROM karyawan WHERE id = :id"
        );

        $cekKaryawan->bindValue(
            ':id',
            $idEdit,
            PDO::PARAM_INT
        );

        $cekKaryawan->execute();

        if ($cekKaryawan->fetchColumn() === false) {
            kembaliDenganPesan(
                'Data karyawan tidak ditemukan atau sudah dihapus.'
            );
        }

        // Perbarui data karyawan 
        $query = $pdo->prepare(
            "UPDATE karyawan
             SET nama = :nama,
                 jabatan = :jabatan,
                 status_pernikahan = :status,
                 nama_pasangan = :pasangan
             WHERE id = :id"
        );

        $query->bindValue(':id', $idEdit, PDO::PARAM_INT);
    } else {
        // Tambahkan karyawan baru.
        $query = $pdo->prepare(
            "INSERT INTO karyawan
                (nama, jabatan, status_pernikahan, nama_pasangan)
             VALUES
                (:nama, :jabatan, :status, :pasangan)"
        );
    }

    // Parameter digunakan oleh INSERT maupun UPDATE
    $query->bindValue(':nama', $nama, PDO::PARAM_STR);
    $query->bindValue(':jabatan', $jabatan, PDO::PARAM_STR);
    $query->bindValue(':status', $status, PDO::PARAM_STR);

    if ($namaPasangan === null) {
        $query->bindValue(
            ':pasangan',
            null,
            PDO::PARAM_NULL
        );
    } else {
        $query->bindValue(
            ':pasangan',
            $namaPasangan,
            PDO::PARAM_STR
        );
    }

    // Jalankan query yang sesuai dengan aksi
    
    $query->execute();

    if ($aksi === 'edit') {
        catatLog(
            $pdo,
            'mengupdate',
            $idEdit,
            $nama,
            $jabatan,
            $status,
            $namaPasangan
        );
    } else {
        catatLog(
            $pdo,
            'menambah',
            (int) $pdo->lastInsertId(),
            $nama,
            $jabatan,
            $status,
            $namaPasangan
        );
    }

    if ($aksi === 'edit') {
        $_SESSION['pesan_sukses'] =
            'Data karyawan berhasil diperbarui!';
    } else {
        $_SESSION['pesan_sukses'] =
            'Data karyawan berhasil ditambahkan!';
    }


    // menyiapkan token baru untuk halaman berikutnya
    unset($_SESSION['csrf_token']);

    // Kembali ke halaman utama
    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    error_log(
        'Gagal menyimpan data karyawan: ' . $e->getMessage()
    );

    if ($aksi === 'edit') {
        kembaliDenganPesan(
            'Data karyawan gagal diperbarui. Silakan coba lagi.'
        );
    }

    kembaliDenganPesan(
        'Data karyawan gagal disimpan. Silakan coba lagi.'
    );
}
