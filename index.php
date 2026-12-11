<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VideoEnhancer AI</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="#"><span class="brand-icon">✦</span> VideoEnhancer <span class="ai">AI</span></a>
    <span class="top-note">Melhoria de vídeo simplificada</span>
  </header>

  <main class="container">
    <section class="intro">
      <div class="eyebrow">INTELIGÊNCIA ARTIFICIAL + PROCESSAMENTO DE VÍDEO</div>
      <h1>Dá uma nova vida<br><span>aos teus vídeos.</span></h1>
      <p>Melhora a nitidez, reduz o ruído e ajusta as cores. Prepara o teu vídeo para 1080p.</p>
    </section>

    <form id="enhanceForm" class="workspace" action="process.php" method="post" enctype="multipart/form-data">
      <section class="panel upload-panel">
        <div class="section-heading">
          <div><span class="step">01</span><h2>Carrega o teu vídeo</h2></div>
          <span class="muted">MP4, MOV, AVI, MKV</span>
        </div>
        <label class="dropzone" id="dropzone" for="video">
          <div class="upload-symbol">↑</div>
          <strong>Arrasta o vídeo para aqui</strong>
          <span>ou <u>escolhe um ficheiro</u> no teu dispositivo</span>
          <small id="fileInfo">Tamanho máximo: 500 MB</small>
          <input id="video" name="video" type="file" accept="video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,.mp4,.mov,.avi,.mkv" required>
        </label>
      </section>

      <section class="panel settings-panel">
        <div class="section-heading">
          <div><span class="step">02</span><h2>Definições de melhoria</h2></div>
          <span class="quality-tag">Perfil selecionado</span>
        </div>
        <div class="setting-row">
          <div><strong>Resolução de saída</strong><small>Ajusta o vídeo para Full HD.</small></div>
          <div class="select-wrap"><select name="resolution" aria-label="Resolução"><option value="1080p" selected>1080p · Full HD</option></select></div>
        </div>
        <div class="setting-row">
          <div><strong>Aumentar nitidez</strong><small>Realça os contornos e os detalhes.</small></div>
          <label class="switch"><input type="checkbox" name="sharp" checked><span></span></label>
        </div>
        <div class="setting-row">
          <div><strong>Reduzir ruído</strong><small>Suaviza granulação e pequenas imperfeições.</small></div>
          <label class="switch"><input type="checkbox" name="noise" checked><span></span></label>
        </div>
        <div class="setting-row">
          <div><strong>Melhorar cores</strong><small>Ajusta contraste e saturação.</small></div>
          <label class="switch"><input type="checkbox" name="color" checked><span></span></label>
        </div>
        <div class="notice"><span>ⓘ</span><p>Esta primeira versão usa filtros de vídeo através do FFmpeg. A integração de um modelo de IA para reconstrução de detalhes será adicionada numa fase seguinte.</p></div>
        <button class="primary-btn" id="submitBtn" type="submit"><span>✦</span> Melhorar vídeo <b>→</b></button>
        <p class="privacy">O vídeo é processado no teu próprio servidor. Não feches a página durante o processamento.</p>
      </section>
    </form>
    <footer>VideoEnhancer AI <span>·</span> Projeto em desenvolvimento</footer>
  </main>
  <script src="script.js"></script>
</body>
</html>
