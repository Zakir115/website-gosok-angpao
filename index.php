<?php
include 'koneksi.php';
$setting = ambilPengaturan($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $setting['judul_web'] ?></title> <!-- Judul dari DB -->
    <link rel="stylesheet" href="css/gaya.css">
    <style>
        /* Override CSS dengan Data Database */
        body { background-color: <?= $setting['warna_bg'] ?> !important; }
        .tombol-submit, .tombol-klaim { background-color: <?= $setting['warna_tombol'] ?> !important; }
        .judul { color: <?= $setting['warna_tombol'] ?> !important; }
    </style>
</head>
<body>

    <div class="wadah-utama">
        <h1 class="judul"><?= $setting['judul_web'] ?></h1> <!-- Judul dari DB -->
        <p class="sub-judul" id="pesanStatus">Masukkan kode voucher Anda</p>

        <!-- Grid Angpao -->
        <div class="grid-angpao">
            <!-- Loop 9 kali biar kodenya pendek -->
            <?php for($i=1; $i<=9; $i++): ?>
                <div class="kartu-angpao" onclick="bukaAngpao(<?= $i ?>)">
                    <span class="label-angpao">福</span>
                </div>
            <?php endfor; ?>
        </div>

        <!-- Form Input -->
        <div class="area-input" id="formVoucher">
            <input type="text" id="inputVoucher" class="input-kode" placeholder="Kode Voucher">
            <button class="tombol-submit" onclick="cekVoucher()">MULAI</button>
        </div>
    </div>

    <!-- Modal Popup -->
    <div class="modal-overlay" id="modalScratch">
        <div class="modal-konten">
            <h2>GOSOK & MENANG!</h2>
            
            <div class="wadah-gosok" id="wadahGosok">
                <div class="lapisan-hadiah">
                    <span id="labelHadiahKecil">Hadiah Anda:</span>
                    <!-- Data ini nanti diisi JS setelah request ke API -->
                    <span class="teks-hadiah" id="namaHadiah">...</span>
                    <small id="ketHadiah" style="font-size:10px; color:#555;">...</small>
                </div>
                <canvas id="kanvasGosok"></canvas>
            </div>

            <p style="font-size: 12px; color: #777; margin-top:5px;" id="infoGosok">Gosok area abu-abu di atas</p>

            <button class="tombol-klaim" id="tombolKlaim" onclick="klaimHadiah()">
                KLAIM HADIAH KE WA 
            </button>
            <!-- Hidden input untuk simpan pesan WA -->
            <input type="hidden" id="waLinkData">
        </div>
    </div>

    <script src="js/logika.js"></script>
</body>
</html>