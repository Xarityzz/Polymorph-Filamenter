document.addEventListener("DOMContentLoaded", function () {
    const mobileMenuBtn = document.getElementById("mobileMenuBtn");
    const mainNav = document.getElementById("mainNav");
    const yearSpan = document.getElementById("currentYear");
    const siteHeader = document.getElementById("siteHeader");

    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }

    if (mobileMenuBtn && mainNav) {
        mobileMenuBtn.addEventListener("click", function () {
            mainNav.classList.toggle("open");
        });
    }

    function handleHeaderScroll() {
        if (!siteHeader) return;
        if (window.scrollY > 36) {
            siteHeader.classList.add("scrolled");
        } else {
            siteHeader.classList.remove("scrolled");
        }
    }

    window.addEventListener("scroll", handleHeaderScroll);
    handleHeaderScroll();

    if (mainNav) {
        const glider = document.createElement("span");
        glider.className = "nav-glider";
        mainNav.prepend(glider);

        const navLinks = mainNav.querySelectorAll(".nav-link");
        const activeLink = mainNav.querySelector(".nav-link.active") || navLinks[0];

        function moveGlider(target) {
            if (!target || window.innerWidth <= 768) return;
            const offsetX = target.offsetLeft - 6;
            glider.style.width = target.offsetWidth + "px";
            glider.style.transform = "translateX(" + offsetX + "px)";
        }

        navLinks.forEach(function (link) {
            link.addEventListener("mouseenter", function () {
                if (window.innerWidth <= 768) return;
                mainNav.classList.add("is-hovering");
                moveGlider(link);
            });
        });

        mainNav.addEventListener("mouseleave", function () {
            mainNav.classList.remove("is-hovering");
            moveGlider(activeLink);
        });

        window.addEventListener("resize", function () {
            moveGlider(activeLink);
        });

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(function () {
                moveGlider(activeLink);
            });
        }

        moveGlider(activeLink);
    }
});