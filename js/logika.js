/* js/logika.js - Versi Full Backend */

let kodeSudahValid = false;
let sedangMenggosok = false;
let sudahDigosok = false;
let kodeAktif = ""; 

// 1. Cek Voucher via AJAX
async function cekVoucher() {
    const inputUser = document.getElementById("inputVoucher").value;
    const pesan = document.getElementById("pesanStatus");
    const tombol = document.querySelector(".tombol-submit");

    if(!inputUser) return alert("Kode tidak boleh kosong");

    tombol.innerText = "Loading..."; // Efek loading

    // Kirim data ke api.php
    let formData = new FormData();
    formData.append('kode', inputUser);

    try {
        let response = await fetch('api.php?action=cek_voucher', {
            method: 'POST',
            body: formData
        });
        let result = await response.json();

        if (result.status === 'sukses') {
            kodeSudahValid = true;
            kodeAktif = inputUser; // Simpan kode
            
            document.querySelector(".grid-angpao").classList.add("aktif");
            document.getElementById("formVoucher").style.display = "none";
            pesan.style.color = "green";
            pesan.innerText = "Kode Diterima! Silakan pilih angpao.";
        } else {
            pesan.style.color = "red";
            pesan.innerText = result.pesan;
        }
    } catch (error) {
        alert("Terjadi kesalahan sistem!");
        console.error(error);
    }
    
    tombol.innerText = "MULAI"; // Balikin tombol
}

// 2. Buka Angpao & Minta Hadiah ke Server
async function bukaAngpao(nomor) {
    if (!kodeSudahValid) {
        alert("Masukkan kode voucher terlebih dahulu!");
        return;
    }

    // Request Hadiah ke Server (Gacha Real Time)
    let formData = new FormData();
    formData.append('kode', kodeAktif);

    try {
        let response = await fetch('api.php?action=main', {
            method: 'POST',
            body: formData
        });
        let result = await response.json();

        if (result.status === 'sukses') {
            // Tampilkan Modal
            const modal = document.getElementById("modalScratch");
            modal.style.display = "flex";

            // Isi Data Hadiah dari Server
            document.getElementById("namaHadiah").innerText = result.hadiah;
            document.getElementById("ketHadiah").innerText = result.keterangan;
            
            // Simpan link WA yang sudah digenerate server
            // Kita pakai nomor dummy dulu nanti bisa diganti di Admin
            const nomorAdmin = "628123456789"; 
            const linkWA = `https://wa.me/${nomorAdmin}?text=${encodeURIComponent(result.pesan_wa)}`;
            document.getElementById("waLinkData").value = linkWA;

            // Setup Tampilan
            document.getElementById("tombolKlaim").style.display = "none";
            document.getElementById("infoGosok").style.display = "block";
            sudahDigosok = false;

            // Jalankan Kanvas
            siapkanKanvas();
        } else {
            alert(result.pesan);
            location.reload(); // Reload jika error (misal kode udah dipake di tab lain)
        }

    } catch (error) {
        alert("Gagal mengambil data hadiah");
    }
}

// 3. Kanvas Gosok (Sama seperti sebelumnya)
function siapkanKanvas() {
    const canvas = document.getElementById("kanvasGosok");
    const ctx = canvas.getContext("2d");
    const wadah = document.getElementById("wadahGosok");

    canvas.width = wadah.offsetWidth;
    canvas.height = wadah.offsetHeight;

    ctx.globalCompositeOperation = "source-over";
    ctx.fillStyle = "#C0C0C0";
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.font = "20px Arial";
    ctx.fillStyle = "#666";
    ctx.textAlign = "center";
    ctx.fillText("GOSOK DI SINI", canvas.width / 2, canvas.height / 2 + 8);

    function hapus(x, y) {
        ctx.globalCompositeOperation = "destination-out"; 
        ctx.beginPath();
        ctx.arc(x, y, 15, 0, Math.PI * 2);
        ctx.fill();

        if (!sudahDigosok) {
            sudahDigosok = true;
            setTimeout(() => {
                document.getElementById("tombolKlaim").style.display = "block";
                document.getElementById("infoGosok").style.display = "none";
            }, 500);
        }
    }

    canvas.onmousedown = () => { sedangMenggosok = true; };
    canvas.onmouseup = () => { sedangMenggosok = false; };
    canvas.onmousemove = (e) => {
        if (sedangMenggosok) {
            const rect = canvas.getBoundingClientRect();
            hapus(e.clientX - rect.left, e.clientY - rect.top);
        }
    };
    
    // Touch support
    canvas.ontouchstart = (e) => { sedangMenggosok = true; e.preventDefault(); };
    canvas.ontouchend = () => { sedangMenggosok = false; };
    canvas.ontouchmove = (e) => {
        if (sedangMenggosok) {
            e.preventDefault();
            const rect = canvas.getBoundingClientRect();
            const t = e.touches[0];
            hapus(t.clientX - rect.left, t.clientY - rect.top);
        }
    };
}

function klaimHadiah() {
    const link = document.getElementById("waLinkData").value;
    window.open(link, "_blank");
}