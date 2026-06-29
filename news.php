<?php
$pageTitle  = 'News';
$activePage = 'news';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== NEWS / INSTAGRAM FEED ===== -->
<section class="py-5">
    <div class="container">
        <h2 class="section-banner-script">News</h2>

        <p class="mt-3" style="max-width:800px;">
            Folge mir auch auf
            <a href="https://www.instagram.com/marius.frank04/" target="_blank" rel="noopener">Instagram</a>
            für noch mehr News, Trainings-Einblicke und Bilder von den Wettkämpfen.
        </p>

        <div class="mt-5">
            <!-- Elfsight Instagram Feed | Marius -->
            <script src="https://elfsightcdn.com/platform.js" async></script>
            <div class="elfsight-app-04b18edb-55a9-4181-937b-3e8ba58aea2a" data-elfsight-app-lazy></div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
