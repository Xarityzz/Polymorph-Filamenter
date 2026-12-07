<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polymorph Filamenter — Sistem Daur Ulang Botol PET Berbasis IoT</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="home-page">
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-mark">
                <img src="{{ asset('assets/images/logo-polymorph.png') }}" alt="Logo Polymorph Filamenter" class="brand-logo">
                <span class="brand-divider"></span>
                <img src="{{ asset('assets/images/logo-iwill.png') }}" alt="Logo I will" class="brand-logo-partner">
            </a>

            <nav class="nav-pill" id="mainNav">
                <a href="{{ route('home') }}" class="nav-link active">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('monitoring') }}" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    <span>Monitoring Sensor</span>
                </a>
                <a href="{{ route('efisiensi') }}" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    <span>Efisiensi Biaya</span>
                </a>
            </nav>

            <a href="{{ route('monitoring') }}" class="header-cta">Live Telemetri</a>
            <button type="button" class="mobile-toggle" id="mobileMenuBtn">Menu</button>
        </div>
    </header>

    <main class="site-main">
        <section class="hero-luxury-gradient" id="heroSection">
            <canvas id="particleCanvas" class="particle-canvas"></canvas>

            <div class="container hero-content-layer">
                <div class="hero-top-meta">
                    <span class="meta-tag-glass">Inovasi Manufaktur Berkelanjutan</span>
                </div>

                <div class="hero-product-stage">
                    <img src="{{ asset('assets/images/polymorph-filamenter.png') }}" alt="Mesin Polymorph Filamenter" class="hero-product-image">
                </div>

                <h1 class="hero-editorial-headline">
                    Mengubah limbah botol PET menjadi <em>filamen cetak 3D presisi.</em>
                </h1>

                <div class="hero-glass-dock">
                    <p class="hero-lead">
                        Mesin pultrusi terintegrasi Internet of Things yang memantau suhu termokopel ganda, daya listrik siklus, dan efisiensi biaya produksi secara waktu nyata.
                    </p>

                    <div class="dock-specs">
                        <span>Standar Filamen: <span class="mono">1,75 ± 0,05 mm</span></span>
                        <span>Kapasitas: <span class="mono">15 m/jam</span></span>
                    </div>

                    <a href="{{ route('monitoring') }}" class="btn-primary">Buka Dashboard Sensor</a>
                </div>
            </div>
        </section>

        <section id="latar-belakang" class="section-block">
            <div class="container">
                <div class="background-split">
                    <div class="background-copy">
                        <p class="section-kicker">Latar Belakang</p>
                        <h2 class="section-title">Dari Limbah Botol PET Menjadi Bahan Baku Presisi</h2>
                        <div class="background-paragraphs">
                            <p>
                                Tingginya konsumsi kemasan minuman sekali pakai memicu penumpukan limbah botol plastik berbahan <em>Polyethylene Terephthalate</em> (PET) yang sulit terurai secara alami. Sebagian besar limbah ini berakhir di tempat pembuangan akhir karena proses daur ulang industri konvensional membutuhkan rantai distribusi panjang serta konsumsi energi pelelehan ulang yang besar.
                            </p>
                            <p>
                                Di sisi lain, kebutuhan filamen cetak 3D terus meningkat seiring meluasnya pemanfaatan teknologi purwarupa di bidang pendidikan dan manufaktur skala kecil. <strong>Polymorph Filamenter</strong> hadir menjembatani kedua tantangan tersebut dengan mengonversi botol PET bekas secara langsung menjadi filamen cetak 3D berdiameter presisi melalui mekanisme pultrusi hemat daya yang terpantau sensor secara waktu nyata.
                            </p>
                        </div>
                    </div>

                    <figure class="background-media">
                        <img src="{{ asset('assets/images/sampah-pet.jpg') }}" alt="Tumpukan limbah botol plastik PET" class="background-photo">
                        <figcaption class="background-caption">
                            Limbah botol plastik PET sekali pakai sebagai bahan baku utama proses ekstrusi pultrusi.
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section id="sudut-pandang" class="section-block">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Anatomi Perangkat Keras</p>
                        <h2 class="section-title">Sudut Pandang Mesin</h2>
                    </div>
                    <p class="section-desc">
                        Tinjau detail konstruksi rangka aluminium extrusion, jalur pemanas heatblock, dan mekanisme penggulung dari lima sisi orientasi.
                    </p>
                </div>

                <div class="angle-viewer-card">
                    <div class="angle-stage-wrap">
                        <button type="button" class="angle-nav-btn" id="prevAngleBtn" aria-label="Sudut sebelumnya">&larr;</button>
                        <div class="angle-stage-media">
                            <img src="{{ asset('assets/images/view-depan.png') }}" alt="Tampak Depan Polymorph Filamenter" id="activeAngleImg" class="angle-main-img">
                        </div>
                        <button type="button" class="angle-nav-btn" id="nextAngleBtn" aria-label="Sudut berikutnya">&rarr;</button>
                    </div>

                    <div class="angle-stage-info">
                        <div>
                            <span class="step-number" id="activeAngleBadge">01 / TAMPAK DEPAN</span>
                            <h3 class="card-title" id="activeAngleTitle">Panel Kontrol &amp; Antarmuka Operasional</h3>
                        </div>
                        <p class="card-text angle-stage-desc" id="activeAngleDesc">
                            Menampilkan modul pengendali suhu digital, sakelar daya utama, serta indikator status pemanasan heatblock secara langsung di sisi operator.
                        </p>
                    </div>
                </div>

                <div class="angle-selector-grid" id="angleSelectorGrid">
                    <button type="button" class="angle-thumb-btn active" data-angle="depan">
                        <div class="angle-thumb-box">
                            <img src="{{ asset('assets/images/view-depan.png') }}" alt="Tampak Depan">
                        </div>
                        <span class="angle-thumb-code">01 / DEPAN</span>
                        <span class="angle-thumb-name">Tampak Depan</span>
                    </button>

                    <button type="button" class="angle-thumb-btn" data-angle="atas">
                        <div class="angle-thumb-box">
                            <img src="{{ asset('assets/images/view-atas.png') }}" alt="Tampak Atas">
                        </div>
                        <span class="angle-thumb-code">02 / ATAS</span>
                        <span class="angle-thumb-name">Tampak Atas</span>
                    </button>

                    <button type="button" class="angle-thumb-btn" data-angle="kanan">
                        <div class="angle-thumb-box">
                            <img src="{{ asset('assets/images/view-kanan.png') }}" alt="Tampak Kanan">
                        </div>
                        <span class="angle-thumb-code">03 / KANAN</span>
                        <span class="angle-thumb-name">Tampak Kanan</span>
                    </button>

                    <button type="button" class="angle-thumb-btn" data-angle="kiri">
                        <div class="angle-thumb-box">
                            <img src="{{ asset('assets/images/view-kiri.png') }}" alt="Tampak Kiri">
                        </div>
                        <span class="angle-thumb-code">04 / KIRI</span>
                        <span class="angle-thumb-name">Tampak Kiri</span>
                    </button>

                    <button type="button" class="angle-thumb-btn" data-angle="belakang">
                        <div class="angle-thumb-box">
                            <img src="{{ asset('assets/images/view-belakang.png') }}" alt="Tampak Belakang">
                        </div>
                        <span class="angle-thumb-code">05 / BELAKANG</span>
                        <span class="angle-thumb-name">Tampak Belakang</span>
                    </button>
                </div>
            </div>
        </section>

        <section id="alur-kerja" class="section-block">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Prinsip Kerja Pultrusi &amp; Telemetri</p>
                        <h2 class="section-title">Alur Kerja Mesin Polymorph Filamenter</h2>
                    </div>
                    <p class="section-desc">
                        Rangkaian proses konversi botol plastik PET menjadi filamen siap pakai yang terintegrasi dengan pencatatan energi otomatis.
                    </p>
                </div>

                <article class="workflow-article">
                    <p>
                        Proses produksi pada <strong>Polymorph Filamenter</strong> diawali dengan pengumpulan botol plastik bekas berbahan PET (<em>Bottle Scrap</em>) yang telah dibersihkan dari label dan sisa cairan. Botol tersebut kemudian dipotong secara melingkar menggunakan pemotong presisi untuk menghasilkan pita plastik kontinu dengan lebar seragam <strong>1 cm</strong> (<em>Strip Cutting</em>). Pita PET ini selanjutnya ditarik menuju blok pemanas (<em>Heatblock</em>) yang dijaga stabil pada suhu kerja sekitar <strong>210°C</strong>—dan dapat disesuaikan menurut ketebalan jenis botol—agar material melunak secara merata tanpa merusak struktur rantai polimernya.
                    </p>
                    <p>
                        Dalam kondisi plastis, strip melewati dua tahap pembentukan bertingkat (<em>Deforming Process</em>), yakni lubang pemandu awal berdiameter <strong>2 mm</strong> untuk melipat pita menjadi silinder padat, lalu diteruskan ke lubang <em>nozzle</em> akhir berdiameter <strong>1,75 mm</strong> guna memastikan presisi dimensi. Filamen yang telah terbentuk dan mendingin di udara terbuka (<em>Filament Result</em>) ditarik sekaligus digulung secara otomatis oleh motor penggerak pada kecepatan putar konstan <strong>25 RPM</strong> (<em>Roll Filament</em>).
                    </p>
                    <p>
                        Sepanjang siklus produksi berlangsung, sistem instrumentasi menjalankan pencatatan parameter kelistrikan (<em>Data Logging</em>) meliputi daya (Watt), arus (Ampere), dan tegangan (Volt) secara waktu nyata. Seluruh log telemetri ini menjadi dasar pada tahap akhir (<em>Final Result</em>) untuk mengevaluasi konsistensi kualitas fisik filamen sekaligus menghitung efisiensi biaya produksi per meter dibandingkan filamen komersial.
                    </p>
                </article>

                <figure class="workflow-diagram-card">
                    <div class="workflow-diagram" role="img" aria-label="Diagram alur kerja 8 tahap Polymorph Filamenter dari Bottle Scrap hingga Final Result">
                        <div class="workflow-row">
                            <div class="wf-node wf-order-1">
                                <span class="wf-step">01</span>
                                <h3 class="wf-title">Bottle Scrap</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Pengumpulan botol plastik bekas</p>
                            </div>

                            <div class="wf-arrow arrow-right wf-order-2" aria-hidden="true">
                                <svg viewBox="0 0 36 16" fill="none"><line x1="0" y1="8" x2="29" y2="8" stroke="currentColor" stroke-width="1.6"/><polyline points="24,3 30,8 24,13" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>

                            <div class="wf-node wf-order-3">
                                <span class="wf-step">02</span>
                                <h3 class="wf-title">Strip Cutting</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Pemotongan botol menjadi strip selebar 1 cm</p>
                            </div>

                            <div class="wf-arrow arrow-right wf-order-4" aria-hidden="true">
                                <svg viewBox="0 0 36 16" fill="none"><line x1="0" y1="8" x2="29" y2="8" stroke="currentColor" stroke-width="1.6"/><polyline points="24,3 30,8 24,13" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>

                            <div class="wf-node wf-order-5">
                                <span class="wf-step">03</span>
                                <h3 class="wf-title">Heating Process</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Pemanasan menggunakan Heatblock pada suhu 210°C (menyesuaikan jenis botol).</p>
                            </div>

                            <div class="wf-arrow arrow-right wf-order-6" aria-hidden="true">
                                <svg viewBox="0 0 36 16" fill="none"><line x1="0" y1="8" x2="29" y2="8" stroke="currentColor" stroke-width="1.6"/><polyline points="24,3 30,8 24,13" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>

                            <div class="wf-node wf-order-7">
                                <span class="wf-step">04</span>
                                <h3 class="wf-title">Deforming Process</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Pembentukan melalui jalur nozzle 2 mm dan dilanjut ke nozzle 1,75 mm.</p>
                            </div>
                        </div>

                        <div class="workflow-turn-row">
                            <div class="wf-spacer"></div>
                            <div class="wf-spacer"></div>
                            <div class="wf-spacer"></div>
                            <div class="wf-spacer"></div>
                            <div class="wf-spacer"></div>
                            <div class="wf-spacer"></div>
                            <div class="wf-arrow arrow-down wf-order-8" aria-hidden="true">
                                <svg viewBox="0 0 16 36" fill="none"><line x1="8" y1="0" x2="8" y2="29" stroke="currentColor" stroke-width="1.6"/><polyline points="3,24 8,30 13,24" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>
                        </div>

                        <div class="workflow-row">
                            <div class="wf-node wf-node-highlight wf-order-15">
                                <span class="wf-step">08</span>
                                <h3 class="wf-title">Final Result</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Hasil Akhir, Evaluasi kualitas dan efisiensi filamen</p>
                            </div>

                            <div class="wf-arrow arrow-left wf-order-14" aria-hidden="true">
                                <svg viewBox="0 0 36 16" fill="none"><line x1="7" y1="8" x2="36" y2="8" stroke="currentColor" stroke-width="1.6"/><polyline points="12,3 6,8 12,13" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>

                            <div class="wf-node wf-order-13">
                                <span class="wf-step">07</span>
                                <h3 class="wf-title">Data Logging</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Pencatatan dan perhitungan hasil produksi (Watt, Ampere, Volt)</p>
                            </div>

                            <div class="wf-arrow arrow-left wf-order-12" aria-hidden="true">
                                <svg viewBox="0 0 36 16" fill="none"><line x1="7" y1="8" x2="36" y2="8" stroke="currentColor" stroke-width="1.6"/><polyline points="12,3 6,8 12,13" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>

                            <div class="wf-node wf-order-11">
                                <span class="wf-step">06</span>
                                <h3 class="wf-title">Roll Filament</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Penggulungan Filament dengan motor berkecepatan 25 RPM.</p>
                            </div>

                            <div class="wf-arrow arrow-left wf-order-10" aria-hidden="true">
                                <svg viewBox="0 0 36 16" fill="none"><line x1="7" y1="8" x2="36" y2="8" stroke="currentColor" stroke-width="1.6"/><polyline points="12,3 6,8 12,13" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                            </div>

                            <div class="wf-node wf-order-9">
                                <span class="wf-step">05</span>
                                <h3 class="wf-title">Filament Result</h3>
                                <div class="wf-divider"></div>
                                <p class="wf-desc">Menghasilkan filamen plastik.</p>
                            </div>
                        </div>
                    </div>

                    <figcaption class="workflow-caption">
                        Diagram alur kerja sistem pultrusi Polymorph Filamenter mulai dari persiapan bahan baku botol PET hingga evaluasi telemetri daya.
                    </figcaption>
                </figure>
            </div>
        </section>

        <section id="hasil-filamen" class="section-block">
            <div class="container">
                <div class="filament-showcase">
                    <figure class="filament-media">
                        <div class="filament-photo-wrap">
                            <img src="{{ asset('assets/images/hasil-filamen.png') }}" alt="Gulungan filamen cetak 3D hasil daur ulang botol PET" class="filament-photo">
                        </div>
                        <figcaption class="filament-caption">
                            Gulungan filamen PET daur ulang berdiameter 1,75 mm siap pakai untuk mesin cetak 3D FDM.
                        </figcaption>
                    </figure>

                    <div class="filament-copy">
                        <p class="section-kicker">Keluaran Material</p>
                        <h2 class="section-title">Hasil Filamen Cetak 3D Presisi</h2>
                        <div class="filament-paragraphs">
                            <p>
                                Melalui proses penarikan termal terkendali, pita botol PET terdeformasi menjadi untaian filamen berpenampang bulat pejal tanpa rongga udara. Diameter keluaran terjaga konsisten pada toleransi <strong>1,75 ± 0,05 mm</strong> sehingga dapat langsung diumpankan ke <em>extruder</em> printer 3D FDM standar tanpa risiko penyumbatan.
                            </p>
                            <p>
                                Karakteristik polimer PET daur ulang menghasilkan cetakan objek yang kuat, tahan benturan, serta memiliki daya rekat antar-lapisan yang stabil pada suhu cetak 235–250°C.
                            </p>
                        </div>

                        <div class="filament-metrics">
                            <div class="filament-metric-item">
                                <span class="filament-metric-label">Diameter Nominal</span>
                                <span class="filament-metric-val">1,75 mm</span>
                            </div>
                            <div class="filament-metric-item">
                                <span class="filament-metric-label">Material Polimer</span>
                                <span class="filament-metric-val">100% rPET</span>
                            </div>
                            <div class="filament-metric-item">
                                <span class="filament-metric-label">Suhu Cetak FDM</span>
                                <span class="filament-metric-val">235–250 °C</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="uji-cetak-3d" class="section-block">
            <div class="container">
                <div class="background-split">
                    <div class="background-copy">
                        <p class="section-kicker">Validasi Aplikasi</p>
                        <h2 class="section-title">Pengujian Langsung pada Mesin 3D Printer</h2>
                        <div class="background-paragraphs">
                            <p>
                                Untuk membuktikan kelayakan pakai di lapangan, filamen rPET hasil produksi diuji langsung menggunakan mesin <strong>3D printer FDM</strong> pada suhu <em>nozzle</em> 240°C dan suhu <em>bed</em> 75°C. Aliran material yang seragam membantu menjaga stabilitas ekstrusi sehingga lapisan cetakan terbentuk rapi tanpa putus maupun variasi ketebalan yang mencolok.
                            </p>
                            <p>
                                Pengujian ini memastikan bahwa filamen dari limbah botol plastik bekas tidak sekadar berbentuk gulungan, melainkan benar-benar fungsional untuk mencetak komponen purwarupa, dudukan sensor, maupun suku cadang ringan secara mandiri.
                            </p>
                        </div>
                    </div>

                    <figure class="background-media">
                        <img src="{{ asset('assets/images/mesin-3d-printer.png') }}" alt="Mesin 3D printer saat mencetak menggunakan filamen PET daur ulang" class="background-photo">
                        <figcaption class="background-caption">
                            Pengujian ekstrusi dan pencetakan lapisan objek pada mesin 3D printer menggunakan filamen PET daur ulang.
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Navigasi Fitur Utama</p>
                        <h2 class="section-title">Ekosistem Pemantauan &amp; Produksi</h2>
                    </div>
                    <p class="section-desc">
                        Akses langsung modul telemetri sensor perangkat keras dan kalkulasi efisiensi ekonomi produksi filamen PET.
                    </p>
                </div>

                <div class="grid-3">
                    <a href="{{ route('monitoring') }}" class="feature-nav-card">
                        <div>
                            <span class="step-number">01 / TELEMETRI</span>
                            <h3 class="card-title">Monitoring Sensor Real-Time</h3>
                            <p class="card-text">
                                Pantau pembacaan PZEM-004T (Volt, Ampere, Watt-hour siklus, kWh) melalui grafik interaktif serta gauge suhu ganda Thermocouple Tipe K2.
                            </p>
                        </div>
                        <span class="feature-arrow">Buka Monitoring Sensor &rarr;</span>
                    </a>

                    <a href="{{ route('efisiensi') }}" class="feature-nav-card">
                        <div>
                            <span class="step-number">02 / EKONOMI</span>
                            <h3 class="card-title">Kalkulator Efisiensi Rupiah</h3>
                            <p class="card-text">
                                Hitung selisih biaya konsumsi listrik PLN terhadap nilai jual filamen PET komersial yang dihasilkan dalam setiap jam operasi.
                            </p>
                        </div>
                        <span class="feature-arrow">Hitung Efisiensi Biaya &rarr;</span>
                    </a>

                    <a href="{{ route('home') }}#spesifikasi" class="feature-nav-card">
                        <div>
                            <span class="step-number">03 / ARSITEKTUR</span>
                            <h3 class="card-title">Spesifikasi Perangkat Keras</h3>
                            <p class="card-text">
                                Rincian parameter pemanasan heatblock, kapasitas ekstrusi pultrusi, serta integrasi sensor arus dan tegangan.
                            </p>
                        </div>
                        <span class="feature-arrow">Lihat Parameter Teknis &rarr;</span>
                    </a>
                </div>
            </div>
        </section>

        <section id="spesifikasi" class="section-block">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Spesifikasi Teknis</p>
                        <h2 class="section-title">Parameter Perangkat Keras</h2>
                    </div>
                </div>

                <div class="spec-table-wrap">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Parameter Sistem</th>
                                <th>Spesifikasi Teknis</th>
                                <th>Keterangan Operasional</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Diameter Filamen Keluaran</td>
                                <td class="mono-val">1,75 mm (± 0,05 mm)</td>
                                <td>Kompatibel dengan printer 3D FDM standar</td>
                            </tr>
                            <tr>
                                <td>Kapasitas Produksi</td>
                                <td class="mono-val">≥ 15 meter / jam</td>
                                <td>Setara ± 50 gram PET per jam (± 3,3 g/meter)</td>
                            </tr>
                            <tr>
                                <td>Rentang Suhu Nozzle</td>
                                <td class="mono-val">1 °C – 300 °C</td>
                                <td>Sensor ganda Thermocouple Tipe K2 + modul MAX6675</td>
                            </tr>
                            <tr>
                                <td>Catu Daya &amp; Konsumsi</td>
                                <td class="mono-val">220 V AC 50 Hz (≤ 200 W)</td>
                                <td>Pemantauan tegangan, arus, dan Wh siklus via PZEM-004T</td>
                            </tr>
                            <tr>
                                <td>Dimensi Unit Mesin</td>
                                <td class="mono-val">44 × 20 × 17 cm</td>
                                <td>Rangka aluminium extrusion dengan penggulung bermotor</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section id="tim-pengembang" class="section-block" style="border-bottom: none;">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Tim Pengembang</p>
                        <h2 class="section-title">Perancang &amp; Pengembang Sistem</h2>
                    </div>
                    <p class="section-desc">
                        Tim perancang perangkat keras, sistem tertanam, dan platform pemantauan IoT Polymorph Filamenter.
                    </p>
                </div>

                <div class="grid-4">
                    <article class="team-card">
                        <div class="team-photo-box">
                            <img src="{{ asset('assets/images/tim-dimas.png') }}" alt="Dimas Akhmad Nuragung" class="team-photo">
                        </div>
                        <div class="team-body">
                            <span class="team-nrp">152025063</span>
                            <h3 class="team-name">Dimas Akhmad Nuragung</h3>
                        </div>
                    </article>

                    <article class="team-card">
                        <div class="team-photo-box">
                            <img src="{{ asset('assets/images/tim-raisya.png') }}" alt="Raisya Andika Nurhady" class="team-photo">
                        </div>
                        <div class="team-body">
                            <span class="team-nrp">152025057</span>
                            <h3 class="team-name">Raisya Andika Nurhady</h3>
                        </div>
                    </article>

                    <article class="team-card">
                        <div class="team-photo-box">
                            <img src="{{ asset('assets/images/tim-hickam.png') }}" alt="Hickam Amwala Koswara" class="team-photo">
                        </div>
                        <div class="team-body">
                            <span class="team-nrp">152023136</span>
                            <h3 class="team-name">Hickam Amwala Koswara</h3>
                        </div>
                    </article>

                    <article class="team-card">
                        <div class="team-photo-box">
                            <img src="{{ asset('assets/images/tim-eka.png') }}" alt="Eka Fajar Rahmansyah" class="team-photo">
                        </div>
                        <div class="team-body">
                            <span class="team-nrp">122023104</span>
                            <h3 class="team-name">Eka Fajar Rahmansyah</h3>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <div class="footer-brand-logos">
                    <img src="{{ asset('assets/images/logo-polymorph.png') }}" alt="Logo Polymorph Filamenter" class="footer-logo">
                    <span class="brand-divider"></span>
                    <img src="{{ asset('assets/images/logo-iwill.png') }}" alt="Logo I will" class="footer-logo">
                </div>
                <p class="footer-note">Sistem Daur Ulang Botol PET &amp; Telemetri IoT &copy; <span id="currentYear"></span></p>
            </div>
            <div class="footer-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('monitoring') }}">Monitoring Sensor</a>
                <a href="{{ route('efisiensi') }}">Efisiensi Biaya</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/particles.js') }}"></script>
    <script src="{{ asset('js/product-views.js') }}"></script>
</body>
</html>