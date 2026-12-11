<?php
// MVP de processamento local. Requer PHP com permissões de escrita e FFmpeg instalado.
declare(strict_types=1);
set_time_limit(0);

function fail(string $message, int $code = 400): never {
    http_response_code($code);
    echo '<!doctype html><meta charset="utf-8"><title>VideoEnhancer AI</title>';
    echo '<body style="background:#0b0e14;color:#f4f7fb;font:16px Arial;padding:40px">';
    echo '<h2>Não foi possível processar o vídeo</h2><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a style="color:#9b8cff" href="index.php">Voltar</a></p></body>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Pedido inválido.', 405);
if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) fail('O upload não foi concluído. Tenta novamente.');

$file = $_FILES['video'];
$maxBytes = 500 * 1024 * 1024;
if ($file['size'] <= 0 || $file['size'] > $maxBytes) fail('O vídeo tem um tamanho inválido ou ultrapassa 500 MB.');

$allowed = ['mp4', 'mov', 'avi', 'mkv'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed, true)) fail('Formato não suportado. Usa MP4, MOV, AVI ou MKV.');

$ffmpeg = 'ffmpeg'; // Se necessário, substitui pelo caminho completo do ffmpeg.exe.
$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
$outputDir = __DIR__ . DIRECTORY_SEPARATOR . 'outputs';
foreach ([$uploadDir, $outputDir] as $dir) {
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) fail('Não foi possível criar as pastas de trabalho.', 500);
}

$id = bin2hex(random_bytes(8));
$inputPath = $uploadDir . DIRECTORY_SEPARATOR . $id . '.' . $ext;
$outputName = 'video_melhorado_' . $id . '.mp4';
$outputPath = $outputDir . DIRECTORY_SEPARATOR . $outputName;
if (!move_uploaded_file($file['tmp_name'], $inputPath)) fail('Não foi possível guardar o vídeo.', 500);

// Filtros opcionais: todos os valores são fixos, não vêm de comandos enviados pelo utilizador.
$filters = [];
if (isset($_POST['noise'])) $filters[] = 'hqdn3d=1.5:1.5:6:6';
if (isset($_POST['sharp'])) $filters[] = 'unsharp=5:5:0.8:3:3:0.4';
if (isset($_POST['color'])) $filters[] = 'eq=contrast=1.05:saturation=1.08:brightness=0.01';
// Redimensiona para caber em 1920x1080 sem deformar nem aumentar vídeos menores.
$filters[] = 'scale=1920:1080:force_original_aspect_ratio=decrease:force_divisible_by=2';
$filters[] = 'pad=1920:1080:(ow-iw)/2:(oh-ih)/2';
$filterArg = implode(',', $filters);

$command = escapeshellcmd($ffmpeg)
    . ' -y -i ' . escapeshellarg($inputPath)
    . ' -vf ' . escapeshellarg($filterArg)
    . ' -c:v libx264 -preset medium -crf 20 -pix_fmt yuv420p'
    . ' -c:a aac -b:a 192k -movflags +faststart '
    . escapeshellarg($outputPath) . ' 2>&1';

$output = [];
$returnCode = 0;
exec($command, $output, $returnCode);
@unlink($inputPath);

if ($returnCode !== 0 || !is_file($outputPath)) {
    error_log("FFmpeg error: " . implode("\n", $output));
    fail('O FFmpeg não conseguiu processar este ficheiro. Confirma a instalação do FFmpeg e consulta o log do PHP.', 500);
}

header('Content-Type: text/html; charset=utf-8');
$downloadUrl = 'outputs/' . rawurlencode($outputName);
?>
<!doctype html>
<html lang="pt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Vídeo pronto · VideoEnhancer AI</title>
<style>body{margin:0;background:#0b0e14;color:#f4f7fb;font:16px Arial;display:grid;place-items:center;min-height:100vh}.card{max-width:560px;margin:20px;padding:36px;background:#151d29;border:1px solid #303c50;border-radius:18px;text-align:center}h1{font-size:28px}p{color:#aab6c7;line-height:1.6}.btn{display:inline-block;margin:12px 6px;padding:13px 20px;border-radius:9px;background:#796bec;color:white;text-decoration:none;font-weight:bold}.secondary{background:#273247}</style></head>
<body><main class="card"><h1>O teu vídeo está pronto!</h1><p>O processamento terminou. O ficheiro foi convertido para 1080p com as melhorias selecionadas.</p>
<a class="btn" href="<?= htmlspecialchars($downloadUrl, ENT_QUOTES, 'UTF-8') ?>" download>Descarregar vídeo</a>
<a class="btn secondary" href="index.php">Melhorar outro vídeo</a></main></body></html>
