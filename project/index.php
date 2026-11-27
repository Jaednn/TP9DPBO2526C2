<?php
// Entry point: validasi tipe input request dan delegasikan ke modul aktif

require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';

require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

// Ambil input teks POST; nilai hilang atau non-string (mis. array) menjadi string kosong
function ambilTeksPost(string $key): string {
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }
    return $_POST[$key];
}

// Validasi bilangan bulat digit murni sebelum cast agar string non-angka tidak diam-diam menjadi 0
function ambilIntPost(string $key, bool $harusPositif = false): ?int {
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return null;
    }
    $trimmed = trim($_POST[$key]);
    if ($trimmed === '' || !ctype_digit($trimmed)) {
        return null;
    }
    $val = (int)$trimmed;
    if ($harusPositif && $val <= 0) {
        return null;
    }
    return $val;
}

// Tolak nilai modul tidak dikenal atau berbentuk array sebelum memproses request
if (isset($_GET['modul'])) {
    if (!is_string($_GET['modul']) || !in_array($_GET['modul'], ['kandidat', 'lowongan'], true)) {
        http_response_code(404);
        echo "404 - Modul tidak ditemukan.";
        exit();
    }
    $modul = $_GET['modul'];
} else {
    $modul = 'kandidat';
}

// Kredensial database — sesuai DB.php
$host = 'localhost';
$dbName = 'mvp_kandidat_db';
$user = 'root';
$pass = '';

$screen = (isset($_GET['screen']) && is_string($_GET['screen'])) ? $_GET['screen'] : 'list';
$action = (isset($_POST['action']) && is_string($_POST['action'])) ? $_POST['action'] : '';

if ($modul === 'lowongan') {
    // --- Modul Lowongan ---
    $model = new TabelLowongan($host, $dbName, $user, $pass);
    $view = new ViewLowongan();
    $presenter = new PresenterLowongan($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($action === 'tambah') {
            $kuota = ambilIntPost('kuota');
            if ($kuota !== null) {
                $presenter->tambahLowongan(
                    ambilTeksPost('judul'),
                    ambilTeksPost('departemen'),
                    ambilTeksPost('lokasi'),
                    $kuota,
                    ambilTeksPost('tanggalTutup'),
                    ambilTeksPost('status')
                );
            }
        } elseif ($action === 'ubah') {
            $id = ambilIntPost('id', true);
            $kuota = ambilIntPost('kuota');
            if ($id !== null && $kuota !== null) {
                $presenter->ubahLowongan(
                    $id,
                    ambilTeksPost('judul'),
                    ambilTeksPost('departemen'),
                    ambilTeksPost('lokasi'),
                    $kuota,
                    ambilTeksPost('tanggalTutup'),
                    ambilTeksPost('status')
                );
            }
        } elseif ($action === 'hapus') {
            $id = ambilIntPost('id', true);
            if ($id !== null) {
                $presenter->hapusLowongan($id);
            }
        }

        // Redirect agar refresh tidak mengirim ulang POST
        header("Location: index.php?modul=lowongan");
        exit();
    } else {
        if ($screen === 'add') {
            echo $presenter->tampilkanFormLowongan();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            $editId = is_string($_GET['id']) ? (int)$_GET['id'] : 0;
            echo $presenter->tampilkanFormLowongan($editId);
        } else {
            echo $presenter->tampilkanLowongan();
        }
    }
} else {
    // --- Modul Kandidat (default) ---
    $model = new TabelKandidat($host, $dbName, $user, $pass);
    $view = new ViewKandidat();
    $presenter = new PresenterKandidat($model, $view);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($action === 'tambah') {
            $skorTes = ambilIntPost('skorTes');
            $pengalaman = ambilIntPost('pengalamanTahun');
            if ($skorTes !== null && $pengalaman !== null) {
                $presenter->tambahKandidat(
                    ambilTeksPost('nama'),
                    ambilTeksPost('posisi'),
                    ambilTeksPost('domisili'),
                    $skorTes,
                    $pengalaman
                );
            }
        } elseif ($action === 'ubah') {
            $id = ambilIntPost('id', true);
            $skorTes = ambilIntPost('skorTes');
            $pengalaman = ambilIntPost('pengalamanTahun');
            if ($id !== null && $skorTes !== null && $pengalaman !== null) {
                $presenter->ubahKandidat(
                    $id,
                    ambilTeksPost('nama'),
                    ambilTeksPost('posisi'),
                    ambilTeksPost('domisili'),
                    $skorTes,
                    $pengalaman
                );
            }
        } elseif ($action === 'hapus') {
            $id = ambilIntPost('id', true);
            if ($id !== null) {
                $presenter->hapusKandidat($id);
            }
        }

        // Redirect PRG agar tidak terjadi resubmit saat refresh
        header("Location: index.php");
        exit();
    } else {
        if ($screen === 'add') {
            echo $presenter->tampilkanFormKandidat();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            $editId = is_string($_GET['id']) ? (int)$_GET['id'] : 0;
            echo $presenter->tampilkanFormKandidat($editId);
        } else {
            echo $presenter->tampilkanKandidat();
        }
    }
}
?>
