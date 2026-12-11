VIDEOENHANCER AI — PRIMEIRA VERSÃO

O QUE ESTA VERSÃO FAZ
- Interface web responsiva.
- Upload de vídeos MP4, MOV, AVI e MKV (limite configurado: 500 MB).
- Saída 1920x1080, mantendo a proporção e adicionando barras quando necessário.
- Opções de nitidez, redução de ruído e melhoria de cor.
- Processamento através do FFmpeg e download do resultado.

IMPORTANTE SOBRE IA
Esta versão inicial usa filtros tradicionais do FFmpeg. Ainda NÃO inclui um modelo de IA como Real-ESRGAN.
O aviso está também visível na página para não confundir filtros com melhoria por IA.
A integração de IA será uma etapa separada.

REQUISITOS
- Windows 10/11 ou Linux.
- XAMPP com PHP.
- FFmpeg instalado e disponível no PATH.
- PHP com file uploads e exec() permitido.

INSTALAÇÃO NO WINDOWS COM XAMPP
1. Instala o XAMPP.
2. Instala o FFmpeg e confirma no terminal: ffmpeg -version
3. Copia a pasta VideoEnhancerAI para C:\xampp\htdocs\
4. Inicia Apache no painel do XAMPP.
5. Abre: http://localhost/VideoEnhancerAI/

SE O PHP NÃO ENCONTRAR O FFMPEG
No process.php, altera:
    $ffmpeg = 'ffmpeg';
para o caminho completo, por exemplo:
    $ffmpeg = 'C:\\ffmpeg\\bin\\ffmpeg.exe';

LIMITES E SEGURANÇA
- Para uso público, não publiques esta versão sem reforçar a segurança.
- Configura limites de upload no php.ini (upload_max_filesize e post_max_size).
- Configura timeout, espaço em disco, autenticação, limpeza automática dos ficheiros e limites por utilizador.
- A função exec() pode estar desativada em alguns servidores.
- Os vídeos originais são apagados após o processamento; os resultados ficam na pasta outputs.
- Protege a pasta uploads contra acesso direto e impede a execução de ficheiros nessa pasta.
