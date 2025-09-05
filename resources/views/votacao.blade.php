<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#84baec">
    <meta name="keywords" content="Sistema, Votação, NTE27, artes, obras, Bahia, Educação">
    <meta name="description" content="Sistema de Votação de Obras de Artes.">
    <meta name="author" content="https://lmsouza.com">
    <meta name="robots" content="index,follow">
    <meta name="distribution" content="Global">
    <meta name="rating" content="General">
    <meta name="revisit-after" content="1 days">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta http-equiv="cleartype" content="on">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Votação de Obras</title>
    <link rel="icon" type="image/png" href={{asset("img/favicon.ico")}}>
    <link rel="icon" href={{asset("img/favicon.svg")}} type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- Slide inicial -->
<div class="swiper" style="margin: 10px auto;">
  <header style="text-align:center; margin-top: 0px;">
    <img src="{{ asset('images/logo2-sec.png') }}" alt="Logo" class="logo-topo" style="max-width: 200px; height: auto;">
  </header>
  <div class="swiper-wrapper">
    <div class="swiper-slide" id="start-slide">
      <div class="card-info">
        <h3>📌 Como funciona a votação?</h3>
        <p>Você poderá, se quiser, votar nas imagens que mais lhe agradam.</p>
        <p>Ao visualizar uma imagem, clique no ❌ se não gostou ou no ❤️ se gostou.</p>
        <p>Você pode ir e voltar entre as imagens usando as setas azuis.</p>
        <p><strong>Atenção:</strong> Caso seu CPF já tenha sido utilizado anteriormente, a votação anterior será substituída por esta.</p>
        <br/>
        <button class="btn-action" onclick="startVoting()">INICIAR</button>
      </div>
    </div>

    <!-- Slides de obras -->
    <div class="swiper-slide">
      <div class="swiper-zoom-container imagem-com-legenda">
        <img src="images/obra-1.jpg" alt="Obra 1" class="zoomable" data-zoomable>
        <div class="zoom-instruction">Clique para expandir 🔍</div>
      </div>
      
      <div class="tinder-info">
        <h3>Nascer do Sol</h3>
        <p>Claude Monet</p>
      </div>
      <div class="buttons">
        <button class="nav-btn btn-prev" onclick="swiper.slidePrev()">
          <i class="fas fa-arrow-left"></i>
        </button>

        <button class="vote-btn dislike" onclick="vote('ruim')">
          <i class="fas fa-times"></i>
        </button>

        <button class="vote-btn like" onclick="vote('excelente')">
          <i class="fas fa-heart"></i>
        </button>

        <button class="nav-btn btn-next" onclick="swiper.slideNext()">
          <i class="fas fa-arrow-right"></i>
        </button>
      </div>
    </div>

    <!-- Slides de obras -->
    <div class="swiper-slide">
      <div class="swiper-zoom-container imagem-com-legenda">
        <img src="images/obra-2.jpg" alt="Obra 2" class="zoomable" data-zoomable>
        <div class="zoom-instruction">Clique para expandir 🔍</div>
      </div>
      <div class="tinder-info">
        <h3>Nascer do Sol</h3>
        <p>Claude Monet</p>
      </div>
      <div class="buttons">
        <button class="nav-btn btn-prev" onclick="swiper.slidePrev()">
          <i class="fas fa-arrow-left"></i>
        </button>

        <button class="vote-btn dislike" onclick="vote('ruim')">
          <i class="fas fa-times"></i>
        </button>

        <button class="vote-btn like" onclick="vote('excelente')">
          <i class="fas fa-heart"></i>
        </button>

        <button class="nav-btn btn-next" onclick="swiper.slideNext()">
          <i class="fas fa-arrow-right"></i>
        </button>
      </div>
    </div>

    <!-- Slides de obras -->
    <div class="swiper-slide">
      <div class="swiper-zoom-container imagem-com-legenda">
        <img src="images/obra-3.jpg" alt="Obra 3" data-zoomable class="zoomable">
        <div class="zoom-instruction">Clique para expandir 🔍</div>
      </div>

      <div class="tinder-info">
        <h3>Nascer do Sol</h3>
        <p>Claude Monet</p>
      </div>
      <div class="buttons">
        <button class="nav-btn btn-prev" onclick="swiper.slidePrev()">
          <i class="fas fa-arrow-left"></i>
        </button>

        <button class="vote-btn dislike" onclick="vote('ruim')">
          <i class="fas fa-times"></i>
        </button>

        <button class="vote-btn like" onclick="vote('excelente')">
          <i class="fas fa-heart"></i>
        </button>

        <button class="nav-btn btn-next" onclick="swiper.slideNext()">
          <i class="fas fa-arrow-right"></i>
        </button>
      </div>
    </div>

    <!-- Slide final -->
    <div class="swiper-slide">
      <div class="card-info">
        <h3>📩 Pronto para finalizar?</h3>
        <p>Após clicar em <strong>FINALIZAR</strong>, sua votação será registrada.</p>
        <p>✅ Apenas a última votação enviada será considerada, caso haja mais de uma por CPF.</p>
        <br/>
        <button class="btn-action" onclick="finalizar()">FINALIZAR</button>
      </div>
    </div>
  </div>
</div>

<footer>
  NÚCLEO TERRITORIAL DE EDUCAÇÃO DA BAHIA - NTE 27
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/medium-zoom@1.1.0/dist/medium-zoom.min.js"></script>

<script>
  mediumZoom('[data-zoomable]', {
      background: 'rgba(0, 0, 0, 0.8)',
      scrollOffset: 0,
      container: document.body, // Garante que esteja acima de tudo
  });
  const swiper = new Swiper('.swiper', {
    zoom: false,
    slidesPerView: 1,
    spaceBetween: 10,
  });

  function startVoting() {
    swiper.slideTo(1);
  }

  function finalizar() {
    alert("✅ Sua votação foi registrada com sucesso!");
  }

  function vote(valor) {
    alert("Você votou: " + valor.toUpperCase());
  }
</script>

</body>
</html>