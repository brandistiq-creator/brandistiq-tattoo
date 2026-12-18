<?php
// BrandistiQ tattoo – admin panel
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
header('X-Frame-Options: DENY'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: same-origin');
$root = dirname(__DIR__);
$authFile = $root . '/data/auth.php';
$contentFile = $root . '/data/content.json';
$auth = is_file($authFile) ? include $authFile : null;
function out($a, $code = 200) { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function saveAuth($file, $pass) { file_put_contents($file, "<?php\nreturn " . var_export(['hash' => password_hash($pass, PASSWORD_DEFAULT)], true) . ";\n", LOCK_EX); }
function str($v, $max = 2000) { return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }
function mpath($v) { return is_string($v) && preg_match('~^uploads/[A-Za-z0-9._-]+$~', $v) ? $v : ''; }
function strList($v, $max = 20) { $r = []; foreach ((is_array($v) ? $v : []) as $x) { $x = str($x, 300); if ($x !== '') $r[] = $x; if (count($r) >= $max) break; } return $r; }
function clean($in) {
  $s = isset($in['site']) && is_array($in['site']) ? $in['site'] : [];
  $o = [];
  foreach (['title','metaDesc','brand','heroTitle','heroText','btn1','btn2','collTitle','collLead','howTitle','howLead','faqTitle','footerText','email','instagram','copyright','secureNote','orderBtn'] as $k) $o[$k] = str($s[$k] ?? '');
  $o['heroVideo'] = mpath($s['heroVideo'] ?? ''); $o['heroPoster'] = mpath($s['heroPoster'] ?? '');
  $o['strip'] = strList($s['strip'] ?? []);
  $o['steps'] = []; foreach (array_slice(is_array($s['steps'] ?? null) ? $s['steps'] : [], 0, 12) as $x) $o['steps'][] = ['title' => str($x['title'] ?? '', 200), 'text' => str($x['text'] ?? '')];
  $o['faq'] = []; foreach (array_slice(is_array($s['faq'] ?? null) ? $s['faq'] : [], 0, 30) as $x) $o['faq'][] = ['q' => str($x['q'] ?? '', 300), 'a' => str($x['a'] ?? '')];
  $P = [];
  foreach (array_slice(is_array($in['products'] ?? null) ? $in['products'] : [], 0, 200) as $p) {
    $pay = str($p['pay'] ?? '', 1500);
    if ($pay !== '' && !preg_match('~^https://~i', $pay)) $pay = '';
    $P[] = ['id' => preg_replace('~[^A-Za-z0-9_-]~', '', str($p['id'] ?? '', 40)) ?: ('p' . dechex(mt_rand())), 'name' => str($p['name'] ?? '', 200), 'price' => str($p['price'] ?? '', 50),
            'tag' => str($p['tag'] ?? '', 40), 'img' => mpath($p['img'] ?? ''), 'pay' => $pay, 'desc' => str($p['desc'] ?? '', 3000), 'list' => strList($p['list'] ?? [])];
  }
  return ['site' => $o, 'products' => $P];
}
$a = $_GET['a'] ?? '';
if ($a === 'logout') { $_SESSION = []; session_destroy(); header('Location: ./'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($a === 'setup' || $a === 'login')) {
  $pw = (string)($_POST['password'] ?? '');
  if ($a === 'setup' && !$auth) {
    if (strlen($pw) < 10) { $err = 'Lozinka mora imati najmanje 10 znakova.'; }
    elseif ($pw !== ($_POST['password2'] ?? '')) { $err = 'Lozinke se ne podudaraju.'; }
    elseif (file_put_contents($authFile, '') === false) { $err = 'Mapa data/ nije upisiva. Postavi dozvole (chmod 755 ili 775).'; }
    else { saveAuth($authFile, $pw); session_regenerate_id(true); $_SESSION['ok'] = 1; header('Location: ./'); exit; }
  } elseif ($a === 'login' && $auth) {
    if (password_verify($pw, $auth['hash'])) { session_regenerate_id(true); $_SESSION['ok'] = 1; header('Location: ./'); exit; }
    sleep(2); $err = 'Pogrešna lozinka.';
  }
}
$in = !empty($_SESSION['ok']);
if (!$in || !$auth) {
  $setup = !$auth; ?><!DOCTYPE html><html lang="hr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Admin – BrandistiQ tattoo</title>
<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#4a0b1a;font:16px/1.5 system-ui,sans-serif;color:#1d1518}form{background:#fff;padding:2rem;border-radius:10px;width:min(380px,92vw);display:grid;gap:.8rem}h1{margin:0;font:600 1.5rem Georgia,serif}input,button{font:inherit;padding:.7rem;border-radius:8px;border:1px solid #ccc}button{background:#6b1226;color:#fff;border:0;font-weight:600;cursor:pointer}.e{color:#9b1c1c;margin:0}.m{margin:0;color:#6d5f63;font-size:.92rem}</style></head><body>
<form method="post" action="?a=<?= $setup ? 'setup' : 'login' ?>"><h1><?= $setup ? 'Postavi admin lozinku' : 'Prijava u admin' ?></h1>
<?php if ($setup): ?><p class="m">Prvo pokretanje. Odaberi jaku lozinku (najmanje 10 znakova).</p><?php endif; ?>
<?php if ($err): ?><p class="e" role="alert"><?= h($err) ?></p><?php endif; ?>
<input type="password" name="password" placeholder="Lozinka" required autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>">
<?php if ($setup): ?><input type="password" name="password2" placeholder="Ponovi lozinku" required autocomplete="new-password"><?php endif; ?>
<button type="submit"><?= $setup ? 'Spremi lozinku' : 'Prijavi se' ?></button></form></body></html><?php exit; }

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
if ($a === 'save' || $a === 'upload' || $a === 'pass') {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF'] ?? '')) out(['error' => 'Sesija je istekla. Osvježi stranicu.'], 403);
  if ($a === 'save') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (!is_array($d)) out(['error' => 'Neispravni podaci.'], 400);
    $json = json_encode(clean($d), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if (is_file($contentFile)) @copy($contentFile, $root . '/data/content.bak.json');
    $tmp = $contentFile . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false || !rename($tmp, $contentFile)) out(['error' => 'Spremanje nije uspjelo. Provjeri dozvole mape data/.'], 500);
    out(['ok' => true]);
  }
  if ($a === 'pass') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (!password_verify((string)($d['old'] ?? ''), $auth['hash'])) out(['error' => 'Stara lozinka nije točna.'], 400);
    if (strlen((string)($d['new'] ?? '')) < 10) out(['error' => 'Nova lozinka mora imati najmanje 10 znakova.'], 400);
    saveAuth($authFile, $d['new']); out(['ok' => true]);
  }
  if (empty($_FILES['f']) || $_FILES['f']['error'] !== UPLOAD_ERR_OK) out(['error' => 'Prijenos nije uspio (datoteka je možda prevelika za poslužitelj).'], 400);
  $f = $_FILES['f']; $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $imgs = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp']; $vids = ['video/mp4' => 'mp4', 'video/webm' => 'webm'];
  $name = 'f' . bin2hex(random_bytes(6)); $dir = $root . '/uploads/';
  if (isset($imgs[$mime])) {
    if ($f['size'] > 15 * 1048576) out(['error' => 'Slika je veća od 15 MB.'], 400);
    if (function_exists('imagecreatefromstring') && ($im = @imagecreatefromstring(file_get_contents($f['tmp_name'])))) {
      $w = imagesx($im); if ($w > 1400) $im = imagescale($im, 1400);
      $white = imagecreatetruecolor(imagesx($im), imagesy($im)); imagefill($white, 0, 0, imagecolorallocate($white, 255, 255, 255)); imagecopy($white, $im, 0, 0, 0, 0, imagesx($im), imagesy($im));
      imagejpeg($white, $dir . $name . '.jpg', 85); out(['path' => 'uploads/' . $name . '.jpg']);
    }
    move_uploaded_file($f['tmp_name'], $dir . $name . '.' . $imgs[$mime]); out(['path' => 'uploads/' . $name . '.' . $imgs[$mime]]);
  }
  if (isset($vids[$mime])) {
    if ($f['size'] > 40 * 1048576) out(['error' => 'Video je veći od 40 MB.'], 400);
    move_uploaded_file($f['tmp_name'], $dir . $name . '.' . $vids[$mime]); out(['path' => 'uploads/' . $name . '.' . $vids[$mime]]);
  }
  out(['error' => 'Dozvoljeno: JPG, PNG, WEBP, MP4, WEBM.'], 400);
}
$content = json_decode((string)@file_get_contents($contentFile), true) ?: ['site' => [], 'products' => []];
?><!DOCTYPE html><html lang="hr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="csrf" content="<?= h($_SESSION['csrf']) ?>"><title>Admin – BrandistiQ tattoo</title>
<link rel="stylesheet" href="admin.css"></head><body>
<div class="top"><strong>BrandistiQ admin</strong><span id="msg" role="status"></span><a href="../" target="_blank">Pogledaj stranicu</a><a href="?a=logout">Odjava</a><button id="save" type="button">Spremi promjene</button></div>
<main id="app"></main>
<script id="d" type="application/json"><?= json_encode($content, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="admin.js"></script></body></html>
