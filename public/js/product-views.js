document.addEventListener("DOMContentLoaded", function () {
    const activeImg = document.getElementById("activeAngleImg");
    const activeBadge = document.getElementById("activeAngleBadge");
    const activeTitle = document.getElementById("activeAngleTitle");
    const activeDesc = document.getElementById("activeAngleDesc");
    const prevBtn = document.getElementById("prevAngleBtn");
    const nextBtn = document.getElementById("nextAngleBtn");
    const thumbButtons = document.querySelectorAll(".angle-thumb-btn");

    if (!activeImg || thumbButtons.length === 0) return;

    const views = [
        {
            key: "depan",
            src: "assets/images/view-depan.png",
            alt: "Tampak Depan Polymorph Filamenter",
            badge: "01 / TAMPAK DEPAN",
            title: "Panel Kontrol & Antarmuka Operasional",
            desc: "Menampilkan modul pengendali suhu digital, sakelar daya utama, serta indikator status pemanasan heatblock secara langsung di sisi operator."
        },
        {
            key: "atas",
            src: "assets/images/view-atas.png",
            alt: "Tampak Atas Polymorph Filamenter",
            badge: "02 / TAMPAK ATAS",
            title: "Tata Letak Jalur Pultrusi & Blok Pemanas",
            desc: "Memperlihatkan alur lurus penarikan pita botol PET dari masukan pemandu, ruang pemanas heatblock, hingga jalur pendinginan menuju penggulung."
        },
        {
            key: "kanan",
            src: "assets/images/view-kanan.png",
            alt: "Tampak Kanan Polymorph Filamenter",
            badge: "03 / TAMPAK KANAN",
            title: "Sistem Transmisi Roda Gigi & Spooler",
            desc: "Memuat susunan roda gigi reduksi dan dudukan gulungan yang menjaga kecepatan tarik filamen tetap stabil pada 25–30 RPM."
        },
        {
            key: "kiri",
            src: "assets/images/view-kiri.png",
            alt: "Tampak Kiri Polymorph Filamenter",
            badge: "04 / TAMPAK KIRI",
            title: "Masukan Strip PET & Dudukan Nozzle",
            desc: "Menunjukkan posisi pemandu pita plastik lebar 10 mm sebelum memasuki nozzle presisi berdiameter 1,75 mm."
        },
        {
            key: "belakang",
            src: "assets/images/view-belakang.png",
            alt: "Tampak Belakang Polymorph Filamenter",
            badge: "05 / TAMPAK BELAKANG",
            title: "Modul Catu Daya AC & Sirkulasi Termal",
            desc: "Menempatkan soket masukan listrik 220 V AC, sensor daya PZEM-004T, serta kisi ventilasi pembuangan panas di bagian belakang rangka."
        }
    ];

    let currentIndex = 0;

    function selectAngle(index) {
        currentIndex = (index + views.length) % views.length;
        const item = views[currentIndex];

        activeImg.classList.add("is-switching");
        setTimeout(function () {
            activeImg.src = item.src;
            activeImg.alt = item.alt;
            activeBadge.textContent = item.badge;
            activeTitle.textContent = item.title;
            activeDesc.textContent = item.desc;
            activeImg.classList.remove("is-switching");
        }, 160);

        thumbButtons.forEach(function (btn) {
            btn.classList.toggle("active", btn.getAttribute("data-angle") === item.key);
        });
    }

    thumbButtons.forEach(function (btn, idx) {
        btn.addEventListener("click", function () {
            selectAngle(idx);
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener("click", function () {
            selectAngle(currentIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            selectAngle(currentIndex + 1);
        });
    }
});