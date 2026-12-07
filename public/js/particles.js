document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("particleCanvas");
    const heroSection = document.getElementById("heroSection");
    if (!canvas || !heroSection) return;

    const ctx = canvas.getContext("2d");
    let width = 0;
    let height = 0;
    let particles = [];

    const mouse = {
        x: null,
        y: null,
        radius: 170
    };

    function resizeCanvas() {
        const rect = heroSection.getBoundingClientRect();
        width = canvas.width = rect.width;
        height = canvas.height = rect.height;
        initParticles();
    }

    function initParticles() {
        particles = [];
        const total = Math.min(85, Math.floor((width * height) / 13000));
        for (let i = 0; i < total; i++) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.65,
                vy: (Math.random() - 0.5) * 0.65,
                size: Math.random() * 2.2 + 1.1
            });
        }
    }

    heroSection.addEventListener("mousemove", function (e) {
        const rect = heroSection.getBoundingClientRect();
        mouse.x = e.clientX - rect.left;
        mouse.y = e.clientY - rect.top;
    });

    heroSection.addEventListener("mouseleave", function () {
        mouse.x = null;
        mouse.y = null;
    });

    function animate() {
        ctx.clearRect(0, 0, width, height);

        if (mouse.x !== null && mouse.y !== null) {
            const glow = ctx.createRadialGradient(mouse.x, mouse.y, 0, mouse.x, mouse.y, mouse.radius);
            glow.addColorStop(0, "rgba(199, 233, 192, 0.24)");
            glow.addColorStop(1, "rgba(199, 233, 192, 0)");
            ctx.fillStyle = glow;
            ctx.beginPath();
            ctx.arc(mouse.x, mouse.y, mouse.radius, 0, Math.PI * 2);
            ctx.fill();
        }

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            p.x += p.vx;
            p.y += p.vy;

            if (p.x < 0 || p.x > width) p.vx *= -1;
            if (p.y < 0 || p.y > height) p.vy *= -1;

            const isTopZone = p.y < height * 0.62;
            const dotColor = isTopZone ? "rgba(229, 245, 224, 0.78)" : "rgba(0, 109, 44, 0.45)";

            if (mouse.x !== null && mouse.y !== null) {
                const dxm = mouse.x - p.x;
                const dym = mouse.y - p.y;
                const distMouse = Math.sqrt(dxm * dxm + dym * dym);

                if (distMouse < mouse.radius) {
                    const force = (mouse.radius - distMouse) / mouse.radius;
                    p.x += dxm * force * 0.025;
                    p.y += dym * force * 0.025;

                    ctx.beginPath();
                    ctx.strokeStyle = isTopZone
                        ? "rgba(229, 245, 224, " + (0.55 * force).toFixed(2) + ")"
                        : "rgba(0, 109, 44, " + (0.35 * force).toFixed(2) + ")";
                    ctx.lineWidth = 1.1;
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.stroke();
                }
            }

            ctx.beginPath();
            ctx.fillStyle = dotColor;
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fill();

            for (let j = i + 1; j < particles.length; j++) {
                const p2 = particles[j];
                const dx = p.x - p2.x;
                const dy = p.y - p2.y;
                const dist = Math.sqrt(dx * dx + dy * dy);

                if (dist < 120) {
                    const alpha = (1 - dist / 120) * 0.28;
                    ctx.beginPath();
                    ctx.strokeStyle = isTopZone
                        ? "rgba(199, 233, 192, " + alpha.toFixed(2) + ")"
                        : "rgba(35, 136, 69, " + alpha.toFixed(2) + ")";
                    ctx.lineWidth = 0.8;
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.stroke();
                }
            }
        }

        requestAnimationFrame(animate);
    }

    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();
    animate();
});