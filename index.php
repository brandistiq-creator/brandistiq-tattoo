<?php
$c = json_decode((string)@file_get_contents(__DIR__ . '/data/content.json'), true);
if (!is_array($c)) { $c = ['site' => [], 'products' => []]; }
$s = isset($c['site']) && is_array($c['site']) ? $c['site'] : [];
$P = isset($c['products']) && is_array($c['products']) ? array_values($c['products']) : [];
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function g($a, $k, $d = '') { return isset($a[$k]) && is_scalar($a[$k]) ? $a[$k] : $d; }
function lst($a, $k) { return isset($a[$k]) && is_array($a[$k]) ? $a[$k] : []; }
function media($p) { return preg_match('~^uploads/[A-Za-z0-9._-]+$~', (string)$p) ? $p : ''; }
function brand($b) { $e = h($b); $i = strpos($e, 'Q'); return $i === false ? $e : substr($e, 0, $i) . '<i>Q</i>' . substr($e, $i + 1); }
$pub = [];
foreach ($P as $p) {
  $pay = g($p, 'pay');
  $pub[] = ['name' => g($p, 'name'), 'price' => g($p, 'price'), 'desc' => g($p, 'desc'), 'img' => media(g($p, 'img')),
            'list' => array_values(array_filter(lst($p, 'list'), 'is_string')), 'pay' => preg_match('~^https://~i', $pay) ? $pay : ''];
}
$vid = media(g($s, 'heroVideo')); $poster = media(g($s, 'heroPoster'));
?><!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="utf-8">
<title><?= h(g($s, 'title', 'BrandistiQ tattoo')) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="<?= h(g($s, 'metaDesc')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,500;0,6..96,700;1,6..96,500&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top"><div class="wrap">
<a class="logo" href="#vrh"><?= brand(g($s, 'brand', 'BrandistiQ tattoo')) ?></a>
<nav aria-label="Glavna navigacija"><a class="hide" href="#kolekcija">Kolekcija</a><a class="hide" href="#upute">Upute</a><a class="hide" href="#pitanja">Pitanja</a><a class="btn" href="#kolekcija" style="min-height:42px;padding:.45rem 1.2rem;color:var(--on-wine)">Naruči</a></nav>
</div></header>
<main id="vrh">
<div class="hero">
<?php if ($vid): ?><video id="hv" autoplay muted loop playsinline<?= $poster ? ' poster="' . h($poster) . '"' : '' ?>><source src="<?= h($vid) ?>"></video><?php endif; ?>
<div class="wrap">
<h1><?= h(g($s, 'heroTitle')) ?></h1>
<p><?= h(g($s, 'heroText')) ?></p>
<div class="row"><a class="btn" href="#kolekcija"><?= h(g($s, 'btn1')) ?></a><a class="btn ghost" href="#upute"><?= h(g($s, 'btn2')) ?></a></div>
</div></div>
<div class="strip"><div class="wrap"><ul><?php foreach (lst($s, 'strip') as $x): ?><li><?= h($x) ?></li><?php endforeach; ?></ul></div></div>
<section id="kolekcija"><div class="wrap">
<h2><?= h(g($s, 'collTitle')) ?></h2>
<p class="lead"><?= h(g($s, 'collLead')) ?></p>
<div class="grid" id="grid">
<?php foreach ($P as $i => $p): $img = media(g($p, 'img')); ?>
<article class="card">
<button type="button" class="ph<?= $img ? '' : ' noimg' ?>" data-i="<?= $i ?>" aria-label="Otvori detalje: <?= h(g($p, 'name')) ?>">
<?php if ($img): ?><img src="<?= h($img) ?>" alt="Tattoo naljepnica <?= h(g($p, 'name')) ?>" loading="lazy"><?php endif; ?>
<?php if (g($p, 'tag')): ?><span class="tag"><?= h(g($p, 'tag')) ?></span><?php endif; ?>
</button>
<div class="info"><h3><?= h(g($p, 'name')) ?></h3><p class="meta">Privremena tattoo naljepnica</p>
<div class="buy"><span class="price"><?= h(g($p, 'price')) ?></span><button type="button" class="btn" data-i="<?= $i ?>">Naruči</button></div></div>
</article>
<?php endforeach; ?>
</div>
</div></section>
<section class="how" id="upute"><div class="wrap">
<h2><?= h(g($s, 'howTitle')) ?></h2>
<p class="lead"><?= h(g($s, 'howLead')) ?></p>
<ol class="steps"><?php foreach (lst($s, 'steps') as $x): ?><li><h3><?= h(g($x, 'title')) ?></h3><p><?= h(g($x, 'text')) ?></p></li><?php endforeach; ?></ol>
</div></section>
<section id="pitanja"><div class="wrap">
<h2><?= h(g($s, 'faqTitle')) ?></h2>
<div class="faq"><?php foreach (lst($s, 'faq') as $x): ?><details><summary><?= h(g($x, 'q')) ?></summary><p><?= h(g($x, 'a')) ?></p></details><?php endforeach; ?></div>
</div></section>
</main>
<footer><div class="wrap">
<div><div class="logo" style="font-size:1.6rem"><?= brand(g($s, 'brand')) ?></div><p><?= h(g($s, 'footerText')) ?></p></div>
<div><p>Kontakt: <?= h(g($s, 'email')) ?></p><p>Instagram: <?= h(g($s, 'instagram')) ?></p></div>
<small><?= h(g($s, 'copyright')) ?></small>
</div></footer>
<dialog id="dlg" aria-label="Detalji proizvoda"></dialog>
<script id="pd" type="application/json"><?= json_encode(['p' => $pub, 'order' => g($s, 'orderBtn', 'Naruči i plati karticom'), 'secure' => g($s, 'secureNote')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="assets/shop.js"></script>
</body>
</html>
