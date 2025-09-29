<section id="organizations" class="team section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Profil Pemerintahan</h2>
      {{-- <p>Tim Hebat Kami</p> --}}
    </div>

    <div class="container">
      <div class="org-chart">
        {!! $organizationTreeHtml !!}
      </div>
    </div>
  </section>


  <style> 
.team .section-title {
    margin-bottom: 40px; /* Memberi ruang lebih di bawah judul */
}

.org-chart {
    overflow-x: auto; /* Memungkinkan scroll horizontal pada layar kecil */
    padding-bottom: 20px; /* Ruang untuk scrollbar jika muncul */
    text-align: center; /* Menengahkan seluruh bagan jika memungkinkan */
}

.org-chart ul {
    padding-top: 20px;
    position: relative;
    list-style: none;
    margin: 0 auto; /* Penting untuk menengahkan UL utama */
    display: flex; /* Menggunakan flexbox untuk penataan horizontal */
    justify-content: center; /* Menengahkan item secara horizontal */
    flex-wrap: nowrap; /* Mencegah wrap pada item tingkat atas */
    min-width: fit-content; /* Memastikan ul tidak menyusut terlalu kecil */
}

.org-chart ul::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    border-left: 1px solid #d0d0d0; /* Warna garis konektor */
    height: 20px;
    transform: translateX(-50%);
}

.org-chart li {
    position: relative;
    padding: 0 12px;
    text-align: center;
    vertical-align: top;
    flex-shrink: 0; /* Mencegah item menyusut */
    margin: 0 5px; /* Memberi sedikit jarak antar kartu di level yang sama */
}

/* Garis konektor horizontal antar saudara */
.org-chart li::before,
.org-chart li::after {
    content: '';
    position: absolute;
    top: 0;
    border-top: 1px solid #d0d0d0;
    width: 50%;
    height: 20px;
}

.org-chart li::before {
    left: 0;
    border-right: 1px solid #d0d0d0;
}

.org-chart li::after {
    right: 0;
    border-left: 1px solid #d0d0d0;
}

/* Hapus garis untuk elemen tunggal atau tepi */
.org-chart li:only-child::before,
.org-chart li:only-child::after {
    display: none;
}

.org-chart li:first-child::before {
    border: none;
}

.org-chart li:last-child::after {
    border: none;
}

/* Garis vertikal dari induk ke anak */
.org-chart li ul {
    margin-top: 20px; /* Jarak vertikal ke anak */
    display: flex; /* Menggunakan flexbox untuk anak-anak */
    justify-content: center; /* Menengahkan anak-anak */
    flex-wrap: nowrap; /* Mencegah wrap pada anak-anak */
    position: relative; /* Untuk garis vertikal dari induk */
    padding-top: 20px; /* Ruang untuk garis vertikal */
}

.org-chart li ul::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    border-left: 1px solid #d0d0d0;
    height: 20px;
    transform: translateX(-50%);
}

.member-card {
    display: inline-block;
    background: #ffffff;
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 10px; /* Sedikit lebih bulat */
    width: 160px; /* Sedikit lebih lebar untuk konten */
    min-height: 150px; /* Tinggi minimum untuk konsistensi */
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); /* Bayangan lebih menonjol */
    transition: all 0.3s ease; /* Transisi lebih halus */
    margin: 0 auto; /* Menengahkan kartu di dalam li */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.member-card:hover {
    transform: translateY(-5px); /* Efek hover lebih jelas */
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15); /* Bayangan lebih kuat saat hover */
}

.member-card img {
    width: 70px; /* Ukuran gambar sedikit lebih besar */
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px; /* Jarak lebih ke teks */
    border: 3px solid var(--accent-color); /* Border warna tema */
    box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.8); /* Border putih di luar border warna tema */
}

.member-card .name {
    font-size: 15px; /* Ukuran font sedikit lebih besar */
    font-weight: 700; /* Lebih tebal */
    color: #333;
    margin: 0;
    line-height: 1.2;
}

.member-card .title {
    font-size: 13px; /* Ukuran font sedikit lebih besar */
    color: #555; /* Warna lebih gelap */
    margin: 4px 0 10px 0; /* Jarak lebih */
    line-height: 1.3;
}

.member-card .social {
    margin-top: auto; /* Mendorong ikon sosial ke bawah kartu */
}

.member-card .social a {
    font-size: 16px; /* Ukuran ikon lebih besar */
    margin: 0 6px; /* Jarak antar ikon */
    color: #666;
    transition: color 0.3s;
}

.member-card .social a:hover {
    color: var(--accent-color); /* Warna hover sesuai tema */
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .org-chart li {
        padding: 0 8px; /* Kurangi padding antar kartu */
        margin: 0 3px;
    }
    .member-card {
        width: 130px; /* Sesuaikan lebar kartu untuk tablet */
        padding: 10px;
        min-height: 140px;
    }
    .member-card img {
        width: 50px;
        height: 50px;
    }
    .member-card .name {
        font-size: 13px;
    }
    .member-card .title {
        font-size: 11px;
    }
    .member-card .social a {
        font-size: 14px;
        margin: 0 3px;
    }
}

@media (max-width: 768px) {
    .org-chart {
        overflow-x: auto; /* Pastikan scroll horizontal aktif */
        padding-bottom: 20px;
    }

    .org-chart ul {
        display: inline-flex; /* Menggunakan inline-flex untuk memungkinkan scroll */
        justify-content: flex-start; /* Mulai dari kiri */
        flex-wrap: nowrap; /* Penting untuk scroll horizontal */
        width: fit-content; /* Memastikan lebar sesuai konten */
    }

    .org-chart li {
        flex-shrink: 0; /* Memastikan item tidak menyusut */
        padding: 0 6px;
        margin: 0 2px;
    }

    .member-card {
        width: 120px; /* Lebih kecil untuk mobile */
        padding: 8px;
        min-height: 130px;
    }
    .member-card img {
        width: 45px;
        height: 45px;
    }
    .member-card .name {
        font-size: 12px;
    }
    .member-card .title {
        font-size: 10px;
    }
    .member-card .social a {
        font-size: 12px;
        margin: 0 2px;
    }
}

@media (max-width: 576px) {
    .member-card {
        width: 100px; /* Lebih kecil lagi untuk layar sangat kecil */
        min-height: 110px;
    }
    .member-card img {
        width: 40px;
        height: 40px;
    }
    .member-card .name {
        font-size: 11px;
    }
    .member-card .title {
        font-size: 9px;
    }
    .member-card .social a {
        font-size: 10px;
    }
}

</style>

