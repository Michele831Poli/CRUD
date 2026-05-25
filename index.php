<?php
// ════════════════════════════════════════════════════════════
//  index.php — Callejeros de la Calle
//  Punto d'ingresso principale del sito
// ════════════════════════════════════════════════════════════

// Messaggio flash dopo redirect da invia.php (donazione)
$flash = $_SESSION['flash'] ?? null;
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Callejeros de la Calle — Salviamo, curiamo e troviamo casa per i cani randagi di tutto il mondo." />
  <title>Callejeros de la Calle — Ogni cane merita una seconda possibilità</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    /* ── Stili aggiuntivi specifici di index.php ──────────── */

    /* Form contatti */
    .form-wrap {
      max-width: 620px;
      margin: 0 auto;
    }
    .form-group {
      margin-bottom: 1.2rem;
    }
    .form-group label {
      display: block;
      font-weight: 700;
      font-size: 0.83rem;
      color: #5a3e28;
      margin-bottom: 0.35rem;
      letter-spacing: 0.04em;
    }
    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid #e0d0bc;
      border-radius: 8px;
      font-family: 'Nunito', sans-serif;
      font-size: 0.95rem;
      color: #2a1a08;
      background: #fff;
      transition: border-color 0.2s, box-shadow 0.2s;
      resize: vertical;
    }
    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #c8781a;
      box-shadow: 0 0 0 3px rgba(200,120,26,0.12);
    }
    .form-group textarea { min-height: 130px; }

    /* Errori inline (gestiti da form.js) */
    .campo-errore {
      border-color: #c0392b !important;
      background: #fff5f5 !important;
    }
    .campo-errore-msg {
      display: block;
      color: #c0392b;
      font-size: 0.8rem;
      margin-top: 0.25rem;
      font-weight: 600;
    }

    /* Feedback globale (gestito da form.js) */
    .feedback-box {
      display: none;
      align-items: flex-start;
      gap: 0.75rem;
      padding: 1rem 1.2rem;
      border-radius: 10px;
      margin-bottom: 1.4rem;
      font-size: 0.92rem;
      line-height: 1.6;
    }
    .feedback-success { background: #fff8ee; border-left: 4px solid #c8781a; color: #5a3e28; }
    .feedback-error   { background: #fdf0ef; border-left: 4px solid #c0392b; color: #7a2020; }
    .feedback-loading { background: #f0f4ff; border-left: 4px solid #4a6fa5; color: #2a3a5a; }
    .feedback-icon    { font-size: 1.3rem; flex-shrink: 0; }
    .btn-loading      { opacity: 0.7; cursor: not-allowed; }

    /* Flash donazione */
    .flash-success {
      background: #fff8ee;
      border-left: 4px solid #c8781a;
      color: #5a3e28;
      padding: 1rem 1.4rem;
      border-radius: 10px;
      margin-bottom: 1.5rem;
      font-size: 0.92rem;
    }

    /* Form donazione inline */
    .dona-form {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      align-items: flex-end;
      margin-top: 1.5rem;
    }
    .dona-form .form-group { margin-bottom: 0; flex: 1 1 160px; }
    .dona-form .form-group:last-of-type { flex: 2 1 200px; }
    .dona-form label { color: #d4c4a8; }
    .dona-form input {
      background: rgba(255,255,255,0.1);
      border-color: rgba(255,255,255,0.25);
      color: #fff;
    }
    .dona-form input::placeholder { color: rgba(255,255,255,0.45); }
    .dona-form input:focus { border-color: #e8a44a; background: rgba(255,255,255,0.15); }
    .dona-form .btn { white-space: nowrap; padding: 0.75rem 1.8rem; }

    /* Importi rapidi */
    .importi-rapidi {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }
    .importo-btn {
      background: rgba(255,255,255,0.12);
      border: 1.5px solid rgba(255,255,255,0.25);
      color: #e8d8b8;
      font-family: 'Nunito', sans-serif;
      font-weight: 700;
      font-size: 0.9rem;
      padding: 0.4rem 1rem;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.18s;
    }
    .importo-btn:hover,
    .importo-btn.attivo {
      background: #c8781a;
      border-color: #c8781a;
      color: #fff;
    }

    /* Sezione contatti split */
    .contact-split {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: start;
    }
    .contact-info h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      color: #a84c2f;
      margin-bottom: 0.4rem;
    }
    .contact-info p {
      font-size: 0.88rem;
      color: #7a5c40;
      line-height: 1.7;
      margin-bottom: 1.2rem;
    }
    .contact-detail {
      display: flex;
      align-items: center;
      gap: 0.7rem;
      font-size: 0.88rem;
      color: #5a3e28;
      margin-bottom: 0.6rem;
    }
    .contact-detail .icon { font-size: 1.1rem; }

    @media (max-width: 680px) {
      .contact-split { grid-template-columns: 1fr; gap: 2rem; }
      .dona-form { flex-direction: column; }
      .dona-form .form-group { flex: 1 1 100%; }
    }
  </style>
</head>
<body>

<!-- ══ NAV ════════════════════════════════════════════════ -->
<nav>
  <a href="index.php" class="logo"> Callejeros <span>de la Calle</span></a>
  <ul class="nav-links">
    <li><a href="#chi-siamo">Chi siamo</a></li>
    <li><a href="#cani">I cagnolini</a></li>
    <li><a href="#aiutare">Come aiutare</a></li>
    <li><a href="#contatti">Contatti</a></li>
    <li><a href="#dona" class="btn-nav">Dona ora</a></li>
  </ul>
</nav>

<!-- ══ HERO ═══════════════════════════════════════════════ -->
<div class="hero">
  <h1>Dagli una vita.<br><em>Lui ti ha già dato il cuore.</em></h1>
  <p>Ogni giorno, migliaia di cani randagi cercano una seconda possibilità. Tu puoi fare la differenza: salvataggio, cure veterinarie e amore.</p>
  <a href="#dona" class="btn btn-primary">Dona ora</a>
  <a href="#cani" class="btn btn-outline">Conosci i cagnolini</a>
</div>

<!-- ══ STATS ═══════════════════════════════════════════════ -->
<div class="stats">
  <div class="stat"><strong>3.800+</strong><span>cani salvati</span></div>
  <div class="stat"><strong>142</strong><span>salvati nel 2025</span></div>
  <div class="stat"><strong>89</strong><span>in affido adesso</span></div>
  <div class="stat"><strong>620</strong><span>famiglie adottanti</span></div>
</div>

<!-- ══ CHI SIAMO ══════════════════════════════════════════ -->
<section class="white-section" id="chi-siamo">
  <div class="container">
    <p class="label">Cosa facciamo</p>
    <h2>Salviamo, curiamo<br>e troviamo una casa.</h2>
    <p class="intro">I randagi non scelgono di vivere in strada. Noi interveniamo nelle emergenze, coordiniamo reti di accoglienza e finanziamo le cure veterinarie dove servono di più.</p>
    <div class="cards">
      <div class="card">
        <div class="card-icon"></div>
        <h3>Salvataggio urgente</h3>
        <p>Interveniamo rapidamente in caso di pericolo, maltrattamento o abbandono. Ogni ora conta.</p>
      </div>
      <div class="card">
        <div class="card-icon"></div>
        <h3>Cure veterinarie</h3>
        <p>Finanziamo trattamenti, operazioni chirurgiche e riabilitazione per chi ne ha più bisogno.</p>
      </div>
      <div class="card">
        <div class="card-icon"></div>
        <h3>Rete di accoglienza</h3>
        <p>Famiglie che aprono la propria casa temporaneamente affinché nessun cane aspetti in una gabbia.</p>
      </div>
      <div class="card">
        <div class="card-icon"></div>
        <h3>Adozione responsabile</h3>
        <p>Seguiamo l'intero processo: valutazione, accompagnamento e supporto post-adozione.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ CANI ═══════════════════════════════════════════════ -->
<section id="cani">
  <div class="container">
    <p class="label">Hanno bisogno di te</p>
    <h2>I cagnolini che aspettano.</h2>
    <p class="intro" style="margin-bottom:2rem;">Ogni donazione si traduce in cure concrete e immediate per uno di loro.</p>
    <div class="dog-grid">

      <div class="dog-card">
        <div class="dog-img">
          <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&q=80"
               alt="Canelo, cane randagio con frattura" loading="lazy" />
        </div>
        <div class="dog-body">
          <span class="dog-badge">Urgente</span>
          <h4>Canelo, 3 anni</h4>
          <p>📍 Bogotá, Colombia</p>
          <p>🦴 Frattura alla zampa posteriore</p>
          <div class="prog-bar"><div class="prog-fill" style="width:38%"></div></div>
          <div class="prog-label"><span>€420 raccolti</span><span>€1.100 totale</span></div>
          <a href="#dona" class="btn btn-primary">Aiuta Canelo</a>
        </div>
      </div>

      <div class="dog-card">
        <div class="dog-img">
          <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=600&q=80"
               alt="Luna, cane in cura" loading="lazy" />
        </div>
        <div class="dog-body">
          <span class="dog-badge">In cura</span>
          <h4>Luna, 5 anni</h4>
          <p>📍 Città del Messico</p>
          <p> Leishmaniosi</p>
          <div class="prog-bar"><div class="prog-fill" style="width:65%"></div></div>
          <div class="prog-label"><span>€780 raccolti</span><span>€1.200 totale</span></div>
          <a href="#dona" class="btn btn-primary">Aiuta Luna</a>
        </div>
      </div>

      <div class="dog-card">
        <div class="dog-img">
          <img src="https://images.unsplash.com/photo-1558788353-f76d92427f16?w=600&q=80"
               alt="Bruno, cane che cerca affido" loading="lazy" />
        </div>
        <div class="dog-body">
          <span class="dog-badge">Cerca affido</span>
          <h4>Bruno, 7 anni</h4>
          <p>📍 Lima, Perù</p>
          <p>⚠️ Grave denutrizione</p>
          <div class="prog-bar"><div class="prog-fill" style="width:20%"></div></div>
          <div class="prog-label"><span>€90 raccolti</span><span>€450 totale</span></div>
          <a href="#dona" class="btn btn-primary">Aiuta Bruno</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ NUMERI ══════════════════════════════════════════════ -->
<section class="dark-section">
  <div class="container">
    <p class="label">In numeri</p>
    <h2>Quello che abbiamo raggiunto insieme.</h2>
    <div class="num-grid">
      <div class="num-item"><span class="n">3.800+</span><p>Cani salvati</p></div>
      <div class="num-item"><span class="n">12.400</span><p>Cure veterinarie</p></div>
      <div class="num-item"><span class="n">620</span><p>Famiglie adottanti</p></div>
      <div class="num-item"><span class="n">18</span><p>Paesi in cui operiamo</p></div>
    </div>
  </div>
</section>

<!-- ══ COME AIUTARE ════════════════════════════════════════ -->
<section class="white-section" id="aiutare">
  <div class="container">
    <p class="label">Puoi fare la differenza</p>
    <h2>Tanti modi per aiutare.</h2>
    <p class="intro">Scegli quello che fa per te — ognuno conta.</p>
    <div class="how-grid">
      <div class="how-card">
        <div class="icon">💳</div>
        <h3>Donazione una tantum</h3>
        <p>Un contributo che si trasforma subito in cure per un cagnolino.</p>
        <a href="#dona">Dona ora →</a>
      </div>
      <div class="how-card">
        <div class="icon">📅</div>
        <h3>Donazione mensile</h3>
        <p>Diventa l'angelo custode dei nostri salvataggi ogni mese.</p>
        <a href="#dona">Diventa socio →</a>
      </div>
      <div class="how-card">
        <div class="icon">🏡</div>
        <h3>Famiglia affidataria</h3>
        <p>Apri la tua casa temporaneamente mentre trova la sua famiglia.</p>
        <a href="#contatti">Scopri di più →</a>
      </div>
      <div class="how-card">
        <div class="icon"></div>
        <h3>Volontariato</h3>
        <p>Trasporti, eventi, social media, cura diretta degli animali.</p>
        <a href="#contatti">Unisciti →</a>
      </div>
    </div>
  </div>
</section>

<!-- ══ DONAZIONE ══════════════════════════════════════════ -->
<div class="cta" id="dona">
  <div class="container">

    <?php if ($flash): ?>
      <div class="flash-success">✅ <?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <h2>Una casa è la sua unica possibilità.<br>Tu puoi renderlo reale.</h2>
    <p>Ogni euro si trasforma in un'azione concreta e immediata per un cagnolino che ha bisogno di te.</p>

    <!-- Importi rapidi -->
    <div class="importi-rapidi" id="importi-rapidi">
      <button class="importo-btn" data-val="10">€10</button>
      <button class="importo-btn" data-val="25">€25</button>
      <button class="importo-btn" data-val="50">€50</button>
      <button class="importo-btn" data-val="100">€100</button>
    </div>

    <!-- Form donazione → invia.php -->
    <form class="dona-form" action="invia.php" method="POST">
      <div class="form-group">
        <label for="d-nome">Nome</label>
        <input type="text"  id="d-nome"    name="nome"     placeholder="Mario" required />
      </div>
      <div class="form-group">
        <label for="d-cognome">Cognome</label>
        <input type="text"  id="d-cognome" name="cognome"  placeholder="Rossi" required />
      </div>
      <div class="form-group">
        <label for="d-email">Email</label>
        <input type="email" id="d-email"   name="email"    placeholder="mario@email.it" required />
      </div>
      <div class="form-group">
        <label for="d-importo">Importo (€)</label>
        <input type="number" id="d-importo" name="importo" placeholder="25" min="1" step="1" required />
      </div>
      <button type="submit" class="btn btn-white">Dona ora </button>
    </form>

  </div>
</div>

<!-- ══ CONTATTI ═══════════════════════════════════════════ -->
<section class="white-section" id="contatti">
  <div class="container">
    <p class="label">Scrivici</p>
    <h2>Hai domande? Siamo qui.</h2>

    <div class="contact-split">

      <!-- Info -->
      <div class="contact-info">
        <h3>Per adozioni e affidi</h3>
        <p>Compila il modulo e ti risponderemo entro 24 ore. Puoi anche scriverci direttamente via email.</p>

        <div class="contact-detail"><span class="icon"></span> info@callejerosdelacalle.org</div>
        <div class="contact-detail"><span class="icon"></span> Via della Solidarietà 12, Roma</div>
        <div class="contact-detail"><span class="icon"></span> Lun–Ven, 9:00–18:00</div>

        <h3 style="margin-top:1.5rem;">Emergenze</h3>
        <p>Hai trovato un cane in difficoltà? Segnalacelo subito: interveniamo il prima possibile.</p>
        <div class="contact-detail"><span class="icon"></span> emergenze@callejerosdelacalle.org</div>
      </div>

      <!-- Form contatti → mailer.php via AJAX (form.js) -->
      <div class="form-wrap" style="max-width:100%">

        <div id="form-feedback" class="feedback-box"></div>

        <form id="contact-form" action="mailer.php" method="POST" novalidate>
          <div class="form-group">
            <label for="nome">Il tuo nome *</label>
            <input type="text" id="nome" name="nome" placeholder="Mario Rossi" autocomplete="name" />
          </div>
          <div class="form-group">
            <label for="email">La tua email *</label>
            <input type="email" id="email" name="email" placeholder="mario@email.it" autocomplete="email" />
          </div>
          <div class="form-group">
            <label for="messaggio">Messaggio *</label>
            <textarea id="messaggio" name="messaggio" placeholder="Scrivi qui il tuo messaggio…"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Invia messaggio</button>
        </form>

      </div>
    </div>
  </div>
</section>

<!-- ══ FOOTER ═════════════════════════════════════════════ -->
<footer>
  <div class="foot-inner">
    <div>
      <div class="foot-logo"> Callejeros <span>de la Calle</span></div>
      <p>Fondazione no-profit dedicata al salvataggio e all'adozione di cani randagi in tutto il mondo.</p>
    </div>
    <div>
      <h4>Organizzazione</h4>
      <ul>
        <li><a href="#chi-siamo">Chi siamo</a></li>
        <li><a href="#">Trasparenza</a></li>
        <li><a href="#">Notizie</a></li>
      </ul>
    </div>
    <div>
      <h4>Contatti</h4>
      <p>Via della Solidarietà 12<br>00100 Roma, Italia<br>info@callejerosdelacalle.org</p>
    </div>
  </div>
  <div class="foot-bottom">
    © <?= date('Y') ?> Callejeros de la Calle ·
    <a href="#">Privacy</a> · <a href="#">Cookie</a>
  </div>
</footer>

<!-- ══ SCRIPT ════════════════════════════════════════════ -->
<script>
  /* Importi rapidi: clicca un pulsante → popola il campo importo */
  document.querySelectorAll('.importo-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('d-importo').value = btn.dataset.val;
      document.querySelectorAll('.importo-btn').forEach(b => b.classList.remove('attivo'));
      btn.classList.add('attivo');
    });
  });
</script>

<!-- form.js: validazione + invio asincrono del form contatti -->
<script src="form.js"></script>

</body>
</html>
