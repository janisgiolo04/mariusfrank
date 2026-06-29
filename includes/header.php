<?php
/**
 * Header-Include mit Navigation
 * Erwartet: $pageTitle (String) und $activePage (String)
 */
$pageTitle  = $pageTitle  ?? 'Marius Frank';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="de-CH">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Marius Frank - Schwinger aus Luterbach. Eidgenössischer Kranzgewinner.">
    <title><?= htmlspecialchars($pageTitle) ?> | Marius Frank</title>

	<!-- Favicon -->
	<link rel="icon" type="image/x-icon" href="favicon.ico">
	<link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
	<link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Eigene Styles -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVIGATION ===== -->
<nav class="navbar navbar-expand-lg navbar-mf sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/img/logo.png" alt="Marius Frank" class="navbar-logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav"
                aria-expanded="false" aria-label="Navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'marius' ? 'active' : '' ?>" href="index.php">Marius</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'sport' ? 'active' : '' ?>" href="sport.php">Sport</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'news' ? 'active' : '' ?>" href="news.php">News</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'sponsoren' ? 'active' : '' ?>" href="sponsoren.php">Sponsoren</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'fan' ? 'active' : '' ?>" href="fan.php">Fan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'kontakt' ? 'active' : '' ?>" href="kontakt.php">Kontakt</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== MAIN CONTENT START ===== -->
<main>
