<?php
$pageTitle  = 'Sponsoren';
$activePage = 'sponsoren';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== SPONSOREN-STUFEN ===== -->
<section class="py-5">
    <div class="container">
        <h2 class="section-banner-script">Meine Sponsoren und Partner</h2>

        <p class="mt-3" style="max-width:800px;">
            Ein herzliches Dankeschön geht an meine Partner und Sponsoren,
            die mich auf meinem Weg begleiten und unterstützen.
        </p>

        <!-- HAUPTSPONSOR -->
        <div class="sponsor-tier">
            <h3 class="sponsor-tier-title">Hauptsponsor</h3>
            <div class="sponsor-grid sponsor-grid-main">
                <a href="https://www.schenker-storen.com" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/schenker-storen.png" alt="Schenker Storen">
                </a>
            </div>
        </div>

        <!-- SPONSOREN -->
        <div class="sponsor-tier">
            <h3 class="sponsor-tier-title">Sponsoren</h3>
            <div class="sponsor-grid">
                <a href="https://www.spi.ag/" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/spi.png" alt="SPI">
                </a>
                <a href="https://www.probon.ch" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/probon.png" alt="Probon">
                </a>
            </div>
        </div>

        <!-- PARTNER -->
        <div class="sponsor-tier">
            <h3 class="sponsor-tier-title">Partner</h3>
            <div class="sponsor-grid">
                <a href="https://www.absolut-sport-outlet.ch" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/sport-outlet.png" alt="Sport Outlet">
                </a>
                <a href="https://continuum-strength.ch" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/continuum-strength.png" alt="Continuum Strength">
                </a>
            </div>
        </div>

        <!-- VEREINE & VERBÄNDE -->
        <div class="sponsor-tier">
            <h3 class="sponsor-tier-title">Vereine &amp; Verbände</h3>
            <div class="sponsor-grid">
                <a href="https://www.schwingklub-solothurn.ch/" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/schwingklub-solothurn.png" alt="Schwingklub Solothurn">
                </a>
                <a href="https://nwsv.esv.ch/home/" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/nwsv.png" alt="Nordwestschweizer Schwingerverband">
                </a>
                <a href="https://arls.esv.ch/" target="_blank" rel="noopener" class="sponsor-card">
                    <img src="assets/img/sponsors/esv.png" alt="Eidgenössischer Schwingerverband">
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== CALL TO ACTION ===== -->
<section class="py-5 section-dark">
    <div class="container">
        <div class="row g-4 align-items-center">

            <!-- Linke Seite: CTA-Text -->
            <div class="col-lg-7">
                <h3 style="font-size:2rem;">INTERESSIERT AN EINER ZUSAMMENARBEIT?</h3>
                <p class="mt-3" style="max-width:600px;">
					Gerne sende ich Ihnen mein Präsentationsdossier zu oder bespreche die Möglichkeiten in einem persönlichen Gespräch.
                </p>
                <a href="kontakt.php" class="btn-mf mt-3">Kontaktformular</a>
            </div>

            <!-- Rechte Seite: Management-Kontakt -->
            <div class="col-lg-5">
                <div class="mf-card">
                    <div class="mf-card-header">KONTAKT</div>
                    <h4 style="font-size:1.2rem;margin-bottom:0.25rem;">GLOBAL SPORT MANAGEMENT GmbH</h4>
                    <p class="mb-1">Postgasse 1</p>
                    <p class="mb-3">CH-3272 Walperswil</p>
					<p class="mb-2">
						<i class="bi bi-telephone-fill" style="color:var(--mf-red);margin-right:0.5rem;"></i>
						<a href="tel:+41325057878">+41 32 505 78 78</a>
					</p>
					<p class="mb-2">
						<i class="bi bi-envelope-fill" style="color:var(--mf-red);margin-right:0.5rem;"></i>
						<a href="mailto:info@globalsport.management">info@globalsport.management</a>
					</p>
					<p class="mb-0">
						<i class="bi bi-globe" style="color:var(--mf-red);margin-right:0.5rem;"></i>
						<a href="https://globalsport.management" target="_blank" rel="noopener">globalsport.management</a>
					</p>
                </div>
            </div>

        </div>
    </div>
</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
