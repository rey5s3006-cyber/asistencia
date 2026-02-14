const reloj = document.querySelector(".reloj");

// Crear números
for (let i = 1; i <= 12; i++) {
    const num = document.createElement("div");
    num.classList.add("numero");
    num.textContent = i;

    const angulo = (i * 30) * Math.PI / 180;
    const radio = 110;

    num.style.left = 130 + radio * Math.sin(angulo) + "px";
    num.style.top = 130 - radio * Math.cos(angulo) + "px";

    reloj.appendChild(num);
}

// Crear puntos
for (let i = 0; i < 60; i++) {
    const punto = document.createElement("div");
    punto.classList.add("punto");

    const angulo = (i * 6) * Math.PI / 180;
    const radio = 120;

    punto.style.left = 130 + radio * Math.sin(angulo) + "px";
    punto.style.top = 130 - radio * Math.cos(angulo) + "px";

    reloj.appendChild(punto);
}

function actualizarReloj() {
    const ahora = new Date();

    const horas = ahora.getHours();
    const minutos = ahora.getMinutes();
    const segundos = ahora.getSeconds();

    const rotHora = (horas % 12) * 30 + minutos * 0.5;
    const rotMin = minutos * 6;
    const rotSeg = segundos * 6;

    document.querySelector(".hora").style.transform =
        `translateX(-50%) rotate(${rotHora}deg)`;

    document.querySelector(".minuto").style.transform =
        `translateX(-50%) rotate(${rotMin}deg)`;

    document.querySelector(".segundo").style.transform =
        `translateX(-50%) rotate(${rotSeg}deg)`;
}

setInterval(actualizarReloj, 1000);
