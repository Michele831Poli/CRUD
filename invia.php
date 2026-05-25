<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Accesso non consentito');
}


$importo  = htmlspecialchars(trim($_POST['importo']  ?? ''));
$nome     = htmlspecialchars(trim($_POST['nome']     ?? ''));
$cognome  = htmlspecialchars(trim($_POST['cognome']  ?? ''));
$email    = htmlspecialchars(trim($_POST['email']    ?? ''));


$errori = [];

if ($importo === '') {
    $errori[] = 'Il campo <strong>importo</strong> è obbligatorio.';
} elseif (!is_numeric($importo) || (float)$importo <= 0) {
    $errori[] = 'L\'<strong>importo</strong> deve essere un numero positivo.';
}

if ($nome === '') {
    $errori[] = 'Il campo <strong>nome</strong> è obbligatorio.';
}

if ($cognome === '') {
    $errori[] = 'Il campo <strong>cognome</strong> è obbligatorio.';
}

if ($email === '') {
    $errori[] = 'Il campo <strong>email</strong> è obbligatorio.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errori[] = 'L\'<strong>email</strong> inserita non è valida.';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Callejeros de la Calle — Riepilogo donazione</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    /* Stili specifici per questa pagina */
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

    /* ── Errori ── */
    .box-error { border-top: 4px solid #c0392b; }
    .box-error .box-icon { font-size: 2.8rem; margin-bottom: 0.6rem; }
    .box-error h2 { font-family: 'Playfair Display', serif; color: #c0392b; margin-bottom: 1rem; }

    .errori-lista {
      list-style: none;
      margin-bottom: 1.5rem;
    }
    .errori-lista li {
      background: #fdf0ef;
      border-left: 3px solid #c0392b;
      border-radius: 6px;
      padding: 0.65rem 1rem;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
      color: #7a2020;
    }

    /* ── Successo ── */
    .box-success { border-top: 4px solid #c8781a; }
    .box-success .box-icon { font-size: 2.8rem; margin-bottom: 0.6rem; }
    .box-success h2 { font-family: 'Playfair Display', serif; color: #2a1a08; margin-bottom: 0.4rem; }
    .box-success .sottotitolo { color: #7a5c40; font-size: 0.92rem; margin-bottom: 1.6rem; }

    /* ── Tabella ── */
    .tabella-donazione {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 1.8rem;
      font-size: 0.92rem;
    }
    .tabella-donazione th,
    .tabella-donazione td {
      padding: 0.75rem 1rem;
      text-align: left;
      border-bottom: 1px solid #f0e0c8;
    }
    .tabella-donazione th {
      width: 38%;
      color: #c8781a;
      font-weight: 700;
      font-size: 0.78rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      background: #faf6f1;
    }
    .tabella-donazione td {
      color: #2a1a08;
      font-weight: 600;
    }
    .importo-val {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: #c8781a;
    }

    /* ── Link torna indietro ── */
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
  <div class="box <?= $errori ? 'box-error' : 'box-success' ?>">

    <?php if ($errori): ?>

      <!-- ── Caso errore ─────────────────────────────────────── -->
      <div class="box-icon"></div>
      <h2>Oops, qualcosa non va.</h2>
      <ul class="errori-lista">
        <?php foreach ($errori as $e): ?>
          <li><?= $e ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="javascript:history.back()" class="back-link">← Torna al form e correggi</a>

    <?php else: ?>

      <!-- ── Caso successo ───────────────────────────────────── -->
      <div class="box-icon"></div>
      <h2>Grazie, <?= $nome ?>!</h2>
      <p class="sottotitolo">La tua donazione è stata ricevuta. Ecco il riepilogo:</p>

      <table class="tabella-donazione">
        <tr>
          <th>Importo</th>
          <td><span class="importo-val">€<?= number_format((float)$importo, 2, ',', '.') ?></span></td>
        </tr>
        <tr>
          <th>Nome</th>
          <td><?= $nome ?></td>
        </tr>
        <tr>
          <th>Cognome</th>
          <td><?= $cognome ?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?= $email ?></td>
        </tr>
      </table>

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