<?php
header('Content-Type: application/json');
include 'koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- ACTION 1: CEK VOUCHER ---
if ($action == 'cek_voucher') {
    $kode = isset($_POST['kode']) ? mysqli_real_escape_string($koneksi, $_POST['kode']) : '';
    
    // Cek di database
    $query = mysqli_query($koneksi, "SELECT * FROM voucher WHERE kode = '$kode'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if ($data['status'] == 'sudah') {
            echo json_encode(['status' => 'error', 'pesan' => 'Kode ini sudah terpakai!']);
        } else {
            echo json_encode(['status' => 'sukses', 'pesan' => 'Kode valid!']);
        }
    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Kode tidak ditemukan!']);
    }
}

// --- ACTION 2: MAIN GAME (DAPATKAN HADIAH) ---
if ($action == 'main') {
    $kode = isset($_POST['kode']) ? mysqli_real_escape_string($koneksi, $_POST['kode']) : '';

    // Validasi lagi biar aman
    $cek = mysqli_query($koneksi, "SELECT * FROM voucher WHERE kode = '$kode' AND status = 'belum'");
    if (mysqli_num_rows($cek) == 0) {
        echo json_encode(['status' => 'error', 'pesan' => 'Voucher tidak valid']);
        exit;
    }

    // LOGIKA PROBABILITAS (GACHA)
    // Ambil semua hadiah yang stoknya > 0
    $hadiah_list = mysqli_query($koneksi, "SELECT * FROM hadiah WHERE stok > 0");
    $pool = [];
    
    while ($row = mysqli_fetch_assoc($hadiah_list)) {
        // Masukkan ID hadiah ke dalam pool sebanyak probabilitasnya
        // Contoh: Zonk (prob 70) -> dimasukkan 70 kali ke dalam array
        for ($i = 0; $i < $row['probabilitas']; $i++) {
            $pool[] = $row;
        }
    }

    // Jika pool kosong (stok habis semua), default ke Zonk atau Error
    if (empty($pool)) {
        echo json_encode(['status' => 'sukses', 'hadiah' => 'Stok Habis', 'keterangan' => 'Hubungi Admin']);
        exit;
    }

    // Acak array dan ambil 1 pemenang
    $pemenang = $pool[array_rand($pool)];

    // UPDATE DATABASE
    // 1. Kurangi stok hadiah
    mysqli_query($koneksi, "UPDATE hadiah SET stok = stok - 1 WHERE id = " . $pemenang['id']);
    
    // 2. Tandai voucher sudah dipakai & simpan hadiahnya
    $hadiah_nama = $pemenang['nama_hadiah'];
    mysqli_query($koneksi, "UPDATE voucher SET status = 'sudah', hadiah_didapat = '$hadiah_nama', tanggal_klaim = NOW() WHERE kode = '$kode'");

    // Ambil format pesan WA dari setting
    $set = ambilPengaturan($koneksi);
    $pesanWA = $set['teks_whatsapp'];
    // Replace placeholder
    $pesanWA = str_replace('{hadiah}', $hadiah_nama, $pesanWA);
    $pesanWA = str_replace('{kode}', $kode, $pesanWA);

    echo json_encode([
        'status' => 'sukses',
        'hadiah' => $pemenang['nama_hadiah'],
        'keterangan' => $pemenang['keterangan'],
        'pesan_wa' => $pesanWA
    ]);
}
?>