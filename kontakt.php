<?php
$pageTitle  = 'Kontakt';
$activePage = 'kontakt';

// --- Form-Handling ---
$formResult = null;
$errors     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'kontakt') {
    require_once __DIR__ . '/includes/form_handler.php';
    $config  = require __DIR__ . '/config/config.php';
    $handler = new FormHandler($config);
    $handler->handleKontakt($_POST);

    if ($handler->success) {
        // Erfolgreich gesendet -> Redirect mit Erfolgs-Flag
        // (verhindert dass F5 das Formular nochmal abschickt)
        header('Location: kontakt.php?sent=1');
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

<!-- ===== KONTAKT ===== -->
<section class="py-5">
    <div class="container">
        <h2 class="section-banner-script">Kontakt</h2>

        <div class="row g-5 mt-3 align-items-stretch">

            <!-- ===== BILD LINKS ===== -->
            <div class="col-lg-5">
                <div class="kontakt-bild-wrapper">
                    <img src="assets/img/kontakt-bild.jpg"
                         alt="Marius Frank"
                         class="kontakt-bild">
                </div>
            </div>

            <!-- ===== KONTAKT-FORMULAR RECHTS ===== -->
            <div class="col-lg-7">
                <div class="mf-card">
                    <div class="mf-card-header">NACHRICHT SENDEN</div>

                    <p>Für Sponsoring-Anfragen, Medienanfragen oder sonstige Fragen.</p>

                    <?php if ($formResult === true): ?>
                        <div class="alert-mf-success">
                            <strong>Danke für deine Nachricht!</strong><br>
                            Wir haben deine Anfrage erhalten und melden uns baldmöglichst bei dir.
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
                    <form method="POST" action="kontakt.php" class="form-mf">
                        <input type="hidden" name="form_type" value="kontakt">
                        <input type="hidden" name="form_start" value="<?= time() ?>">

                        <!-- Honeypot -->
                        <div style="position:absolute;left:-9999px;" aria-hidden="true">
                            <label>Bitte nicht ausfüllen:
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </label>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name *</label>
                                <input type="text" class="form-control" name="name"
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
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
                            <div class="col-md-6">
                                <label class="form-label">Anliegen</label>
                                <select class="form-select" name="betreff">
                                    <option value="">Bitte wählen...</option>
                                    <option>Sponsoring-Anfrage</option>
                                    <option>Medienanfrage</option>
                                    <option>Event / Auftritt</option>
                                    <option>Allgemein</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Nachricht *</label>
                                <textarea class="form-control" name="nachricht" rows="6" required><?= htmlspecialchars($_POST['nachricht'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <p style="font-size:0.85rem;color:var(--mf-text-muted);">
                                    Mit dem Absenden erklärst du dich einverstanden, dass deine
                                    Daten zur Bearbeitung deiner Anfrage verwendet werden.
                                </p>
                                <button type="submit" class="btn-mf">Nachricht senden</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
