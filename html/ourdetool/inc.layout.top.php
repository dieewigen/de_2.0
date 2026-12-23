<?php
/**
 * Layout-Kopf: Doctype, <head>, Sidebar-Navigation, öffnet <main>.
 *
 * Erwartet, dass det_userdata.inc.php (Auth) bereits eingebunden wurde.
 * Optionale Variablen vor dem Include setzen:
 *   $page_title      – Seitentitel (Plain-Text)
 *   $active_nav      – Nav-Schlüssel aus inc.nav.php (Default: per Script-Name)
 *   $page_head_extra – zusätzliches rohes HTML für den <head> (Scripte/Styles)
 *   $layout_base     – Pfad-Präfix zum ourdetool-Root für Seiten in
 *                      Unterordnern (z.B. '../' aus comparetool/)
 *
 * Abschluss der Seite mit include "inc.layout.bottom.php".
 */
if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}
$GLOBALS['__layout_t0'] = microtime(true);

// Runtime-Info für die Sidebar-Fußzeile (rein lokal, keine DB-Abfrage).
$det_php_version = PHP_VERSION;
$det_server_raw = (string)($_SERVER['SERVER_SOFTWARE'] ?? '');
$det_webserver = '';
if (function_exists('apache_get_version')) { // nur unter mod_php vorhanden
    $det_webserver = (string)apache_get_version();
}
if ($det_webserver === '') {
    $det_webserver = $det_server_raw; // Fallback, z. B. Apache mit PHP-FPM
}
if (preg_match('~Apache/(\d+(?:\.\d+)*)~i', $det_webserver, $det_m)) {
    $det_webserver = 'Apache ' . $det_m[1]; // "Apache/2.4.58 (Win64)" wird zu "Apache 2.4.58"
} elseif ($det_webserver === '' || stripos($det_webserver, 'Development Server') !== false) {
    $det_webserver = '–'; // PHP-Built-in-Server oder kein Apache
}
// DB-Version nur aus der bestehenden Verbindung lesen, kein eigener Verbindungsaufbau:
$det_db_version = '';
if (($GLOBALS['dbi'] ?? null) instanceof \mysqli) {
    $det_db_raw = (string)mysqli_get_server_info($GLOBALS['dbi']);
    if (preg_match('~^5\.5\.5-(\d+(?:\.\d+)*)~', $det_db_raw, $det_m)) {
        // MariaDB mit Kompatibilitätspräfix ("5.5.5-10.5.18-MariaDB"): zweiter Teil zählt
        $det_db_version = 'MariaDB ' . $det_m[1];
    } elseif (preg_match('~^(\d+(?:\.\d+)*)~', $det_db_raw, $det_m)) {
        $det_db_version = (stripos($det_db_raw, 'mariadb') !== false ? 'MariaDB ' : 'MySQL ') . $det_m[1];
    } else {
        $det_db_version = $det_db_raw;
    }
}
$det_footer_tip = implode("\n", array_filter([
    $det_server_raw !== '' ? 'Server: ' . $det_server_raw : '',
    'SAPI: ' . php_sapi_name(),
    'Zeit: ' . date('Y-m-d H:i') . ' (' . date_default_timezone_get() . ', UTC' . date('P') . ')',
    'Limits: memory_limit ' . ini_get('memory_limit')
        . ', max_execution_time ' . ini_get('max_execution_time')
        . ', upload_max_filesize ' . ini_get('upload_max_filesize'),
]));

$nav_groups = include __DIR__ . '/inc.nav.php';
$page_title = $page_title ?? 'Admintool';
$layout_base = $layout_base ?? '';

if (!isset($active_nav)) {
    $active_nav = '';
    $script_base = basename($_SERVER['SCRIPT_NAME'] ?? '');
    foreach ($nav_groups as $nav_items) {
        foreach ($nav_items as $nav_key => $nav_item) {
            if (strtok($nav_item[0], '?') === $script_base) {
                $active_nav = $nav_key;
                break 2;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?> – DE Admintool</title>
<link rel="stylesheet" href="<?= $layout_base ?>adm.css">
<script src="<?= $layout_base ?>adm.js" defer></script>
<?= $page_head_extra ?? '' ?>
</head>
<body>
<div class="layout">
<aside class="sidebar">
  <div class="sidebar-brand"><a href="<?= $layout_base ?>index.php">DE&nbsp;<span>Admintool</span></a></div>
  <nav class="sidebar-nav">
<?php foreach ($nav_groups as $nav_group => $nav_items): ?>
    <div class="nav-group">
      <div class="nav-group-title"><?= $nav_group ?></div>
<?php foreach ($nav_items as $nav_key => $nav_item): ?>
      <a href="<?= $layout_base . $nav_item[0] ?>"<?= $nav_key === $active_nav ? ' class="active" aria-current="page"' : '' ?>><?= $nav_item[1] ?></a>
<?php endforeach; ?>
    </div>
<?php endforeach; ?>
  </nav>
  <div class="sidebar-user">
    <?= htmlspecialchars($det_username ?? '') ?><br>
    <span class="dim">Level <?= (int)($det_userlevel ?? 0) ?></span>
  </div>
  <div class="sidebar-versions" title="<?= htmlspecialchars($det_footer_tip) ?>">
    PHP <?= htmlspecialchars($det_php_version) ?> &middot; <?= htmlspecialchars($det_webserver) ?><?= $det_db_version !== '' ? ' &middot; ' . htmlspecialchars($det_db_version) : '' ?>
  </div>
</aside>
<main class="main">
<h1 class="page-title"><?= htmlspecialchars($page_title) ?></h1>
