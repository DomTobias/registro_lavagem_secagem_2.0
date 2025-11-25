<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard </title>
<style>
    body {
        margin: 0;
        overflow: hidden;
        background-color: #f4f4f4;
        font-family: Arial, sans-serif;
    }

    .frame-container {
        position: relative;
        width: 100%;
        height: 100vh;
    }

    iframe {
        position: absolute;
        width: 100%;
        height: 100%;
        border: none;
        top: 0;
        left: 0;
        transition: transform 1s ease-in-out;
    }

    .hidden {
        display: none;
    }

    /* Contêiner dos botões (pausa + seta) */
    .controles {
        position: absolute;
        top: 20px;
        right: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 1000;
    }

    /* Botões principais */
    .botao {
        padding: 10px 20px;
        background-color: #333;
        color: #fff;
        border: none;
        cursor: pointer;
        font-size: 16px;
        border-radius: 5px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s;
    }

    .botao:hover {
        background-color: #555;
    }

    /* Botão seta (mesmo estilo, mas mais estreito) */
    #setaDireita {
        width: 45px;
        font-size: 18px;
        padding: 0;
    }
</style>
</head>
<body>

<div class="frame-container">
    <iframe id="frame1" src="primeiro_turno/primeiro_turno.php" style="transform: translateX(0);"></iframe>
    <iframe id="frame2" src="" style="transform: translateX(100%);"></iframe>
</div>

<div class="controles">
    <button id="botaoPausa" class="botao">Pausar</button>
    <button id="setaDireita" class="botao">&#9654;</button>
</div>

<script>
    const paginas = [
        { url: "primeiro_turno/primeiro_turno.php", tempo: 10000 },
        { url: "segundo_turno/segundo_turno.php", tempo: 10000 },
        { url: "rotas_extras/rotas_extras.php", tempo: 30000 },
        { url: "rotas_definidas/rotas_definidas.php", tempo: 30000 },
        { url: "total_semana/total_semana.php", tempo: 30000 }
    ];

    let indiceAtual = 0;
    let frameVisivel = 1;
    let pausado = false;
    let timeoutId;

    const frame1 = document.getElementById("frame1");
    const frame2 = document.getElementById("frame2");
    const botaoPausa = document.getElementById("botaoPausa");
    const setaDireita = document.getElementById("setaDireita");

    function trocarPagina(proximoIndice) {
        clearTimeout(timeoutId);

        const frameAtual = frameVisivel === 1 ? frame1 : frame2;
        const frameProximo = frameVisivel === 1 ? frame2 : frame1;

        frameProximo.src = paginas[proximoIndice].url;
        frameProximo.style.transition = "none";
        frameProximo.style.transform = "translateX(100%)";
        frameProximo.classList.remove("hidden");

        frameProximo.offsetHeight; // força repaint

        frameAtual.style.transform = "translateX(-100%)";
        frameProximo.style.transition = "transform 1s ease-in-out";
        frameProximo.style.transform = "translateX(0)";

        frameVisivel = frameVisivel === 1 ? 2 : 1;
        indiceAtual = proximoIndice;

        if (!pausado) {
            timeoutId = setTimeout(() => trocarPagina((indiceAtual + 1) % paginas.length), paginas[indiceAtual].tempo);
        }
    }

    function iniciarCarrossel() {
        timeoutId = setTimeout(() => trocarPagina((indiceAtual + 1) % paginas.length), paginas[indiceAtual].tempo);
    }

    function pausarCarrossel() {
        clearTimeout(timeoutId);
    }

    botaoPausa.addEventListener("click", () => {
        if (pausado) {
            iniciarCarrossel();
            botaoPausa.textContent = "Pausar";
        } else {
            pausarCarrossel();
            botaoPausa.textContent = "Retomar";
        }
        pausado = !pausado;
    });

    setaDireita.addEventListener("click", () => {
        const proximo = (indiceAtual + 1) % paginas.length;
        trocarPagina(proximo);
    });

    iniciarCarrossel();
</script>

</body>
</html>
