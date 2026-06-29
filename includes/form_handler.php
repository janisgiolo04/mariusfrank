<?php
/**
 * ============================================
 * FORM HANDLER
 * ============================================
 * Verarbeitet Formulare (Fanclub + Kontakt)
 * Validierung, Spam-Schutz, Mail-Versand
 */

require_once __DIR__ . '/mailer.php';

class FormHandler {

    private $config;
    private $mailer;
    public  $errors = [];
    public  $success = false;

    public function __construct($config) {
        $this->config = $config;
        $this->mailer = new GraphMailer($config);
    }

    /**
     * Fanclub-Anmeldung verarbeiten
     */
    public function handleFanclub($post) {
        // --- Spam-Checks ---
        if (!$this->passesSpamCheck($post)) {
            $this->errors[] = 'Das Formular konnte nicht verarbeitet werden.';
            return false;
        }

        // --- Validierung ---
        $vorname  = trim($post['vorname']  ?? '');
        $nachname = trim($post['nachname'] ?? '');
        $email    = trim($post['email']    ?? '');
        $strasse  = trim($post['strasse']  ?? '');
        $plz      = trim($post['plz']      ?? '');
        $ort      = trim($post['ort']      ?? '');
        $telefon  = trim($post['telefon']  ?? '');
        $geburtstag = trim($post['geburtstag'] ?? '');
        $nachricht  = trim($post['nachricht']  ?? '');

        if ($vorname === '')  $this->errors[] = 'Bitte Vorname angeben.';
        if ($nachname === '') $this->errors[] = 'Bitte Nachname angeben.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Bitte gueltige E-Mail angeben.';
        }
        if ($strasse === '' || $plz === '' || $ort === '') {
            $this->errors[] = 'Bitte vollstaendige Adresse angeben.';
        }

        if (!empty($this->errors)) return false;

        // --- Mail zusammenbauen ---
        $subject = "Neue Fanclub-Anmeldung: {$vorname} {$nachname}";
        $body = $this->buildHtmlMail('Neue Fanclub-Anmeldung', [
            'Vorname'       => $vorname,
            'Nachname'      => $nachname,
            'E-Mail'        => $email,
            'Telefon'       => $telefon,
            'Strasse'       => $strasse,
            'PLZ / Ort'     => "{$plz} {$ort}",
            'Geburtstag'    => $geburtstag,
            'Nachricht'     => $nachricht,
        ]);

        $sent = $this->mailer->sendMail(
            $this->config['mail']['recipients']['fanclub'],
            $subject,
            $body,
            $email
        );

        if (!$sent) {
            $this->errors[] = 'Mail konnte nicht versendet werden. Bitte spaeter erneut versuchen.';
            return false;
        }

        // --- Bestaetigungs-Mail an Absender ---
        if (!empty($this->config['mail']['send_confirmation'])) {
            $this->sendConfirmation($email, $vorname, 'fanclub');
        }

        $this->success = true;
        return true;
    }

    /**
     * Kontaktformular verarbeiten
     */
    public function handleKontakt($post) {
        if (!$this->passesSpamCheck($post)) {
            $this->errors[] = 'Das Formular konnte nicht verarbeitet werden.';
            return false;
        }

        $name     = trim($post['name']     ?? '');
        $email    = trim($post['email']    ?? '');
        $telefon  = trim($post['telefon']  ?? '');
        $betreff  = trim($post['betreff']  ?? '');
        $nachricht = trim($post['nachricht'] ?? '');

        if ($name === '') $this->errors[] = 'Bitte Name angeben.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Bitte gueltige E-Mail angeben.';
        }
        if ($nachricht === '') $this->errors[] = 'Bitte Nachricht eingeben.';

        if (!empty($this->errors)) return false;

        $subject = "Kontaktanfrage mariusfrank.ch: " . ($betreff ?: 'Allgemein');
        $body = $this->buildHtmlMail('Neue Kontaktanfrage', [
            'Name'      => $name,
            'E-Mail'    => $email,
            'Telefon'   => $telefon,
            'Betreff'   => $betreff,
            'Nachricht' => $nachricht,
        ]);

        $sent = $this->mailer->sendMail(
            $this->config['mail']['recipients']['kontakt'],
            $subject,
            $body,
            $email
        );

        if (!$sent) {
            $this->errors[] = 'Mail konnte nicht versendet werden. Bitte spaeter erneut versuchen.';
            return false;
        }

        if (!empty($this->config['mail']['send_confirmation'])) {
            $this->sendConfirmation($email, $name, 'kontakt');
        }

        $this->success = true;
        return true;
    }

    /**
     * Spam-Schutz: Honeypot + Zeit-Check
     */
    private function passesSpamCheck($post) {
        // Honeypot: Feld muss LEER sein (Bots fuellen es aus)
        $hpField = $this->config['security']['honeypot_field'];
        if (!empty($post[$hpField])) {
            return false;
        }

        // Zeit-Check: Formular darf nicht zu schnell abgesendet worden sein
        if (!empty($post['form_start'])) {
            $duration = time() - (int)$post['form_start'];
            if ($duration < $this->config['security']['min_form_time']) {
                return false;
            }
        }

        return true;
    }

    /**
     * Bestaetigungs-Mail an den Absender
     */
    private function sendConfirmation($email, $name, $type) {
        $subject = 'Deine Anfrage bei Marius Frank';

        $intro = ($type === 'fanclub')
            ? 'vielen Dank für deine Anmeldung beim Fanclub Marius Frank!'
            : 'vielen Dank für deine Nachricht!';

        $body = '
            <p>Hoi ' . htmlspecialchars($name) . '</p>
            <p>' . $intro . '</p>
            <p>Wir haben deine Anfrage erhalten und melden uns so schnell wie möglich bei dir.</p>
            <br>
            <p>Sportliche Grüsse<br>
            <strong>Team Marius Frank</strong></p>
            <hr>
            <p style="font-size:12px;color:#888;">Dies ist eine automatisch generierte Bestätigung.</p>
        ';

        $this->mailer->sendMail($email, $subject, $body);
    }

    /**
     * HTML-Mail bauen mit CI-Farben
     */
    private function buildHtmlMail($title, $fields) {
        $rows = '';
        foreach ($fields as $label => $value) {
            $value = nl2br(htmlspecialchars($value));
            $rows .= "
                <tr>
                    <td style='padding:8px;border-bottom:1px solid #eee;font-weight:bold;width:35%;'>{$label}</td>
                    <td style='padding:8px;border-bottom:1px solid #eee;'>{$value}</td>
                </tr>
            ";
        }

        return "
            <!DOCTYPE html>
            <html>
            <body style='font-family:Arial,sans-serif;background:#f4f4f4;padding:20px;'>
                <table style='max-width:600px;margin:0 auto;background:#fff;border-radius:4px;overflow:hidden;'>
                    <tr>
                        <td style='background:#c51718;color:#fff;padding:20px;font-size:20px;font-weight:bold;'>
                            {$title}
                        </td>
                    </tr>
                    <tr>
                        <td style='padding:20px;'>
                            <table style='width:100%;border-collapse:collapse;'>
                                {$rows}
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style='background:#1a1a1a;color:#aaa;padding:15px;font-size:12px;text-align:center;'>
                            Gesendet von mariusfrank.ch am " . date('d.m.Y H:i') . "
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";
    }
}
