<?php
include_once('db.php');
if(!isset($_SESSION['utente_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Couscous Fest – TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .blog-hero {
            position: relative;
            height: 420px;
            overflow: hidden;
            border-radius: 20px;
            margin-bottom: 50px;
        }
        .blog-hero img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.55);
            transition: transform 0.8s ease;
        }
        .blog-hero:hover img { transform: scale(1.04); }
        .blog-hero-content {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: 40px;
            background: linear-gradient(to top, rgba(7,6,15,0.95) 0%, transparent 100%);
        }
        .blog-tag {
            display: inline-block;
            background: var(--grad-gold);
            color: #0f172a;
            font-weight: 800;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 30px;
            margin-bottom: 12px;
        }
        .blog-title-big {
            font-family: var(--font-display);
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 800;
            line-height: 1.15;
            background: linear-gradient(135deg, #fff 0%, #FFB800 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .blog-body {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 40px;
            align-items: start;
        }
        @media(max-width:768px) { .blog-body { grid-template-columns: 1fr; } }
        .prose p {
            color: #cbd5e1;
            font-size: 17px;
            line-height: 1.9;
            margin-bottom: 22px;
        }
        .prose h3 {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 800;
            color: #FFB800;
            margin: 36px 0 14px 0;
            border-left: 4px solid #FFB800;
            padding-left: 14px;
        }
        .info-sidebar {
            position: sticky;
            top: 90px;
        }
        .info-card {
            background: rgba(255,184,0,0.07);
            border: 1px solid rgba(255,184,0,0.25);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 20px;
        }
        .info-card h4 {
            font-family: var(--font-display);
            color: #FFB800;
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 14px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-row span:first-child { color: #94a3b8; }
        .info-row span:last-child { color: #fff; font-weight: 700; }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 30px;
            margin-bottom: 30px;
            transition: all 0.25s;
        }
        .back-btn:hover { color: #FFB800; border-color: rgba(255,184,0,0.4); background: rgba(255,184,0,0.05); }
        .pullquote {
            border-left: 4px solid #FFB800;
            padding: 20px 28px;
            margin: 30px 0;
            background: rgba(255,184,0,0.05);
            border-radius: 0 12px 12px 0;
            font-size: 20px;
            font-style: italic;
            color: #e2c084;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container" style="max-width:1100px; padding-top:30px;">
        <a href="home.php" class="back-btn">← Torna alla Home</a>

        <div class="blog-hero animated-fade">
            <img src="images/couscous.jpg" alt="Couscous Fest Trapani">
            <div class="blog-hero-content">
                <div class="blog-tag">🍽️ CUCINA &amp; CULTURA</div>
                <h1 class="blog-title-big">Couscous Fest 2026<br>San Vito Lo Capo</h1>
            </div>
        </div>

        <div class="blog-body">
            <article class="prose">
                <p>Il <strong style="color:#FFB800;">Couscous Fest</strong> è uno degli eventi gastronomici più attesi del Mediterraneo. Ogni settembre, la ridente cittadina di <strong>San Vito Lo Capo</strong> — a pochi chilometri da Trapani — si trasforma nel palcoscenico di un'incontro unico tra cucine, popoli e sapori provenienti da oltre venti Paesi del mondo.</p>

                <div class="pullquote">
                    "Il couscous è molto più di un piatto: è un'architettura di sapori costruita con la pazienza del tempo e il calore delle mani."
                </div>

                <h3>📜 La Storia del Festival</h3>
                <p>Nato nel 1998 come piccola manifestazione locale, il Couscous Fest è cresciuto fino a diventare un evento internazionale riconosciuto dall'UNESCO come patrimonio culturale dell'umanità. Ogni edizione richiama oltre 400.000 visitatori da tutto il mondo, con chef provenienti da Marocco, Algeria, Tunisia, Israele, Palestina, Senegal, Francia e molti altri Paesi.</p>
                <p>La filosofia del festival è quella dell'integrazione culturale attraverso il cibo: il couscous, diffuso in tutto il bacino mediterraneo e in Africa, diventa il simbolo per eccellenza del dialogo tra le civiltà.</p>

                <h3>🍜 Il Couscous alla Trapanese</h3>
                <p>La variante trapanese del couscous è una delle più celebri al mondo: a differenza delle versioni nordafricane — solitamente condite con carne o verdure — quella siciliana prevede un sontuoso condimento a base di <strong>pesce di scoglio</strong>, gamberi, seppie e una fumante <em>ghiotta</em> (brodo ristretto di pesce arricchito con pomodoro, aglio e alloro). Il risultato è un piatto di straordinaria profondità aromatica, dove la ruvidità della semola si mescola alla dolcezza del mare.</p>
                <p>La preparazione è un rito che dura ore: la semola viene <em>incocciata</em> a mano — cioè lavorata con movimenti circolari del palmo — poi cotta a vapore su una pentola di brodo bollente. È un sapere tramandato di generazione in generazione che a Trapani è ancora vivo nelle case e nelle trattorie del centro storico.</p>

                <h3>🏆 La Gara Internazionale</h3>
                <p>Il cuore del festival è la <strong>gara di couscous internazionale</strong>, dove le rappresentanze dei Paesi partecipanti si sfidano davanti a una giuria di esperti gastronomi, chef stellati e rappresentanti delle tradizioni culinarie locali. Ogni delegazione porta la propria interpretazione del piatto, creando un racconto sensoriale che attraversa continenti e culture.</p>
                <p>Oltre alla gara, il programma prevede laboratori didattici, degustazioni aperte al pubblico, concerti di musica etnica e sessioni di danza tradizionale che animano le serate sul lungomare di San Vito Lo Capo.</p>

                <h3>📍 Come Arrivare</h3>
                <p>San Vito Lo Capo si trova a circa 40 km da Trapani ed è raggiungibile in auto percorrendo la SS187 in direzione nord. Durante il festival vengono istituiti servizi di navetta gratuita dalla stazione di Trapani. Considerata l'altissima affluenza, si consiglia di prenotare alloggio con largo anticipo.</p>
            </article>

            <aside class="info-sidebar">
                <div class="info-card">
                    <h4>📅 Info Evento 2026</h4>
                    <div class="info-row">
                        <span>Date</span>
                        <span>19–26 Set 2026</span>
                    </div>
                    <div class="info-row">
                        <span>Luogo</span>
                        <span>San Vito Lo Capo</span>
                    </div>
                    <div class="info-row">
                        <span>Ingresso</span>
                        <span style="color:#34d399;">Gratuito</span>
                    </div>
                    <div class="info-row">
                        <span>Durata</span>
                        <span>7 giorni</span>
                    </div>
                    <div class="info-row">
                        <span>Paesi partecipanti</span>
                        <span>20+</span>
                    </div>
                </div>
                <div class="info-card">
                    <h4>🔗 Connessione con TrapaniHub</h4>
                    <p style="color:#94a3b8; font-size:13px; line-height:1.6; margin-bottom:16px;">Raggiungi San Vito Lo Capo direttamente con i nostri mezzi di trasporto. Prenota il tuo posto ora!</p>
                    <a href="prenota.php" class="btn-submit btn-gold" style="display:block; text-align:center; text-decoration:none; padding:12px; font-size:14px;">Prenota il Trasporto →</a>
                </div>
            </aside>
        </div>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>
