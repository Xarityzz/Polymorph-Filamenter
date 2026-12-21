<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Efisiensi Biaya — Polymorph Filamenter</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="{{ url('/') }}" class="brand-mark">
                <img src="{{ asset('assets/images/logo-polymorph.png') }}" alt="Logo Polymorph Filamenter" class="brand-logo">
                <span class="brand-divider"></span>
                <img src="{{ asset('assets/images/logo-iwill.png') }}" alt="Logo I will" class="brand-logo-partner">
            </a>

            <nav class="nav-pill" id="mainNav">
                <a href="{{ url('/') }}" class="nav-link">
                    <span>Beranda</span>
                </a>
                <a href="{{ url('/monitoring') }}" class="nav-link">
                    <span>Monitoring Sensor</span>
                </a>
                <a href="{{ url('/efisiensi') }}" class="nav-link active">
                    <span>Efisiensi Biaya</span>
                </a>
            </nav>

            <a href="{{ url('/monitoring') }}" class="header-cta">Live Telemetri</a>
            <button type="button" class="mobile-toggle" id="mobileMenuBtn">Menu</button>
        </div>
    </header>

    <main class="site-main">
        <section class="page-banner">
            <div class="container">
                <p class="section-kicker">Analisis Produksi &amp; Energi</p>
                <h1 class="section-title">Efisiensi Biaya Produksi dalam Rupiah</h1>
            </div>
        </section>

        <section id="kalkulator" class="section-block" style="border-bottom: none;">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Parameter Ekonomi</p>
                        <h2 class="section-title">Kalkulator Efisiensi Produksi</h2>
                    </div>
                    <p class="section-desc">
                        Membandingkan biaya konsumsi listrik terukur dari sensor PZEM-004T terhadap nilai jual filamen 1,75 mm yang dihasilkan.
                    </p>
                </div>

                <div class="grid-2">
                    <div class="editorial-card">
                        <h3 class="card-title" style="margin-bottom: 18px;">Parameter Operasi Mesin</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="calcJam">Durasi Operasi (Jam)</label>
                                <input type="number" step="0.5" id="calcJam" class="form-control" value="8">
                            </div>
                            <div class="form-group">
                                <label for="calcSpeed">Kecepatan Produksi (Meter/Jam)</label>
                                <input type="number" step="1" id="calcSpeed" class="form-control" value="15">
                            </div>
                            <div class="form-group">
                                <label for="calcWatt">Daya Rata-Rata PZEM (Watt)</label>
                                <input type="number" step="1" id="calcWatt" class="form-control" value="150">
                            </div>
                            <div class="form-group">
                                <label for="calcTarif">Tarif Listrik PLN (Rp/kWh)</label>
                                <input type="number" step="1" id="calcTarif" class="form-control" value="1445">
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label for="calcHargaKg">Harga Acuan Filamen Komersial (Rp/kg)</label>
                                <input type="number" step="100" id="calcHargaKg" class="form-control" value="263200">
                            </div>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="kpi-card">
                            <div class="kpi-label">Total Panjang &amp; Massa</div>
                            <div class="kpi-value"><span id="resMeter">120</span><span class="kpi-unit">m</span></div>
                            <div class="kpi-sub">Massa PET daur ulang: <strong class="mono-val" id="resGram">396 g</strong></div>
                        </div>

                        <div class="kpi-card">
                            <div class="kpi-label">Energi &amp; Biaya Listrik</div>
                            <div class="kpi-value"><span id="resBiayaListrik">Rp 1.734</span></div>
                            <div class="kpi-sub">Konsumsi daya: <strong class="mono-val" id="resKwh">1,20 kWh</strong></div>
                        </div>

                        <div class="kpi-card">
                            <div class="kpi-label">Nilai Filamen Dihasilkan</div>
                            <div class="kpi-value"><span id="resNilaiFilamen">Rp 104.227</span></div>
                            <div class="kpi-sub">Setara ± <strong class="mono-val" id="resBotol">16 botol</strong> PET 600 ml</div>
                        </div>

                        <div class="kpi-card" style="background-color: var(--alabaster-50);">
                            <div class="kpi-label">Efisiensi Bersih (Penghematan)</div>
                            <div class="kpi-value" style="color: var(--emerald-800);"><span id="resNetProfit">Rp 102.493</span></div>
                            <div class="kpi-sub">Rasio efisiensi biaya: <strong class="mono-val" id="resRasio">98,3%</strong></div>
                        </div>
                    </div>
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
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ url('/monitoring') }}">Monitoring Sensor</a>
                <a href="{{ url('/efisiensi') }}">Efisiensi Biaya</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/efisiensi.js') }}"></script>
</body>
</html>