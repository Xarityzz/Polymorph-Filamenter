<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Monitoring Sensor — Polymorph Filamenter</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ url('/monitoring') }}" class="nav-link {{ request()->is('monitoring') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    <span>Monitoring Sensor</span>
                </a>
                <a href="{{ url('/efisiensi') }}" class="nav-link {{ request()->is('efisiensi') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    <span>Efisiensi Biaya</span>
                </a>
            </nav>

            <a href="{{ url('/efisiensi') }}" class="header-cta">Efisiensi Biaya</a>
            <button type="button" class="mobile-toggle" id="mobileMenuBtn">Menu</button>
        </div>
    </header>

    <main class="site-main">
        <section class="page-banner">
            <div class="container">
                <p class="section-kicker">Telemetri Perangkat Keras</p>
                <h1 class="section-title">Monitoring Sensor PZEM-004T &amp; Thermocouple K2</h1>
            </div>
        </section>

        <section class="section-block" style="border-bottom: none; padding-top: 36px;">
            <div class="container">
                <div class="toolbar-bar">
                    <div class="status-pill">
                        <span class="status-dot"></span>
                        <span id="connectionStatus">Sinkronisasi Database Aktif</span>
                    </div>

                    <div class="toolbar-actions">
                        <button type="button" class="btn-secondary" id="toggleLiveBtn">Mode Simulasi: Aktif</button>
                        <button type="button" class="btn-secondary" id="resetCycleBtn">Reset Siklus Wh</button>
                        <button type="button" class="btn-primary" id="exportCsvBtn">Unduh CSV</button>
                    </div>
                </div>

                <div class="grid-4" style="margin-bottom: 24px;">
                    <div class="kpi-card">
                        <div class="kpi-label">Energi Siklus (PZEM-004T)</div>
                        <div class="kpi-value"><span id="valWh">44.80</span><span class="kpi-unit">Wh</span></div>
                        <div class="kpi-sub">Total Akumulasi: <strong class="mono-val" id="valKwh">0.04480 kWh</strong></div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-label">Tegangan Listrik (Volt)</div>
                        <div class="kpi-value"><span id="valVolt">221.1</span><span class="kpi-unit">V</span></div>
                        <div class="kpi-sub">Jaringan AC 50 Hz Stabil</div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-label">Arus Beban (Ampere)</div>
                        <div class="kpi-value"><span id="valAmpere">0.670</span><span class="kpi-unit">A</span></div>
                        <div class="kpi-sub">Daya Aktif: <strong class="mono-val" id="valWatt">148.1 W</strong></div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-label">Biaya Energi Siklus</div>
                        <div class="kpi-value"><span id="valCost">Rp 65</span></div>
                        <div class="kpi-sub">Tarif acuan Rp 1.444,70 / kWh</div>
                    </div>
                </div>

                <div class="grid-2" style="margin-bottom: 24px;">
                    <div class="gauge-card">
                        <div class="gauge-header">
                            <span class="card-title" style="margin-bottom: 0;">Thermocouple Tipe K2 — Suhu 1</span>
                            <span class="gauge-badge" id="badgeSuhu1">Optimal Nozzle</span>
                        </div>
                        <div class="gauge-svg-box">
                            <svg viewBox="0 0 180 125" width="168" height="122">
                                <path d="M 20 105 A 70 70 0 1 1 160 105" fill="none" stroke="#E5F5E0" stroke-width="14" stroke-linecap="round"/>
                                <path id="arcSuhu1" d="M 20 105 A 70 70 0 1 1 160 105" fill="none" stroke="#006D2C" stroke-width="14" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="66"/>
                                <line id="needleSuhu1" x1="90" y1="105" x2="90" y2="45" stroke="#00441B" stroke-width="3" stroke-linecap="round" transform="rotate(36 90 105)"/>
                                <circle cx="90" cy="105" r="6" fill="#00441B"/>
                                <text x="16" y="122" font-size="10" fill="#4E6356" font-family="JetBrains Mono">0°C</text>
                                <text x="142" y="122" font-size="10" fill="#4E6356" font-family="JetBrains Mono">300°C</text>
                            </svg>
                        </div>
                        <div class="gauge-readout"><span id="valSuhu1">210.3</span> °C</div>
                        <div class="gauge-caption">Titik Ukur 1 — Ujung Nozzle Ekstrusi</div>
                    </div>

                    <div class="gauge-card">
                        <div class="gauge-header">
                            <span class="card-title" style="margin-bottom: 0;">Thermocouple Tipe K2 — Suhu 2</span>
                            <span class="gauge-badge" id="badgeSuhu2">Optimal Heatblock</span>
                        </div>
                        <div class="gauge-svg-box">
                            <svg viewBox="0 0 180 125" width="168" height="122">
                                <path d="M 20 105 A 70 70 0 1 1 160 105" fill="none" stroke="#E5F5E0" stroke-width="14" stroke-linecap="round"/>
                                <path id="arcSuhu2" d="M 20 105 A 70 70 0 1 1 160 105" fill="none" stroke="#238845" stroke-width="14" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="64"/>
                                <line id="needleSuhu2" x1="90" y1="105" x2="90" y2="45" stroke="#00441B" stroke-width="3" stroke-linecap="round" transform="rotate(38 90 105)"/>
                                <circle cx="90" cy="105" r="6" fill="#00441B"/>
                                <text x="16" y="122" font-size="10" fill="#4E6356" font-family="JetBrains Mono">0°C</text>
                                <text x="142" y="122" font-size="10" fill="#4E6356" font-family="JetBrains Mono">300°C</text>
                            </svg>
                        </div>
                        <div class="gauge-readout"><span id="valSuhu2">212.1</span> °C</div>
                        <div class="gauge-caption">Titik Ukur 2 — Blok Pemanas Utama</div>
                    </div>
                </div>

                <div class="grid-2" style="margin-bottom: 32px;">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3 class="card-title" style="margin-bottom: 0;">Grafik Tegangan PZEM-004T (Volt)</h3>
                            <span class="gauge-badge">215 – 225 V</span>
                        </div>
                        <div class="chart-canvas-wrap">
                            <canvas id="voltChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h3 class="card-title" style="margin-bottom: 0;">Grafik Arus Beban PZEM-004T (Ampere)</h3>
                            <span class="gauge-badge">0.00 – 1.00 A</span>
                        </div>
                        <div class="chart-canvas-wrap">
                            <canvas id="ampereChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="editorial-card" style="margin-bottom: 32px;">
                    <h3 class="card-title">Kirim Data Uji Sensor ke Database Laravel</h3>
                    <p class="card-text" style="margin-bottom: 18px;">
                        Gunakan formulir berikut untuk menguji penyimpanan pembacaan sensor ke endpoint <code>/api/sensor</code>.
                    </p>
                    <form id="manualSensorForm" class="form-grid">
                        @csrf
                        <div class="form-group">
                            <label for="inputSuhu1">Thermocouple K2 — Suhu 1 (°C)</label>
                            <input type="number" step="0.1" id="inputSuhu1" class="form-control" value="210.5" required>
                        </div>
                        <div class="form-group">
                            <label for="inputSuhu2">Thermocouple K2 — Suhu 2 (°C)</label>
                            <input type="number" step="0.1" id="inputSuhu2" class="form-control" value="212.4" required>
                        </div>
                        <div class="form-group">
                            <label for="inputVolt">Tegangan PZEM (Volt)</label>
                            <input type="number" step="0.1" id="inputVolt" class="form-control" value="221.3" required>
                        </div>
                        <div class="form-group">
                            <label for="inputAmpere">Arus PZEM (Ampere)</label>
                            <input type="number" step="0.001" id="inputAmpere" class="form-control" value="0.675" required>
                        </div>
                        <div class="form-group" style="grid-column: 1 / -1; flex-direction: row; align-items: center; gap: 14px;">
                            <button type="submit" class="btn-primary">Simpan ke Database</button>
                            <span id="formFeedback" class="card-text"></span>
                        </div>
                    </form>
                </div>

                <div class="spec-table-wrap">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Suhu 1 (K2)</th>
                                <th>Suhu 2 (K2)</th>
                                <th>Volt (V)</th>
                                <th>Ampere (A)</th>
                                <th>Wh Siklus</th>
                                <th>kWh Total</th>
                            </tr>
                        </thead>
                        <tbody id="sensorLogBody"></tbody>
                    </table>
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
    <script src="{{ asset('js/monitoring.js') }}"></script>
</body>
</html>