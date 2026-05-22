<?php
include_once('db.php');
if(!isset($_SESSION['utente_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Le Vie del Sale – TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .blog-hero {
            position: relative; height: 420px; overflow: hidden;
            border-radius: 20px; margin-bottom: 50px;
        }
        .blog-hero img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.55); transition: transform 0.8s ease;
        }
        .blog-hero:hover img { transform: scale(1.04); }
        .blog-hero-content {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: 40px;
            background: linear-gradient(to top, rgba(7,6,15,0.95) 0%, transparent 100%);
        }
        .blog-tag {
            display: inline-block;
            background: var(--grad-ocean);
            color: #0f172a; font-weight: 800; font-size: 11px;
            letter-spacing: 2px; text-transform: uppercase;
            padding: 5px 14px; border-radius: 30px; margin-bottom: 12px;
        }
        .blog-title-big {
            font-family: var(--font-display);
            font-size: clamp(32px, 5vw, 52px); font-weight: 800; line-height: 1.15;
            background: linear-gradient(135deg, #fff 0%, #00C9FF 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .blog-body { display: grid; grid-template-columns: 1fr 340px; gap: 40px; align-items: start; }
        @media(max-width:768px) { .blog-body { grid-template-columns: 1fr; } }
        .prose p { color: #cbd5e1; font-size: 17px; line-height: 1.9; margin-bottom: 22px; }
        .prose h3 {
            font-family: var(--font-display); font-size: 22px; font-weight: 800;
            color: #00C9FF; margin: 36px 0 14px 0;
            border-left: 4px solid #00C9FF; padding-left: 14px;
        }
        .info-sidebar { position: sticky; top: 90px; }
        .info-card {
            background: rgba(0,201,255,0.07);
            border: 1px solid rgba(0,201,255,0.25);
            border-radius: 16px; padding: 28px; margin-bottom: 20px;
        }
        .info-card h4 {
            font-family: var(--font-display); color: #00C9FF;
            font-size: 14px; letter-spacing: 2px;
            text-transform: uppercase; margin-bottom: 14px;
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
        .back-btn:hover { color: #00C9FF; border-color: rgba(0,201,255,0.4); background: rgba(0,201,255,0.05); }
        .pullquote {
            border-left: 4px solid #00C9FF; padding: 20px 28px; margin: 30px 0;
            background: rgba(0,201,255,0.05); border-radius: 0 12px 12px 0;
            font-size: 20px; font-style: italic; color: #8de8ff; line-height: 1.6;
        }
        .colori-tramonto {
            display: flex; gap: 10px; margin: 20px 0; flex-wrap: wrap;
        }
        .colore-chip {
            padding: 8px 16px; border-radius: 30px; font-size: 13px; font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container" style="max-width:1100px; padding-top:30px;">
        <a href="home.php" class="back-btn">← Torna alla Home</a>

        <div class="blog-hero animated-fade">
            <img src="images/saline.jpg" alt="Saline di Trapani">
            <div class="blog-hero-content">
                <div class="blog-tag">🌿 NATURA &amp; PAESAGGIO</div>
                <h1 class="blog-title-big">Le Vie del Sale<br>Saline di Trapani e Paceco</h1>
            </div>
        </div>

        <div class="blog-body">
            <article class="prose">
                <p>La <strong style="color:#00C9FF;">Riserva Naturale Orientata delle Saline di Trapani e Paceco</strong> è uno dei paesaggi più magici e suggestivi di tutta la Sicilia. Percorrendo il litorale che da Trapani conduce verso Marsala, si dispiega davanti agli occhi uno scenario di incredibile bellezza: vasche scintillanti, mulini a vento bianchi come la calce e un orizzonte che al tramonto si tinge di rosso, arancio e porpora.</p>

                <div class="pullquote">
                    "Al tramonto, le saline sembrano specchi infuocati: l'acqua diventa oro, poi rame, poi viola. È uno dei pochi posti al mondo dove il cielo e la terra si confondono."
                </div>

                <h3>🏭 Una Tradizione Millenaria</h3>
                <p>La produzione del sale a Trapani risale all'età fenicia, oltre 2.500 anni fa. I Fenici, abili navigatori e commercianti, compresero subito il potenziale di questo tratto di costa pianeggiante e poco profondo, perfetto per la raccolta del sale marino attraverso l'evaporazione naturale dell'acqua. Nel corso dei secoli, la tecnica si è raffinata ma i principi fondamentali sono rimasti gli stessi: l'acqua del mare viene guidata attraverso una serie di vasche comunicanti, dove il progressivo innalzamento della temperatura e l'azione del vento causano l'evaporazione, lasciando depositarsi i cristalli di cloruro di sodio sul fondo.</p>

                <p>I <strong>mulini a vento</strong>, veri protagonisti del paesaggio, erano utilizzati per pompare l'acqua da una vasca all'altra e per macinare il sale prima della commercializzazione. Alcuni di questi mulini, oggi splendidamente restaurati, risalgono al XV-XVI secolo e costituiscono dei monumenti storici a pieno titolo.</p>

                <h3>🦩 La Fauna: Fenicotteri e Avifauna</h3>
                <p>La Riserva Naturale è un paradiso per il birdwatching. Le vasche salate ospitano oltre 200 specie di uccelli, tra cui il celeberrimo <strong>fenicottero rosa</strong> (Phoenicopterus roseus), che qui trova un habitat ideale per nutrirsi di alghe e crostacei microscopici. La presenza dei fenicotteri è diventata quasi costante negli ultimi vent'anni: oggi è comune vederne decine, talvolta centinaia, muoversi in eleganti formazioni rosa nelle acque basse.</p>
                <p>Tra le altre specie osservabili: airone cenerino, avocetta, cavaliere d'Italia, piviere dorato e, durante le migrazioni autunnali e primaverili, una grande varietà di limicoli provenienti dal Nord Europa.</p>

                <h3>🌅 I Colori del Tramonto</h3>
                <p>Il momento più spettacolare alle Saline è senza dubbio il tramonto. I diversi stadi di concentrazione salina fanno sì che le vasche assumano colorazioni differenti durante le ore del giorno:</p>
                <div class="colori-tramonto">
                    <div class="colore-chip" style="background:rgba(255,100,50,0.2); border:1px solid rgba(255,100,50,0.4); color:#ff9977;">🟠 Arancio Bruciato</div>
                    <div class="colore-chip" style="background:rgba(255,180,0,0.2); border:1px solid rgba(255,180,0,0.4); color:#FFB800;">🟡 Oro Liquido</div>
                    <div class="colore-chip" style="background:rgba(255,80,140,0.2); border:1px solid rgba(255,80,140,0.4); color:#ff8db8;">🌸 Rosa Antico</div>
                    <div class="colore-chip" style="background:rgba(139,92,246,0.2); border:1px solid rgba(139,92,246,0.4); color:#a78bfa;">💜 Viola Magico</div>
                </div>
                <p>Questo fenomeno è dovuto alla presenza di microorganismi alofili — batteri e alghe capaci di vivere in acque ad altissima concentrazione salina — che producono pigmenti naturali, colorando letteralmente le vasche come una tavolozza di un pittore impressionista.</p>

                <h3>🚶 Il Percorso delle Vie del Sale</h3>
                <p>Il percorso ciclopedonale <em>Vie del Sale</em> collega Trapani a Marsala attraverso 30 chilometri di sentieri pianeggianti immersi nella natura. È il modo più autentico per vivere questo territorio: a piedi o in bicicletta, con il profumo del salmarino nell'aria e il lento scivolare delle nuvole riflesso nelle vasche. Lungo il percorso si incontrano antichi casali salinari, piccoli musei etnografici e zone di sosta attrezzate.</p>
            </article>

            <aside class="info-sidebar">
                <div class="info-card">
                    <h4>📍 Informazioni Utili</h4>
                    <div class="info-row">
                        <span>Accesso</span>
                        <span style="color:#34d399;">Gratuito</span>
                    </div>
                    <div class="info-row">
                        <span>Apertura</span>
                        <span>Sempre</span>
                    </div>
                    <div class="info-row">
                        <span>Percorso</span>
                        <span>30 km</span>
                    </div>
                    <div class="info-row">
                        <span>Difficoltà</span>
                        <span>Facile</span>
                    </div>
                    <div class="info-row">
                        <span>Miglior periodo</span>
                        <span>Apr–Ott</span>
                    </div>
                    <div class="info-row">
                        <span>Fenicotteri</span>
                        <span>Tutto l'anno</span>
                    </div>
                </div>
                <div class="info-card">
                    <h4>🔗 Raggiungi le Saline</h4>
                    <p style="color:#94a3b8; font-size:13px; line-height:1.6; margin-bottom:16px;">Prenota un trasporto con TrapaniHub e raggiungi comodamente le Saline di Trapani.</p>
                    <a href="prenota.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none; padding:12px; font-size:14px; background: var(--grad-ocean); color:#0f172a;">Prenota ora →</a>
                </div>
            </aside>
        </div>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>
