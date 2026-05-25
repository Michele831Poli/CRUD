<?php

// ── Costanti di configurazione ───────────────────────────────
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_PORT',     587);
define('SMTP_USER',     'tua.email@gmail.com');   // <-- cambia
define('SMTP_PASS',     'xxxx xxxx xxxx xxxx');   // <-- App Password Gmail
define('MAIL_FROM',     'tua.email@gmail.com');   // <-- mittente
define('MAIL_FROM_NAME','Callejeros de la Calle');
define('MAIL_OGGETTO',  'Grazie per averci contattato ');

// ── Blocca accesso diretto (non POST) ────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Accesso non consentito');
}

// ── Carica PHPMailer via Composer ────────────────────────────
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ── Legge e pulisce i dati ───────────────────────────────────
$nome     = htmlspecialchars(trim($_POST['nome']     ?? ''));
$email    = htmlspecialchars(trim($_POST['email']    ?? ''));
$messaggio = htmlspecialchars(trim($_POST['messaggio'] ?? ''));

// ── Validazione ──────────────────────────────────────────────
$errori = [];

if ($nome === '') {
    $errori[] = 'Il campo <strong>nome</strong> è obbligatorio.';
}
if ($email === '') {
    $errori[] = 'Il campo <strong>email</strong> è obbligatorio.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errori[] = 'L\'<strong>email</strong> inserita non è valida.';
}
if ($messaggio === '') {
    $errori[] = 'Il campo <strong>messaggio</strong> è obbligatorio.';
}

// ── Invio email (solo se nessun errore) ──────────────────────
$invioOk = false;
$erroreInvio = '';

if (empty($errori)) {
    $mail = new PHPMailer(true); // true = eccezioni abilitate

    try {
        // Server SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Mittente e destinatario
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($email, $nome);   // email dell'utente
        $mail->addReplyTo(MAIL_FROM, MAIL_FROM_NAME);

        // Contenuto email (HTML)
        $mail->isHTML(true);
        $mail->Subject = MAIL_OGGETTO;
        $mail->Body    = emailTemplate($nome, $messaggio);
        $mail->AltBody = emailTestoPlain($nome, $messaggio);

        $mail->send();
        $invioOk = true;

    } catch (Exception $e) {
        $erroreInvio = 'Errore durante l\'invio: ' . $mail->ErrorInfo;
    }
}

// ════════════════════════════════════════════════════════════
//  Funzioni: template email
// ════════════════════════════════════════════════════════════

function emailTemplate(string $nome, string $messaggio): string {
    $msgEscapato = nl2br(htmlspecialchars($messaggio));
    return <<<HTML
    <!DOCTYPE html>
    <html lang="it">
    <head>
      <meta charset="UTF-8">
      <style>
        body { font-family: Georgia, serif; background: #faf6f1; color: #2a1a08; margin: 0; padding: 0; }
        .wrap { max-width: 580px; margin: 2rem auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 16px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #2a1a08, #7a3c18); padding: 2rem; text-align: center; }
        .header h1 { color: #e8a44a; font-size: 1.5rem; margin: 0 0 0.3rem; }
        .header p { color: #d4c4a8; font-size: 0.9rem; margin: 0; }
        .body { padding: 2rem; }
        .body h2 { font-size: 1.2rem; color: #a84c2f; margin-bottom: 0.5rem; }
        .body p { line-height: 1.8; color: #5a3e28; font-size: 0.95rem; }
        .msg-box { background: #faf6f1; border-left: 3px solid #c8781a; border-radius: 6px; padding: 1rem 1.2rem; margin: 1.2rem 0; font-size: 0.9rem; color: #7a5c40; line-height: 1.7; }
        .footer { background: #1a0e04; padding: 1.2rem; text-align: center; }
        .footer p { color: #8a7060; font-size: 0.78rem; margin: 0; }
        .footer a { color: #c8781a; text-decoration: none; }
      </style>
    </head>
    <body>
      <div class="wrap">
        <div class="header">
          <h1> Callejeros de la Calle</h1>
          <p>Ogni cane merita una seconda possibilità</p>
        </div>
        <div class="body">
          <h2>Ciao, {$nome}!</h2>
          <p>Grazie per averci scritto. Abbiamo ricevuto il tuo messaggio e ti risponderemo al più presto.</p>
          <p>Ecco un riepilogo di quello che ci hai inviato:</p>
          <div class="msg-box">{$msgEscapato}</div>
          <p>Nel frattempo, puoi scoprire i cagnolini che aspettano una famiglia sul nostro sito.</p>
          <p style="margin-top:1.5rem;">Con affetto,<br><strong>Il team di Callejeros de la Calle</strong></p>
        </div>
        <div class="footer">
          <p>© 2026 Callejeros de la Calle · <a href="mailto:info@callejerosdelacalle.org">info@callejerosdelacalle.org</a></p>
          <p style="margin-top:0.4rem;">Via della Solidarietà 12, 00100 Roma, Italia</p>
        </div>
      </div>
    </body>
    </html>
    HTML;
}

function emailTestoPlain(string $nome, string $messaggio): string {
    return "Ciao {$nome},\n\nGrazie per averci scritto. Abbiamo ricevuto il tuo messaggio:\n\n{$messaggio}\n\nTi risponderemo al più presto.\n\nIl team di Callejeros de la Calle\ninfo@callejerosdelacalle.org";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Callejeros de la Calle — Contatto</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    .page-wrap {
      min-height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1.5rem;
    }
    .box {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      padding: 2.5rem 2rem;
      max-width: 540px;
      width: 100%;
    }
    /* Errori validazione */
    .box-error   { border-top: 4px solid #c0392b; }
    .box-success { border-top: 4px solid #c8781a; }
    .box-warn    { border-top: 4px solid #e67e22; }

    .box-icon { font-size: 2.8rem; margin-bottom: 0.6rem; }
    .box h2 { font-family: 'Playfair Display', serif; margin-bottom: 0.6rem; }
    .box-error h2   { color: #c0392b; }
    .box-success h2 { color: #2a1a08; }
    .box-warn h2    { color: #a05a10; }

    .sottotitolo { color: #7a5c40; font-size: 0.92rem; margin-bottom: 1.4rem; }

    .errori-lista { list-style: none; margin-bottom: 1.5rem; }
    .errori-lista li {
      background: #fdf0ef;
      border-left: 3px solid #c0392b;
      border-radius: 6px;
      padding: 0.65rem 1rem;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
      color: #7a2020;
    }

    .info-box {
      background: #fff8ee;
      border-left: 3px solid #e8a44a;
      border-radius: 6px;
      padding: 0.9rem 1rem;
      font-size: 0.88rem;
      color: #7a5c40;
      margin-bottom: 1.4rem;
      line-height: 1.6;
    }

    .back-link {
      display: inline-block;
      color: #c8781a;
      font-weight: 700;
      font-size: 0.88rem;
      text-decoration: none;
    }
    .back-link:hover { color: #a05a10; }
  </style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="index.html" class="logo"> Callejeros <span>de la Calle</span></a>
  <ul class="nav-links">
    <li><a href="index.html#chi-siamo">Chi siamo</a></li>
    <li><a href="index.html#cani">I cagnolini</a></li>
    <li><a href="index.html#aiutare">Come aiutare</a></li>
    <li><a href="index.html#dona" class="btn-nav">Dona ora</a></li>
  </ul>
</nav>

<div class="page-wrap">
  <div class="box <?php
    if (!empty($errori))       echo 'box-error';
    elseif (!$invioOk)         echo 'box-warn';
    else                       echo 'box-success';
  ?>">

    <?php if (!empty($errori)): ?>
      <!-- ── Errori di validazione ──────────────────────────── -->
      <div class="box-icon"></div>
      <h2>Oops, correggi i seguenti campi:</h2>
      <ul class="errori-lista">
        <?php foreach ($errori as $e): ?>
          <li><?= $e ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="javascript:history.back()" class="back-link">← Torna al form e correggi</a>

    <?php elseif (!$invioOk): ?>
      <!-- ── Errore SMTP ─────────────────────────────────────── -->
      <div class="box-icon"></div>
      <h2>Messaggio ricevuto, ma…</h2>
      <p class="sottotitolo">Il tuo messaggio è stato elaborato correttamente, ma si è verificato un problema tecnico durante l'invio dell'email di conferma.</p>
      <div class="info-box">
        <strong>Dettaglio tecnico:</strong><br>
        <?= htmlspecialchars($erroreInvio) ?>
      </div>
      <p class="sottotitolo" style="margin-bottom:1.4rem;">Ti contatteremo comunque all'indirizzo <strong><?= $email ?></strong>.</p>
      <a href="index.html" class="back-link">← Torna alla home</a>

    <?php else: ?>
      <!-- ── Successo ────────────────────────────────────────── -->
      <div class="box-icon">🐾</div>
      <h2>Grazie, <?= $nome ?>!</h2>
      <p class="sottotitolo">Il tuo messaggio è stato inviato con successo. Ti abbiamo mandato una email di conferma a <strong><?= $email ?></strong>.</p>
      <div class="info-box">
         Controlla la tua casella di posta (e la cartella spam, nel caso). Ti risponderemo nel più breve tempo possibile.
      </div>
      <a href="index.html" class="back-link">← Torna alla home</a>

    <?php endif; ?>

  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="foot-inner">
    <div>
      <div class="foot-logo"> Callejeros <span>de la Calle</span></div>
      <p>Fondazione no-profit dedicata al salvataggio e all'adozione di cani randagi in tutto il mondo.</p>
    </div>
    <div>
      <h4>Organizzazione</h4>
      <ul>
        <li><a href="#">Chi siamo</a></li>
        <li><a href="#">Trasparenza</a></li>
        <li><a href="#">Notizie</a></li>
      </ul>
    </div>
    <div>
      <h4>Contatti</h4>
      <p>Via della Solidarietà 12<br>00100 Roma, Italia<br>info@callejerosdelacalle.org</p>
    </div>
  </div>
  <div class="foot-bottom">© 2026 Callejeros de la Calle · <a href="#">Privacy</a> · <a href="#">Cookie</a></div>
</footer>

</body>
</html>