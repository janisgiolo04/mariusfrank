<?php
/**
 * Auto-Index für PDFs im Uploads-Ordner
 * Liest alle .pdf Files und zeigt sie als sortierte Liste
 */

// PDFs lesen
$uploadsDir = __DIR__;
$files = glob($uploadsDir . '/*.pdf');
sort($files);

$pageTitle       = 'Downloads | Marius Frank';
$pageDescription = 'Dokumente und Unterlagen zum Herunterladen.';
?>
<!DOCTYPE html>
<html lang="de-CH">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicons (relativ zur Domain-Root) -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<!-- ===== NAVIGATION ===== -->
<nav class="navbar navbar-expand-lg navbar-mf sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/index.php">
            <img src="/assets/img/logo.png" alt="Marius Frank" class="navbar-logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav"
                aria-expanded="false" aria-label="Navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/index.php">Marius</a></li>
                <li class="nav-item"><a class="nav-link" href="/sport.php">Sport</a></li>
                <li class="nav-item"><a class="nav-link" href="/news.php">News</a></li>
                <li class="nav-item"><a class="nav-link" href="/sponsoren.php">Sponsoren</a></li>
                <li class="nav-item"><a class="nav-link" href="/fan.php">Fan</a></li>
                <li class="nav-item"><a class="nav-link" href="/kontakt.php">Kontakt</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>

<!-- ===== DOWNLOADS / PDF-LISTE ===== -->
<section class="py-5">
    <div class="container" style="max-width: 900px;">
        <h2 class="section-banner-script">Downloads</h2>

        <p class="mt-3" style="max-width:800px;">
            Hier findest du Dokumente und Unterlagen zum Herunterladen.
        </p>

        <?php if (empty($files)): ?>
            <div class="mf-card mt-4 text-center">
                <p class="mb-0" style="color:var(--mf-text-muted);font-style:italic;">
                    Aktuell sind keine Dokumente verfügbar.
                </p>
            </div>
        <?php else: ?>
            <div class="mf-card mt-4">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($files as $file):
                        $fileName     = basename($file);
                        $fileSize     = filesize($file);
                        $fileSizeMB   = round($fileSize / 1024 / 1024, 2);
                        $fileSizeKB   = round($fileSize / 1024, 0);
                        $sizeDisplay  = $fileSize > 1024*1024 ? $fileSizeMB.' MB' : $fileSizeKB.' KB';
                        $fileDate     = date('d.m.Y', filemtime($file));
                        $displayName  = str_replace(['_', '-'], ' ', pathinfo($fileName, PATHINFO_FILENAME));
                    ?>
                        <li class="download-item">
                            <a href="<?= htmlspecialchars($fileName) ?>" target="_blank" rel="noopener" class="download-link">
                                <span class="download-icon">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                </span>
                                <span class="download-info">
                                    <span class="download-name"><?= htmlspecialchars($displayName) ?></span>
                                    <span class="download-meta"><?= $sizeDisplay ?> &middot; <?= $fileDate ?></span>
                                </span>
                                <span class="download-arrow">
                                    <i class="bi bi-download"></i>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</section>

</main>

<!-- ===== FOOTER (minimal) ===== -->
<footer class="footer-mf">
    <div class="container text-center" style="font-size:0.8rem;">
        &copy; <?= date('Y') ?> Marius Frank &middot;
        <a href="/index.php">Startseite</a> &middot;
        <a href="/impressum.php">Impressum</a> &middot;
        <a href="/datenschutz.php">Datenschutz</a>
    </div>
</footer>

<style>
    .download-item {
        border-bottom: 1px dashed rgba(197, 23, 24, 0.3);
        padding: 0;
    }
    .download-item:last-child {
        border-bottom: none;
    }
    .download-link {
        display: flex;
        align-items: center;
        padding: 1rem 0.5rem;
        text-decoration: none;
        color: var(--mf-text);
        transition: all 0.2s ease;
        gap: 1rem;
    }
    .download-link:hover {
        background-color: rgba(197, 23, 24, 0.1);
        color: var(--mf-white);
        padding-left: 1rem;
    }
    .download-icon {
        font-size: 2rem;
        color: var(--mf-red);
        flex-shrink: 0;
    }
    .download-info {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .download-name {
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        font-size: 1rem;
        color: var(--mf-white);
        margin-bottom: 0.25rem;
    }
    .download-meta {
        font-size: 0.85rem;
        color: var(--mf-text-muted);
    }
    .download-arrow {
        font-size: 1.2rem;
        color: var(--mf-red);
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }
    .download-link:hover .download-arrow {
        transform: translateY(2px);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
