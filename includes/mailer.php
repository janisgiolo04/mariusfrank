<?php
/**
 * ============================================
 * MAILER - Microsoft Graph API
 * Authentifizierung via Zertifikat (JWT)
 * ============================================
 *
 * Versendet Mails via Microsoft Graph API.
 * Nutzt Client Credentials Flow mit Zertifikat (statt Secret).
 *
 * Benötigt eine Azure App-Registrierung mit:
 *  - Hochgeladenem Zertifikat
 *  - Application Permission "Mail.Send"
 *  - Admin Consent erteilt
 */

class GraphMailer {

    private $config;
    private $token = null;

    public function __construct($config) {
        $this->config = $config;
    }

    /**
     * Access Token via Zertifikat-JWT abholen
     */
    private function getAccessToken() {
        if ($this->token !== null) {
            return $this->token;
        }

        $tenantId    = $this->config['azure']['tenant_id'];
        $clientId    = $this->config['azure']['client_id'];
        $certPath    = $this->config['azure']['cert_path'];
        $keyPath     = $this->config['azure']['key_path'];
        $thumbprint  = $this->config['azure']['cert_thumbprint'];

        // --- JWT bauen ---

        // Header
        $header = [
            'alg' => 'RS256',
            'typ' => 'JWT',
            'x5t' => $this->base64UrlEncode(hex2bin($thumbprint)),
        ];

        // Payload (Claims)
        $now = time();
        $payload = [
            'aud' => "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token",
            'iss' => $clientId,
            'sub' => $clientId,
            'jti' => bin2hex(random_bytes(16)),
            'exp' => $now + 600,    // 10 Minuten gültig
            'nbf' => $now,
            'iat' => $now,
        ];

        $headerEncoded  = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        $toSign         = $headerEncoded . '.' . $payloadEncoded;

        // Mit Privatekey signieren
        $privateKey = file_get_contents($keyPath);
        if (!$privateKey) {
            throw new Exception("Privatekey nicht lesbar: {$keyPath}");
        }

        $signature = '';
        if (!openssl_sign($toSign, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new Exception("Signing fehlgeschlagen");
        }

        $jwt = $toSign . '.' . $this->base64UrlEncode($signature);

        // --- Token-Anfrage an Microsoft ---

        $url = "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token";

        $postData = http_build_query([
            'client_id'             => $clientId,
            'scope'                 => 'https://graph.microsoft.com/.default',
            'client_assertion_type' => 'urn:ietf:params:oauth:client-assertion-type:jwt-bearer',
            'client_assertion'      => $jwt,
            'grant_type'            => 'client_credentials',
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($httpCode !== 200) {
            $this->log("Token-Fehler ({$httpCode}): {$response} curl: {$curlErr}");
            throw new Exception("Access Token konnte nicht abgerufen werden. HTTP {$httpCode}");
        }

        $result = json_decode($response, true);

        if (!isset($result['access_token'])) {
            throw new Exception("Kein Access Token in der Antwort.");
        }

        $this->token = $result['access_token'];
        return $this->token;
    }

    /**
     * Mail via Graph API versenden
     */
    public function sendMail($to, $subject, $body, $replyTo = null) {
        try {
            $token    = $this->getAccessToken();
            $fromAddr = $this->config['mail']['from_address'];

            $url = "https://graph.microsoft.com/v1.0/users/{$fromAddr}/sendMail";

            $message = [
                'message' => [
                    'subject' => $subject,
                    'body' => [
                        'contentType' => 'HTML',
                        'content'     => $body,
                    ],
                    'toRecipients' => [
                        [
                            'emailAddress' => ['address' => $to],
                        ],
                    ],
                    'from' => [
                        'emailAddress' => [
                            'address' => $fromAddr,
                            'name'    => $this->config['mail']['from_name'],
                        ],
                    ],
                ],
                'saveToSentItems' => true,
            ];

            if ($replyTo) {
                $message['message']['replyTo'] = [
                    ['emailAddress' => ['address' => $replyTo]],
                ];
            }

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // 202 Accepted = erfolgreich versendet
            if ($httpCode === 202) {
                return true;
            }

            $this->log("Mail-Fehler ({$httpCode}): {$response}");
            return false;

        } catch (Exception $e) {
            $this->log("Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Base64 URL-safe encoding (für JWT)
     */
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Logging in logs/mailer.log
     */
    private function log($msg) {
        if (!empty($this->config['debug'])) {
            $logFile = __DIR__ . '/../logs/mailer.log';
            $line = '[' . date('Y-m-d H:i:s') . '] ' . $msg . PHP_EOL;
            @file_put_contents($logFile, $line, FILE_APPEND);
        }
    }
}
