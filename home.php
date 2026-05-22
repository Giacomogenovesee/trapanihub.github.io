<?php
include_once('db.php');
if(!isset($_SESSION['utente_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Esplora Trapani - TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero { padding: 60px 20px; text-align: center; }
        .hero h1 { font-size: 46px; margin-bottom: 15px; font-weight:800; }
        .section-title { font-size: 32px; font-weight: 800; margin-bottom: 25px; border-left: 5px solid var(--ocean); padding-left: 15px; }

        /* ── Blog Card cliccabile con overlay animato ── */
        .blog-card-link { text-decoration: none; display: block; }
        .blog-card-wrap {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(.22,1,.36,1), box-shadow 0.3s;
        }
        .blog-card-wrap:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .blog-card-wrap .glass-card {
            transition: border-color 0.3s;
            height: 100%;
        }
        /* overlay "Vedi descrizione" animato */
        .blog-card-overlay {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.92) 0%, transparent 100%);
            display: flex; align-items: flex-end; justify-content: center;
            padding: 20px;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.35s ease, transform 0.35s ease;
            pointer-events: none;
        }
        .blog-card-wrap:hover .blog-card-overlay {
            opacity: 1;
            transform: translateY(0);
        }
        .vedi-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.5px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .blog-card-wrap:nth-child(1) .vedi-btn { background: var(--grad-gold); }
        .blog-card-wrap:nth-child(2) .vedi-btn { background: var(--grad-ocean); }
        .blog-card-wrap:nth-child(3) .vedi-btn { background: linear-gradient(135deg, #34D399, #00C9FF); }

        .blog-card-wrap .card-img {
            transition: transform 0.5s cubic-bezier(.22,1,.36,1);
        }
        .blog-card-wrap:hover .card-img {
            transform: scale(1.07);
        }
        .card-img { overflow: hidden; }
    </style>
</head>
<body>
    <video autoplay muted loop id="video-bg">
        <source src="images/trapani_bg.mp4" type="video/mp4">
    </video>
    <div class="overlay-tint"></div>

    <?php include_once('header.php'); ?>

    <div class="container">
        <div class="hero animated-fade">
            <h1 style="background: linear-gradient(to right, #fff, #94a3b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Il Cuore del Mediterraneo</h1>
            <p style="color: #cbd5e1; font-size:18px; max-width: 700px; margin: 0 auto; line-height:1.6;">Benvenuto a Trapani. Scopri un territorio unico racchiuso tra storia millenaria, mulini a vento e acque cristalline.</p>
        </div>

        <section id="storia" style="margin-top: 20px;" class="animated-fade">
            <h2 class="section-title">Cenni Storici</h2>
            <div class="glass-card">
                <p style="line-height: 1.8; color: #cbd5e1; font-size:16px;">Nata come emporio commerciale fenicio e porto della soprastante Erice, Trapani (l'antica <em>Drepanon</em>) si estende sul mare a forma di falce. La sua importanza strategica l'ha resa crocevia di civiltà, famosissima nei secoli per la pesca del tonno, la raccolta del sale e i maestri artigiani del corallo rosso.</p>
            </div>
        </section>

        <section id="blog" style="margin-top: 80px;">
            <h2 class="section-title" style="border-left-color: var(--gold);">Blog ed Eventi</h2>
            
            <div class="glass-card accent-gold" style="margin-bottom: 35px;">
                <h3 style="color:#ff9900; font-weight:800;">🎧 Audioguida di Benvenuto</h3>
                <p style="color:#94a3b8; font-size:14px; margin: 5px 0 15px 0;">Premi play per ascoltare i racconti storici legati alla Riserva Naturale delle Saline.</p>
                <audio controls class="audio-player">
                    <source src="images/audio_guida.mp3" type="audio/mpeg">
                    Il tuo browser non supporta la riproduzione audio.
                </audio>
            </div>

            <div class="grid-3">
                <!-- CARD 1: COUSCOUS -->
                <a href="blog_couscous.php" class="blog-card-link">
                    <div class="blog-card-wrap">
                        <div class="glass-card" style="padding-bottom: 20px;">
                            <img src="images/couscous.jpg" alt="Couscous Fest" class="card-img">
                            <span style="color: var(--gold); font-size:12px; font-weight:800;">CUCINA</span>
                            <h3 style="margin: 10px 0 5px 0;">Couscous Fest 2026</h3>
                            <p style="color:#94a3b8; font-size:14px; line-height:1.5;">Il celebre festival gastronomico internazionale dell'integrazione culturale e dei sapori del mare.</p>
                        </div>
                        <div class="blog-card-overlay">
                            <span class="vedi-btn">👁 Vedi descrizione →</span>
                        </div>
                    </div>
                </a>

                <!-- CARD 2: SALINE -->
                <a href="blog_saline.php" class="blog-card-link">
                    <div class="blog-card-wrap">
                        <div class="glass-card" style="padding-bottom: 20px;">
                            <img src="images/saline.jpg" alt="Saline di Trapani" class="card-img">
                            <span style="color: var(--ocean); font-size:12px; font-weight:800;">NATURA</span>
                            <h3 style="margin: 10px 0 5px 0;">Le Vie del Sale</h3>
                            <p style="color:#94a3b8; font-size:14px; line-height:1.5;">I mulini a vento storici e le vasche d'acqua che al calare del sole si tingono di sfumature rosa e arancioni.</p>
                        </div>
                        <div class="blog-card-overlay">
                            <span class="vedi-btn">👁 Vedi descrizione →</span>
                        </div>
                    </div>
                </a>

                <!-- CARD 3: MISTERI -->
                <a href="blog_misteri.php" class="blog-card-link">
                    <div class="blog-card-wrap">
                        <div class="glass-card" style="padding-bottom: 20px;">
                            <img src="images/misteri.jpg" alt="I Misteri" class="card-img">
                            <span style="color: #34D399; font-size:12px; font-weight:800;">CULTURA</span>
                            <h3 style="margin: 10px 0 5px 0;">Processione dei Misteri</h3>
                            <p style="color:#94a3b8; font-size:14px; line-height:1.5;">Una delle tradizioni pasquali più lunghe ed emozionanti d'Italia, attiva ininterrottamente per 24 ore.</p>
                        </div>
                        <div class="blog-card-overlay">
                            <span class="vedi-btn">👁 Vedi descrizione →</span>
                        </div>
                    </div>
                </a>
            </div>
        </section>

        <section id="info" style="margin-top: 80px;">
            <h2 class="section-title" style="border-left-color: var(--violet);">Informazioni Utili</h2>
            <div class="glass-card">
                <table class="table-innovativa">
                    <thead>
                        <tr>
                            <th>Sito culturale</th>
                            <th>Zona</th>
                            <th>Orario</th>
                            <th>Prezzo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Museo Regionale Pepoli</td>
                            <td>Trapani Centro</td>
                            <td>09:00 - 18:00</td>
                            <td style="color:#34d399; font-weight:700;">€ 6.00</td>
                        </tr>
                        <tr>
                            <td>Funivia per Erice Borgo</td>
                            <td>Stazione di Valle</td>
                            <td>08:30 - 20:00</td>
                            <td style="color:#34d399; font-weight:700;">€ 11.50</td>
                        </tr>
                        <tr>
                            <td>Riserva Orientata delle Saline</td>
                            <td>Paceco / Nubia</td>
                            <td>Sempre accessibile</td>
                            <td style="color:#00f2fe; font-weight:700;">Gratuito</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>
