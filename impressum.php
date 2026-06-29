<?php
$pageTitle  = 'Impressum';
$activePage = '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width: 900px;">
        <h2 class="section-banner-script">Impressum</h2>

        <div class="mf-card mt-4">
            <div class="mf-card-header">VERANTWORTLICH FÜR DEN INHALT</div>
            <p class="mb-0">
                <strong>Marius Frank</strong><br>
                Schwinger<br>
                Kanalweg 11<br>
                4542 Luterbach<br>
                Schweiz
            </p>
        </div>

        <div class="mf-card mt-4">
            <div class="mf-card-header">MANAGEMENT &amp; ANFRAGEN</div>
            <p class="mb-0">
                <strong>Global Sport Management GmbH</strong><br>
                Gérard Scheidegger<br>
                Postgasse 1<br>
                CH-3272 Walperswil<br>
                Schweiz<br>
                <br>
                <i class="bi bi-telephone-fill" style="color:var(--mf-red);margin-right:0.5rem;"></i>
                <a href="tel:+41796327878">+41 79 632 78 78</a><br>
                <i class="bi bi-envelope-fill" style="color:var(--mf-red);margin-right:0.5rem;"></i>
                <a href="mailto:gs@globalsport.management">gs@globalsport.management</a><br>
                <i class="bi bi-globe" style="color:var(--mf-red);margin-right:0.5rem;"></i>
                <a href="https://globalsport.management" target="_blank" rel="noopener">globalsport.management</a>
            </p>
        </div>

        <div class="mf-card mt-4">
            <div class="mf-card-header">BETREIBER DER WEBSITE</div>
            <p class="mb-0">
                <strong>Janis Giolo</strong><br>
                Rüttibachweg 2b<br>
                4542 Luterbach<br>
                Schweiz
            </p>
        </div>

        <div class="mf-card mt-4">
            <div class="mf-card-header">HAFTUNGSAUSSCHLUSS</div>
            <p>
                Der Autor übernimmt keinerlei Gewähr hinsichtlich der inhaltlichen
                Richtigkeit, Genauigkeit, Aktualität, Zuverlässigkeit und
                Vollständigkeit der Informationen. Haftungsansprüche gegen den Autor
                wegen Schäden materieller oder immaterieller Art, welche aus dem
                Zugriff oder der Nutzung bzw. Nichtnutzung der veröffentlichten
                Informationen, durch Missbrauch der Verbindung oder durch technische
                Störungen entstanden sind, werden ausgeschlossen.
            </p>
            <p class="mb-0">
                Alle Angebote sind unverbindlich. Der Autor behält es sich
                ausdrücklich vor, Teile der Seiten oder das gesamte Angebot ohne
                besondere Ankündigung zu verändern, zu ergänzen, zu löschen oder
                die Veröffentlichung zeitweise oder endgültig einzustellen.
            </p>
        </div>

        <div class="mf-card mt-4">
            <div class="mf-card-header">HAFTUNG FÜR LINKS</div>
            <p class="mb-0">
                Verweise und Links auf Webseiten Dritter liegen ausserhalb unseres
                Verantwortungsbereichs. Es wird jegliche Verantwortung für solche
                Webseiten abgelehnt. Der Zugriff und die Nutzung solcher Webseiten
                erfolgen auf eigene Gefahr des jeweiligen Nutzers.
            </p>
        </div>

        <div class="mf-card mt-4">
            <div class="mf-card-header">URHEBERRECHTE</div>
            <p class="mb-0">
                Die Urheber- und alle anderen Rechte an Inhalten, Bildern, Fotos
                oder anderen Dateien auf dieser Website gehören ausschliesslich
                Marius Frank oder den speziell genannten Rechteinhabern. Für die
                Reproduktion jeglicher Elemente ist die schriftliche Zustimmung
                der Urheberrechtsträger im Voraus einzuholen.
                <br><br>
                Fotos: Oliver Jenni, Pascale Alpiger, Lorenz Reifler, Marc Schuhmacher.
            </p>
        </div>

        <p class="mt-4" style="font-size: 0.85rem; color: var(--mf-text-muted);">
            Stand: <?= date('d.m.Y') ?>
        </p>

        <p class="mt-4">
            <a href="datenschutz.php" style="color: var(--mf-red);">
                → Zur Datenschutzerklärung
            </a>
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
