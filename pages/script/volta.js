(function () {
    const tempoLimite = 10000;
    let timer;

    const estilo = document.createElement('style');
    estilo.innerHTML = `
        .fade-out {
            opacity: 0;
            transition: opacity 1s ease;
        }
    `;
    document.head.appendChild(estilo);

    function resetarTimer() {
        clearTimeout(timer);
        timer = setTimeout(() => {
            document.body.classList.add('fade-out');
            setTimeout(() => {
                window.location.href = "../index.php";
            }, 1000); 
        }, tempoLimite);
    }

    ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(evento => {
        document.addEventListener(evento, resetarTimer);
    });

    resetarTimer();
})();
