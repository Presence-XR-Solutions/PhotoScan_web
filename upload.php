<?php
// Recibe fotos desde index.html y las guarda en output/<sesion>/
// Pon un TOKEN aquí y el mismo en index.html (const TOKEN) para que no suba cualquiera.
$TOKEN = '';
$BASE  = __DIR__ . '/output';

header('Content-Type: application/json');
function fail($m){ http_response_code(400); echo json_encode(['ok'=>false,'error'=>$m]); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST requerido');
if ($TOKEN !== '' && ($_POST['token'] ?? '') !== $TOKEN) fail('token incorrecto');

$s = preg_replace('/[^A-Za-z0-9_-]/', '', $_POST['session'] ?? '');
$n = preg_replace('/[^A-Za-z0-9_-]/', '', $_POST['name'] ?? '');
if ($s === '' || $n === '') fail('datos incompletos');

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) fail('foto no recibida (¿límite upload_max_filesize?)');
if ($_FILES['photo']['size'] > 40 * 1024 * 1024) fail('foto demasiado grande');
if (file_get_contents($_FILES['photo']['tmp_name'], false, null, 0, 3) !== "\xFF\xD8\xFF") fail('no es JPEG');

$d = "$BASE/$s";
if (!is_dir($d) && !mkdir($d, 0775, true)) fail('no puedo crear la carpeta output/');
if (!move_uploaded_file($_FILES['photo']['tmp_name'], "$d/$n.jpg")) fail('no puedo guardar la foto (permisos)');
file_put_contents("$d/$n.json", substr($_POST['meta'] ?? '{}', 0, 20000));

echo json_encode(['ok' => true]);
