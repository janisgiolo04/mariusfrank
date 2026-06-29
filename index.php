<?php
$pageTitle  = 'Über mich';
$activePage = 'marius';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 style="font-size:5rem;color:var(--mf-red);margin-bottom:-1rem;line-height:1;">MARIUS</h1>
                <h1 style="font-size:5rem;color:var(--mf-white);line-height:1;">FRANK</h1>
                <p class="lead" style="color:var(--mf-text);max-width:500px;margin-top:1rem;">
                    "Vo nüt chunt nüt"
                </p>
                <div class="mt-4">
                    <a href="sport.php" class="btn-mf me-2 mb-2">Meine Erfolge</a>
                    <a href="fan.php" class="btn-mf-outline mb-2">Fanclub</a>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <img src="assets/img/hero.jpg" alt="Marius Frank" class="hero-image">
            </div>
        </div>
    </div>
</section>

<!-- ===== SCHWINGEN - MEINE LEIDENSCHAFT ===== -->
<section class="py-5 section-dark">
    <div class="container">
        <h2 class="section-banner-script">Schwingen – meine Leidenschaft</h2>

        <div class="row g-4 mt-3">
            <div class="col-md-6">
                <p>
                    Der Schwingsport begleitet mich schon mein ganzes Leben lang.
                    Im Alter von 8 Jahren entdeckte ich den Nationalsport und das
                    Feuer liess mich nicht mehr los. Der Schwingsport packte mich
                    mit all seinen Facetten. Das faire Kräftemessen Mann gegen Mann,
                    die Kameradschaft und das Pflegen von Traditionen.
                </p>
                <p>
                    Mit 17 Jahren gewann ich meinen ersten Kranz und von da an
                    ging es Schritt für Schritt weiter.
                </p>
                <p>
                    Der Kranzgewinn am Eidgenössischen Schwing- und Älplerfest
                    in Mollis war eine einzigartige Erfahrung, die von einem
                    anspruchsvollen Weg voller Herausforderungen geprägt war.
                    Auch der Sieg am Aargauer Kantonalschwingfest und die ganze
                    Saison 2025 machen mich sehr stolz und stellen einen grossen
                    Meilenstein in meiner Karriere dar.
                </p>
            </div>

            <div class="col-md-6">
                <img src="assets/img/action1.jpg" alt="Marius Frank in Aktion"
                     class="img-fluid" style="border: 8px solid var(--mf-white); border-radius: 2px;">
            </div>
        </div>
    </div>
</section>

<!-- ===== ÜBER MICH ===== -->
<section class="py-5">
    <div class="container">
        <h2 class="section-banner-script">Über mich</h2>

        <div class="row g-4 mt-3">
            <!-- Portrait-Karte -->
            <div class="col-lg-4">
                <div class="mf-card h-100">
                    <div class="mf-card-header">PORTRAIT</div>
                    <dl class="mb-0">
                        <dt>Wohnort</dt>
                        <dd>Luterbach</dd>

                        <dt>Geburtsdatum</dt>
                        <dd>08.10.2004</dd>

                        <dt>Beruf</dt>
                        <dd>Student (Geschichte &amp; Sport)</dd>

                        <dt>Schwinge seit</dt>
                        <dd>2012</dd>

                        <dt>Lieblingsgericht</dt>
                        <dd>Pizza</dd>

                        <dt>Grösse / Gewicht</dt>
                        <dd>1.98 m / 118 kg</dd>

                        <dt>Vorbilder</dt>
                        <dd>Bruno Gisler, Matthias Sempach</dd>
                    </dl>
                </div>
            </div>

            <!-- Mein Weg -->
            <div class="col-lg-4">
                <div class="mf-card h-100">
                    <div class="mf-card-header">MEIN WEG</div>
                    <p>
                        Aufgewachsen bin ich in Luterbach mit meiner Schwester
                        Adrienne. Bereits als Kind war ich sehr aktiv und probierte
                        verschiedene Sportarten aus. Lange war ich auch in der
                        JUBLA aktiv.
                    </p>
                    <p>
                        Nach der Primarschule besuchte ich die Sek P und verbrachte
                        das neunte Schuljahr am Gymnasium. Anschliessend entschied
                        ich mich für eine Lehre als «Kaufmann EFZ Treuhand/Immobilien»
                        mit Berufsmatura.
                    </p>
                    <p>
                        Anschliessend absolvierte ich die Passerelle und begann
                        im Herbst 2024 mein Studium an der Universität Bern.
                    </p>
                </div>
            </div>

            <!-- Ziele -->
            <div class="col-lg-4">
                <div class="mf-card h-100">
                    <div class="mf-card-header">MEINE ZIELE</div>
                    <p>
                        Nach der sehr erfolgreichen Saison 2025 sind meine Ziele
                        an diese starken Leistungen anzuknüpfen. Neben meiner
                        Tätigkeit als Student an der Universität Bern möchte
                        ich mich noch intensiver dem Schwingsport widmen.
                    </p>
                    <p>
                        Meine Zielsetzung ist klar: Mich von Jahr zu Jahr
                        verbessern, bis ganz nach oben. Konkret möchte ich in
                        diesem Jahr meinen Kranzfestsieg bestätigen und am
                        prestige&shy;trächtigen Kilchberger-Schwinget eine gute
                        Leistung zeigen.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
