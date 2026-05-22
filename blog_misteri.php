<?php
include_once('db.php');
if(!isset($_SESSION['utente_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Processione dei Misteri – TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .blog-hero {
            position: relative; height: 420px; overflow: hidden;
            border-radius: 20px; margin-bottom: 50px;
        }
        .blog-hero img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.5); transition: transform 0.8s ease;
        }
        .blog-hero:hover img { transform: scale(1.04); }
        .blog-hero-content {
            position: absolute; bottom: 0; left: 0; right: 0; padding: 40px;
            background: linear-gradient(to top, rgba(7,6,15,0.95) 0%, transparent 100%);
        }
        .blog-tag {
            display: inline-block;
            background: linear-gradient(135deg, #34D399, #00C9FF);
            color: #0f172a; font-weight: 800; font-size: 11px;
            letter-spacing: 2px; text-transform: uppercase;
            padding: 5px 14px; border-radius: 30px; margin-bottom: 12px;
        }
        .blog-title-big {
            font-family: var(--font-display);
            font-size: clamp(30px, 5vw, 50px); font-weight: 800; line-height: 1.15;
            background: linear-gradient(135deg, #fff 0%, #34D399 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .blog-body { display: grid; grid-template-columns: 1fr 340px; gap: 40px; align-items: start; }
        @media(max-width:768px) { .blog-body { grid-template-columns: 1fr; } }
        .prose p { color: #cbd5e1; font-size: 17px; line-height: 1.9; margin-bottom: 22px; }
        .prose h3 {
            font-family: var(--font-display); font-size: 22px; font-weight: 800;
            color: #34D399; margin: 36px 0 14px 0;
            border-left: 4px solid #34D399; padding-left: 14px;
        }
        .info-sidebar { position: sticky; top: 90px; }
        .info-card {
            background: rgba(52,211,153,0.07); border: 1px solid rgba(52,211,153,0.25);
            border-radius: 16px; padding: 28px; margin-bottom: 20px;
        }
        .info-card h4 {
            font-family: var(--font-display); color: #34D399; font-size: 14px;
            letter-spacing: 2px; text-transform: uppercase; margin-bottom: 14px;
        }
        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 14px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-row span:first-child { color: #94a3b8; }
        .info-row span:last-child { color: #fff; font-weight: 700; }
        .back-btn {
            display: inline-flex; align-items: center; gap: 8px;
            color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600;
            padding: 10px 20px; border: 1px solid rgba(255,255,255,0.1); border-radius: 30px;
            margin-bottom: 30px; transition: all 0.25s;
        }
        .back-btn:hover { color: #34D399; border-color: rgba(52,211,153,0.4); background: rgba(52,211,153,0.05); }
        .pullquote {
            border-left: 4px solid #34D399; padding: 20px 28px; margin: 30px 0;
            background: rgba(52,211,153,0.05); border-radius: 0 12px 12px 0;
            font-size: 20px; font-style: italic; color: #86efac; line-height: 1.6;
        }
        .gruppi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 20px 0; }
        .gruppo-chip {
            background: rgba(52,211,153,0.08); border: 1px solid rgba(52,211,153,0.2);
            border-radius: 10px; padding: 12px 16px; font-size: 13px;
        }
        .gruppo-chip strong { color: #34D399; display: block; margin-bottom: 2px; }
        .gruppo-chip span { color: #94a3b8; }
        .timeline-item {
            display: flex; gap: 16px; margin-bottom: 20px; align-items: flex-start;
        }
        .timeline-dot {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(52,211,153,0.15); border: 2px solid #34D399;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .timeline-content p { color: #94a3b8; font-size: 14px; margin: 0; }
        .timeline-content strong { color: #e2e8f0; font-size: 15px; }
    </style>
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container" style="max-width:1100px; padding-top:30px;">
        <a href="home.php" class="back-btn">← Torna alla Home</a>

        <div class="blog-hero animated-fade">
            <img src="images/misteri.jpg" alt="Processione dei Misteri di Trapani">
            <div class="blog-hero-content">
                <div class="blog-tag">✝️ CULTURA &amp; TRADIZIONE</div>
                <h1 class="blog-title-big">La Processione dei Misteri<br>di Trapani</h1>
            </div>
        </div>

        <div class="blog-body">
            <article class="prose">
                <p>La <strong style="color:#34D399;">Processione dei Misteri di Trapani</strong> è uno degli eventi religiosi e folkloristici più antichi, solenni e spettacolari di tutto il Meridione d'Italia. Si svolge ogni anno durante la Settimana Santa e culmina il <strong>Venerdì Santo</strong>, quando la città intera si ferma per assistere o partecipare a una processione che dura ininterrottamente per oltre <strong>24 ore</strong>.</p>

                <div class="pullquote">
                    "Non è una semplice processione religiosa. È la città stessa che cammina: ogni famiglia, ogni rione, ogni artigiano porta sulle spalle la propria storia."
                </div>

                <h3>📜 Origini Storiche</h3>
                <p>Le origini della Processione risalgono al <strong>XVII secolo</strong>, quando a Trapani erano attive numerose <em>Maestranze</em> — le corporazioni medievali degli artigiani — che gareggiavano tra loro nella devozione alla Vergine Maria e alla Passione di Cristo. Ogni corporazione commissionò a scultori locali uno o più <em>Misteri</em>: gruppi scultorei lignei policromi che raffigurano le scene salienti della Via Crucis.</p>
                <p>Le statue, note come <em>Vare</em>, sono capolavori assoluti dell'arte barocca siciliana. Alcune di esse risalgono al XVI e XVII secolo e sono opera di maestri scultori come Alberto Tipa e Giovanni Matera. Realizzate in legno di cipresso, tela e colla, e riccamente dipinte, le Vare rappresentano ancora oggi il patrimonio artistico più prezioso di Trapani.</p>

                <h3>🎭 I 20 Misteri</h3>
                <p>Il corteo è composto da <strong>20 gruppi scultorei</strong>, ciascuno portato in processione dai confratelli della corporazione di appartenenza. Tra i più celebri:</p>
                <div class="gruppi-grid">
                    <div class="gruppo-chip">
                        <strong>L'Orazione nell'Orto</strong>
                        <span>Maestranza dei Sarti</span>
                    </div>
                    <div class="gruppo-chip">
                        <strong>La Flagellazione</strong>
                        <span>Maestranza dei Calzolai</span>
                    </div>
                    <div class="gruppo-chip">
                        <strong>L'Incontro con la Veronica</strong>
                        <span>Maestranza dei Muratori</span>
                    </div>
                    <div class="gruppo-chip">
                        <strong>La Crocifissione</strong>
                        <span>Maestranza dei Pescatori</span>
                    </div>
                    <div class="gruppo-chip">
                        <strong>La Deposizione</strong>
                        <span>Maestranza degli Orafi</span>
                    </div>
                    <div class="gruppo-chip">
                        <strong>Il Sepolcro</strong>
                        <span>Maestranza dei Falegnami</span>
                    </div>
                </div>

                <h3>⏱️ Il Ritmo della Processione</h3>
                <p>La Processione si distingue per un elemento unico al mondo: il <em>annacata</em> (oscillazione ritmica). I portatori — detti <em>massari</em> — avanzano lentamente e con passo ondeggiante, facendo oscillare le Vare in modo sincrono a ritmo delle bande musicali che suonano marce funebri. Questo movimento, coordinato da un capo-portatore, crea un effetto visivo ipnotico e di grande potenza emotiva.</p>

                <h3>🌙 La Notte dei Misteri</h3>
                <div class="timeline-item">
                    <div class="timeline-dot">⛪</div>
                    <div class="timeline-content">
                        <strong>Giovedì Santo, ore 14:00</strong>
                        <p>Partenza solenne dalla Chiesa del Purgatorio, nel cuore del centro storico.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">🌙</div>
                    <div class="timeline-content">
                        <strong>Notte tra giovedì e venerdì</strong>
                        <p>Le Vare percorrono le vie del centro storico illuminate solo dai ceri. Momento di straordinaria magia.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">🌅</div>
                    <div class="timeline-content">
                        <strong>Venerdì Santo all'alba</strong>
                        <p>La processione si snoda verso il porto, dove il mare incontra il cielo in un'alba di grande emozione.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot">✅</div>
                    <div class="timeline-content">
                        <strong>Venerdì Santo, ore 14:00</strong>
                        <p>Rientro delle Vare nella Chiesa del Purgatorio, dopo oltre 24 ore di processione continua.</p>
                    </div>
                </div>
            </article>

            <aside class="info-sidebar">
                <div class="info-card">
                    <h4>📅 Info Evento 2026</h4>
                    <div class="info-row"><span>Data</span><span>3–4 Apr 2026</span></div>
                    <div class="info-row"><span>Durata</span><span>24+ ore</span></div>
                    <div class="info-row"><span>Partenza</span><span>Ch. del Purgatorio</span></div>
                    <div class="info-row"><span>Ingresso</span><span style="color:#34d399;">Gratuito</span></div>
                    <div class="info-row"><span>Vare</span><span>20 gruppi</span></div>
                    <div class="info-row"><span>Tradizione</span><span>Dal XVII sec.</span></div>
                </div>
                <div class="info-card">
                    <h4>🔗 Vivi i Misteri</h4>
                    <p style="color:#94a3b8; font-size:13px; line-height:1.6; margin-bottom:16px;">Prenota un trasporto con TrapaniHub e vivi la magia della Processione dei Misteri in modo comodo e sicuro.</p>
                    <a href="prenota.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none; padding:12px; font-size:14px; background:linear-gradient(135deg,#34D399,#00C9FF); color:#0f172a;">Prenota ora →</a>
                </div>
            </aside>
        </div>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>
