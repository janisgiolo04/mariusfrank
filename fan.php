<?php
$pageTitle  = 'Fan';
$activePage = 'fan';

// --- Form-Handling ---
$formResult = null;
$errors     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'fanclub') {
    require_once __DIR__ . '/includes/form_handler.php';
    $config  = require __DIR__ . '/config/config.php';
    $handler = new FormHandler($config);
    $handler->handleFanclub($_POST);

    if ($handler->success) {
        // Erfolgreich gesendet -> Redirect mit Erfolgs-Flag
        // (verhindert dass F5 das Formular nochmal abschickt)
        header('Location: fan.php?sent=1#formular');
        exit;
    }

    $formResult = false;
    $errors     = $handler->errors;
}

// Erfolg-Anzeige nach Redirect
if (isset($_GET['sent']) && $_GET['sent'] === '1') {
    $formResult = true;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- ============================================ -->
<!-- ABSCHNITT 1: FANCLUB                          -->
<!-- ============================================ -->
<section class="py-5">
    <div class="container">
        <h2 class="section-banner-script">Fanclub</h2>

        <div class="row g-5 mt-3">
            <!-- Linke Seite: Beschrieb -->
            <div class="col-lg-5">
                <h3 style="font-size:1.5rem;">Werde Teil meines Fanclubs!</h3>
                <p>
                    Als Mitglied meines Fanclubs bist du ganz nah dran am Geschehen.
                    Du erhältst exklusive Einblicke, News aus erster Hand und
                    begleitest mich auf meinem Weg durch die Schwingsaison.
                </p>
                <p>
                    Jahresbeiträge:<br>
		    Jährlich: 30.- CHF<br>
		    Einmalig: 300.- CHF
                </p>
            </div>

            <!-- Rechte Seite: Anmelde-Formular -->
            <div class="col-lg-7">
                <div class="mf-card">
                    <div class="mf-card-header">MITGLIEDSCHAFT BEANTRAGEN</div>

                    <?php if ($formResult === true): ?>
                        <div class="alert-mf-success">
                            <strong>Vielen Dank für deine Anmeldung!</strong><br>
                            Wir haben deine Anfrage erhalten und melden uns bald bei dir.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert-mf-error">
                            <strong>Bitte korrigiere folgende Punkte:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($formResult !== true): ?>
                    <form method="POST" action="fan.php#formular" class="form-mf" id="formular">
                        <input type="hidden" name="form_type" value="fanclub">
                        <input type="hidden" name="form_start" value="<?= time() ?>">

                        <!-- Honeypot-Feld (unsichtbar) -->
                        <div style="position:absolute;left:-9999px;" aria-hidden="true">
                            <label>Bitte nicht ausfüllen:
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </label>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Vorname *</label>
                                <input type="text" class="form-control" name="vorname"
                                       value="<?= htmlspecialchars($_POST['vorname'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nachname *</label>
                                <input type="text" class="form-control" name="nachname"
                                       value="<?= htmlspecialchars($_POST['nachname'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label">Strasse / Nr. *</label>
                                <input type="text" class="form-control" name="strasse"
                                       value="<?= htmlspecialchars($_POST['strasse'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Geburtstag</label>
                                <input type="date" class="form-control" name="geburtstag"
                                       value="<?= htmlspecialchars($_POST['geburtstag'] ?? '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">PLZ *</label>
                                <input type="text" class="form-control" name="plz"
                                       value="<?= htmlspecialchars($_POST['plz'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Ort *</label>
                                <input type="text" class="form-control" name="ort"
                                       value="<?= htmlspecialchars($_POST['ort'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">E-Mail *</label>
                                <input type="email" class="form-control" name="email"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telefon</label>
                                <input type="tel" class="form-control" name="telefon"
                                       value="<?= htmlspecialchars($_POST['telefon'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Nachricht (optional)</label>
                                <textarea class="form-control" name="nachricht" rows="3"><?= htmlspecialchars($_POST['nachricht'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <p style="font-size:0.85rem;color:var(--mf-text-muted);">
                                    Mit dem Absenden erklärst du dich einverstanden, dass deine
                                    Daten zur Bearbeitung deiner Anfrage verwendet werden.
                                </p>
                                <button type="submit" class="btn-mf">Anmelden</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- ABSCHNITT 2: FANSHOP                          -->
<!-- ============================================ -->
<section class="py-5 section-dark">
    <div class="container">
        <h2 class="section-banner-script">Fanshop</h2>

        <p class="mt-3" style="max-width:800px;">
            Fan-Artikel und Autogrammkarten sind auch <strong>ohne Mitgliedschaft im Fanclub</strong>
            erhältlich. Klicke auf einen Artikel und sende mir deine Bestellung – ich melde mich
            schnellstmöglich bei dir mit Versand-Infos und Zahlungsdetails.
        </p>

        <div class="row g-4 mt-2">

            <!-- Kachel 1: Cap -->
            <div class="col-md-6">
                <a href="mailto:fanclub@mariusfrank.ch?subject=Bestellung%20Cap&body=Hoi%20Marius%2C%0A%0AIch%20m%C3%B6chte%20gerne%20eine%20Cap%20bestellen.%0A%0AAnzahl%3A%20%0A%0AName%3A%20%0AAdresse%3A%20%0APLZ%2FOrt%3A%20%0A%0AVielen%20Dank%21"
                   class="shop-card">
                    <div class="shop-card-img">
                        <img src="assets/img/shop/cap.jpg" alt="Cap">
                    </div>
                    <div class="shop-card-body">
                        <h4 class="shop-card-title">Cap</h4>
                        <div class="shop-card-price">CHF 25.–</div>
                    </div>
                </a>
            </div>

            <!-- Kachel 2: T-Shirt -->
            <div class="col-md-6">
                <a href="mailto:fanclub@mariusfrank.ch?subject=Bestellung%20T-Shirt&body=Hoi%20Marius%2C%0A%0AIch%20m%C3%B6chte%20gerne%20ein%20T-Shirt%20bestellen.%0A%0AGr%C3%B6sse%20%28S%2FM%2FL%2FXL%2FXXL%29%3A%20%0AAnzahl%3A%20%0A%0AName%3A%20%0AAdresse%3A%20%0APLZ%2FOrt%3A%20%0A%0AVielen%20Dank%21"
                   class="shop-card">
                    <div class="shop-card-img">
                        <img src="assets/img/shop/tshirt.jpg" alt="T-Shirt">
                    </div>
                    <div class="shop-card-body">
                        <h4 class="shop-card-title">T-Shirt</h4>
                        <div class="shop-card-price">CHF 35.–</div>
                    </div>
                </a>
            </div>

            <!-- Kachel 3: Schneidbretter -->
            <div class="col-md-6">
                <a href="mailto:fanclub@mariusfrank.ch?subject=Bestellung%20Schneidbrett&body=Hoi%20Marius%2C%0A%0AIch%20m%C3%B6chte%20gerne%20ein%20Schneidbrett%20bestellen.%0A%0AGr%C3%B6sse%20%28gross%2Fklein%29%3A%20%0AAnzahl%3A%20%0A%0AName%3A%20%0AAdresse%3A%20%0APLZ%2FOrt%3A%20%0A%0AVielen%20Dank%21"
                   class="shop-card">
                    <div class="shop-card-img">
                        <img src="assets/img/shop/schneidbretter.jpg" alt="Schneidbretter">
                    </div>
                    <div class="shop-card-body">
                        <h4 class="shop-card-title">Schneidbrett</h4>
                        <div class="shop-card-price">
                            <span>Gross: CHF 20.–</span><br>
                            <span>Klein: CHF 10.–</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Kachel 4: Autogrammkarte (ohne Bild) -->
            <div class="col-md-6">
                <div class="shop-card shop-card-info">
                    <div class="shop-card-img shop-card-img-text">
                        <div class="text-center">
                            <i class="bi bi-pen" style="font-size:3rem;color:var(--mf-red);"></i>
                            <h4 class="mt-3" style="color:var(--mf-white);font-size:1.5rem;">AUTOGRAMM&shy;KARTE</h4>
                        </div>
                    </div>
                    <div class="shop-card-body">
                        <p class="shop-card-desc">
                            Wenn du eine signierte Autogrammkarte möchtest, schick mir einfach ein vorfrankiertes C5-Couvert an folgende Adresse:
                        </p>
                        <div class="shop-card-address">
                            <strong>Fanclub Marius Frank</strong><br>
                            Schachenstrasse 11<br>
                            4542 Luterbach
                        </div>
                        <div class="shop-card-price" style="font-size:0.9rem;">Gratis &middot; signiert</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
