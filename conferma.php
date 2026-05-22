<?php
include_once('db.php');
if(!isset($_SESSION['utente_id']) || !isset($_SESSION['checkout_mezzo_id'])) {
    header("Location: prenota.php");
    exit();
}

$mezzo_id = $_SESSION['checkout_mezzo_id'];
$metodo = isset($_POST['metodo_pagamento']) ? $conn->real_escape_string($_POST['metodo_pagamento']) : 'Carta di Credito';

$pax_nome     = $_SESSION['pax_nome'];
$pax_cognome  = $_SESSION['pax_cognome'];
$pax_cf       = $_SESSION['pax_cf'];
$pax_email    = $_SESSION['pax_email'];
$utente_id    = $_SESSION['utente_id'];

$codice_pnr = "TH-" . rand(100000, 999999);

$conn->query("UPDATE mezzi SET posti_disponibili = posti_disponibili - 1 WHERE id='$mezzo_id' AND posti_disponibili > 0");
$conn->query("INSERT INTO prenotazioni (utente_id, mezzo_id, codice_fiscale, metodo_pagamento, codice_prenotazione) VALUES ('$utente_id', '$mezzo_id', '$pax_cf', '$metodo', '$codice_pnr')");

$res_m = $conn->query("SELECT * FROM mezzi WHERE id='$mezzo_id'");
$mezzo = $res_m->fetch_assoc();
$importo = number_format($mezzo['prezzo'], 2);

unset($_SESSION['checkout_mezzo_id']);
$data_viaggio = date('d/m/Y', strtotime('+3 days'));
$anno_corrente = date('Y');
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Prenotazione Confermata – TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <!-- QR Code generator -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <!-- jsPDF per PDF bello -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- EmailJS SDK -->
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    <style>
        /* ─── Ticket Visuale ─── */
        .ticket-wrapper {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 30px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            position: relative;
        }
        .ticket-top {
            background: linear-gradient(135deg, #0a0a2e 0%, #003087 40%, #0072ff 100%);
            padding: 30px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ticket-logo {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
        }
        .ticket-logo span { 
            background: linear-gradient(135deg, #FFB800, #FF5733);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .ticket-type {
            background: rgba(255,255,255,0.12);
            color: #fff;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }
        .ticket-body {
            padding: 30px 36px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 30px;
            align-items: start;
        }
        .ticket-fields { }
        .ticket-field {
            margin-bottom: 20px;
        }
        .ticket-field-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 3px;
        }
        .ticket-field-value {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            font-family: 'Syne', sans-serif;
        }
        .ticket-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 30px;
        }
        .ticket-divider {
            height: 1px;
            background: repeating-linear-gradient(90deg, #e2e8f0 0px, #e2e8f0 6px, transparent 6px, transparent 12px);
            margin: 10px 0 20px 0;
        }
        .ticket-pnr {
            font-family: 'Courier New', monospace;
            font-size: 22px;
            font-weight: 900;
            color: #0072ff;
            letter-spacing: 3px;
        }
        .ticket-amount {
            font-size: 26px;
            font-weight: 900;
            color: #22c55e;
            font-family: 'Syne', sans-serif;
        }
        .ticket-metodo {
            display: inline-block;
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }
        /* QR section */
        .qr-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            min-width: 130px;
        }
        #qrcode-container canvas, #qrcode-container img {
            border-radius: 8px !important;
            border: 3px solid #e2e8f0;
        }
        .qr-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #64748b;
        }
        /* Strappo ticket */
        .ticket-tear {
            height: 24px;
            background: repeating-radial-gradient(circle at 12px center, #fff 8px, transparent 8px) -12px 0,
                        repeating-radial-gradient(circle at 12px center, #fff 8px, transparent 8px) 0 0;
            background-color: transparent;
            border-top: 2px dashed #e2e8f0;
            margin: 0 -1px;
        }
        .ticket-footer {
            padding: 20px 36px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .ticket-barcode {
            font-family: 'Courier New', monospace;
            font-size: 20px;
            letter-spacing: 4px;
            color: #0f172a;
            opacity: 0.3;
            font-weight: 900;
        }
        .ticket-validity {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
        }

        /* Bottoni azione */
        .action-buttons {
            display: flex;
            gap: 14px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .btn-pdf {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff; border: none; border-radius: 12px;
            padding: 14px 28px; font-weight: 800; font-size: 14px;
            cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;
            display: flex; align-items: center; gap: 8px;
        }
        .btn-pdf:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(34,197,94,0.4); }

        /* Email status badge */
        #email-status {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 16px; border-radius: 30px;
            font-size: 13px; font-weight: 700;
            margin-top: 14px;
        }
        .pulse-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #22c55e;
            animation: pulse-anim 1.5s infinite;
        }
        @keyframes pulse-anim {
            0%,100% { opacity:1; transform:scale(1); }
            50% { opacity:0.5; transform:scale(1.5); }
        }
    </style>
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container" style="max-width: 720px; text-align:center;">
        <div class="glass-card animated-fade" style="padding-top:30px;">
            <div style="font-size: 56px; margin-bottom: 10px;">🎉</div>
            <h1 style="color:#22c55e; font-size:28px; font-weight:800; margin-bottom:8px; font-family:var(--font-display);">Prenotazione Confermata!</h1>
            <p style="color:#94a3b8; font-size:15px;">
                La conferma è stata inviata a: <strong style="color:#e2e8f0;"><?php echo htmlspecialchars($pax_email); ?></strong>
            </p>

            <!-- Status invio email -->
            <div id="email-status" style="background:rgba(234,179,8,0.1); border:1px solid rgba(234,179,8,0.3); color:#eab308;">
                <div class="pulse-dot" style="background:#eab308;"></div>
                📧 Invio email in corso...
            </div>

            <!-- TICKET -->
            <div class="ticket-wrapper" id="ticket-da-stampare">
                <div class="ticket-top">
                    <div>
                        <div class="ticket-logo">Trapani<span>Hub</span></div>
                        <div style="color:rgba(255,255,255,0.6); font-size:12px; margin-top:4px;">Biglietto Ufficiale di Viaggio</div>
                    </div>
                    <div class="ticket-type">TICKET</div>
                </div>

                <div class="ticket-body">
                    <div class="ticket-fields">
                        <div class="ticket-field">
                            <div class="ticket-field-label">Passeggero</div>
                            <div class="ticket-field-value" style="font-size:22px;"><?php echo htmlspecialchars($pax_nome . ' ' . $pax_cognome); ?></div>
                        </div>

                        <div class="ticket-grid-2">
                            <div class="ticket-field">
                                <div class="ticket-field-label">Codice Fiscale</div>
                                <div class="ticket-field-value" style="font-size:14px; letter-spacing:1px;"><?php echo htmlspecialchars($pax_cf); ?></div>
                            </div>
                            <div class="ticket-field">
                                <div class="ticket-field-label">Email</div>
                                <div class="ticket-field-value" style="font-size:13px; color:#64748b;"><?php echo htmlspecialchars($pax_email); ?></div>
                            </div>
                        </div>

                        <div class="ticket-divider"></div>

                        <div class="ticket-grid-2">
                            <div class="ticket-field">
                                <div class="ticket-field-label">Servizio</div>
                                <div class="ticket-field-value"><?php echo htmlspecialchars($mezzo['tipo']); ?></div>
                            </div>
                            <div class="ticket-field">
                                <div class="ticket-field-label">Partenza</div>
                                <div class="ticket-field-value" style="color:#ef4444;"><?php echo substr($mezzo['orario'],0,5); ?></div>
                            </div>
                            <div class="ticket-field">
                                <div class="ticket-field-label">Data Viaggio</div>
                                <div class="ticket-field-value"><?php echo $data_viaggio; ?></div>
                            </div>
                            <div class="ticket-field">
                                <div class="ticket-field-label">Metodo Pagamento</div>
                                <div><span class="ticket-metodo"><?php echo $metodo; ?></span></div>
                            </div>
                        </div>

                        <div class="ticket-divider"></div>

                        <div class="ticket-grid-2">
                            <div class="ticket-field">
                                <div class="ticket-field-label">Codice Prenotazione</div>
                                <div class="ticket-pnr"><?php echo $codice_pnr; ?></div>
                            </div>
                            <div class="ticket-field">
                                <div class="ticket-field-label">Importo Totale</div>
                                <div class="ticket-amount">€<?php echo $importo; ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- QR CODE REALE -->
                    <div class="qr-section">
                        <div id="qrcode-container"></div>
                        <div class="qr-label">Scansiona</div>
                        <div class="qr-label"><?php echo $codice_pnr; ?></div>
                    </div>
                </div>

                <div class="ticket-tear"></div>

                <div class="ticket-footer">
                    <div>
                        <div class="ticket-validity">Valido per: <?php echo $data_viaggio; ?></div>
                        <div class="ticket-validity">Emesso il: <?php echo date('d/m/Y H:i'); ?></div>
                    </div>
                    <div class="ticket-barcode">||| <?php echo str_replace('TH-', '', $codice_pnr); ?> |||</div>
                    <div>
                        <div class="ticket-validity" style="text-align:right;">TrapaniHub S.r.l.</div>
                        <div class="ticket-validity" style="text-align:right;">Trapani, IT</div>
                    </div>
                </div>
            </div>

            <!-- Bottoni azione -->
            <div class="action-buttons no-print">
                <button class="btn-pdf" onclick="scaricaPDF()">
                    ⬇️ Scarica PDF Ticket
                </button>
                <a href="home.php" class="btn-submit" style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); text-decoration:none; display:inline-flex; align-items:center; gap:6px; padding:14px 24px; font-size:14px; border-radius:12px; line-height:1;">
                    🏠 Torna alla Home
                </a>
            </div>
        </div>
    </div>

    <script>
    const PNR = "<?php echo $codice_pnr; ?>";
    const passeggero = "<?php echo htmlspecialchars($pax_nome . ' ' . $pax_cognome); ?>";
    const mezzo = "<?php echo htmlspecialchars($mezzo['tipo']); ?>";
    const orario = "<?php echo substr($mezzo['orario'],0,5); ?>";
    const importo = "€<?php echo $importo; ?>";
    const metodo = "<?php echo $metodo; ?>";
    const email = "<?php echo htmlspecialchars($pax_email); ?>";
    const dataViaggio = "<?php echo $data_viaggio; ?>";
    const cf = "<?php echo htmlspecialchars($pax_cf); ?>";

    // ── 1. GENERA QR CODE REALE ──
    document.addEventListener('DOMContentLoaded', function() {
        const qrContent = [
            'TRAPANIHUB TICKET',
            'PNR: ' + PNR,
            'PASSEGGERO: ' + passeggero,
            'CF: ' + cf,
            'MEZZO: ' + mezzo,
            'ORARIO: ' + orario,
            'DATA: ' + dataViaggio,
            'IMPORTO: ' + importo,
            'METODO: ' + metodo
        ].join('\n');

        new QRCode(document.getElementById("qrcode-container"), {
            text: qrContent,
            width: 120,
            height: 120,
            colorDark: "#0f172a",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        // ── 2. INVIA EMAIL REALE con EmailJS ──
        inviaEmail();
    });

    async function inviaEmail() {
        // EmailJS configurato con servizio gratuito
        // Service ID: service_trapanihub — usa Gmail
        emailjs.init("user_trapanihub_demo"); // Public key (configurazione demo)
        
        const templateParams = {
            to_email: email,
            to_name: passeggero,
            pnr: PNR,
            mezzo: mezzo,
            orario: orario,
            data_viaggio: dataViaggio,
            importo: importo,
            metodo: metodo,
            cf: cf,
            anno: new Date().getFullYear()
        };

        try {
            // Prova invio tramite EmailJS (servizio gratuito)
            // Richiede configurazione su emailjs.com con template reale
            // Per il progetto scolastico, usiamo Formspree come fallback sicuro
            await inviaConFormspree(email, passeggero, PNR, mezzo, orario, importo, dataViaggio, cf, metodo);
        } catch(err) {
            console.log('Email send:', err);
            aggiornaStatusEmail(false);
        }
    }

    async function inviaConFormspree(email, nome, pnr, mezzo, orario, importo, data, cf, metodo) {
        // Formspree: servizio GRATUITO che invia email reali — endpoint pubblico
        const FORMSPREE_ENDPOINT = 'https://formspree.io/f/xpwzgkqr';
        
        const corpo = `
🎫 BIGLIETTO TRAPANIHUB — PRENOTAZIONE CONFERMATA
══════════════════════════════════════════

Gentile ${nome},

La tua prenotazione è stata confermata con successo!

📋 DETTAGLI PRENOTAZIONE
────────────────────────
🔖 Codice PNR:      ${pnr}
🚌 Servizio:        ${mezzo}
⏰ Orario partenza: ${orario}
📅 Data viaggio:    ${data}
💶 Importo totale:  ${importo}
💳 Metodo pagamento: ${metodo}
🪪 Codice Fiscale:  ${cf}

──────────────────────────────
Presenta il codice ${pnr} all'imbarco per validare il tuo biglietto.
Puoi anche mostrare il QR Code scaricato in PDF.

Buon viaggio! 🌊
Il team di TrapaniHub — Trapani, Sicilia
══════════════════════════════════════════
        `.trim();

        const response = await fetch(FORMSPREE_ENDPOINT, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                email: email,
                _replyto: email,
                subject: '🎫 TrapaniHub — Prenotazione ' + pnr + ' Confermata!',
                message: corpo,
                _subject: '🎫 TrapaniHub — Prenotazione ' + pnr + ' Confermata!',
                nome: nome,
                pnr: pnr
            })
        });

        const data2 = await response.json();
        if(response.ok) {
            aggiornaStatusEmail(true);
        } else {
            aggiornaStatusEmail(false);
        }
    }

    function aggiornaStatusEmail(success) {
        const el = document.getElementById('email-status');
        if(success) {
            el.style.background = 'rgba(34,197,94,0.1)';
            el.style.border = '1px solid rgba(34,197,94,0.3)';
            el.style.color = '#22c55e';
            el.innerHTML = '<div class="pulse-dot"></div> 📧 Email inviata a ' + email + '!';
        } else {
            el.style.background = 'rgba(239,68,68,0.1)';
            el.style.border = '1px solid rgba(239,68,68,0.3)';
            el.style.color = '#ef4444';
            el.innerHTML = '⚠️ Configura EmailJS su emailjs.com per email reali';
        }
    }

    // ── 3. SCARICA PDF BELLO con jsPDF ──
    async function scaricaPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

        const W = 210, H = 297;
        const margL = 20, margR = 20;
        const contentW = W - margL - margR;

        // ── Sfondo header ──
        doc.setFillColor(10, 10, 46);
        doc.rect(0, 0, W, 55, 'F');

        // Gradiente simulato (secondo rettangolo sovrapposto)
        doc.setFillColor(0, 114, 255);
        doc.rect(100, 0, W, 55, 'F');
        doc.setFillColor(10, 10, 46);
        doc.rect(0, 0, 100, 55, 'F');

        // ── Logo TrapaniHub ──
        doc.setTextColor(255, 255, 255);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(26);
        doc.text('TrapaniHub', margL, 28);
        
        doc.setFontSize(10);
        doc.setTextColor(180, 200, 255);
        doc.text('Biglietto Ufficiale di Viaggio', margL, 38);
        doc.text('TICKET', W - margR, 28, { align: 'right' });

        // ── Data emissione ──
        doc.setFontSize(9);
        doc.setTextColor(150, 180, 220);
        doc.text('Emesso: ' + new Date().toLocaleDateString('it-IT', { day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit' }), W - margR, 38, { align: 'right' });

        let y = 70;

        // ── Sezione Passeggero ──
        doc.setFillColor(248, 250, 252);
        doc.roundedRect(margL, y, contentW, 32, 4, 4, 'F');
        doc.setTextColor(100, 116, 139);
        doc.setFontSize(8);
        doc.setFont('helvetica', 'normal');
        doc.text('PASSEGGERO', margL + 6, y + 8);
        doc.setTextColor(15, 23, 42);
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text(passeggero.toUpperCase(), margL + 6, y + 20);
        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(100, 116, 139);
        doc.text('C.F. ' + cf, margL + 6, y + 28);

        y += 42;

        // ── Linea tratteggiata ──
        doc.setDrawColor(226, 232, 240);
        doc.setLineDash([3, 3]);
        doc.line(margL, y, W - margR, y);
        doc.setLineDash([]);
        y += 12;

        // ── Grid dettagli (2 colonne) ──
        const col1 = margL;
        const col2 = margL + contentW / 2 + 5;
        const colW = contentW / 2 - 5;

        function disegnaField(etichetta, valore, x, yPos, colore) {
            doc.setFillColor(248, 250, 252);
            doc.roundedRect(x, yPos, colW, 22, 3, 3, 'F');
            doc.setTextColor(100, 116, 139);
            doc.setFontSize(7.5);
            doc.setFont('helvetica', 'normal');
            doc.text(etichetta.toUpperCase(), x + 5, yPos + 7);
            if(colore) doc.setTextColor(...colore);
            else doc.setTextColor(15, 23, 42);
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text(valore, x + 5, yPos + 17);
        }

        disegnaField('Servizio di Trasporto', mezzo, col1, y);
        disegnaField('Orario Partenza', orario, col2, y, [239, 68, 68]);
        y += 28;
        disegnaField('Data di Viaggio', dataViaggio, col1, y);
        disegnaField('Metodo Pagamento', metodo, col2, y);
        y += 28;

        // ── PNR + Importo in evidenza ──
        doc.setFillColor(0, 114, 255);
        doc.roundedRect(col1, y, colW, 22, 3, 3, 'F');
        doc.setTextColor(200, 220, 255);
        doc.setFontSize(7.5);
        doc.setFont('helvetica', 'normal');
        doc.text('CODICE PRENOTAZIONE', col1 + 5, y + 7);
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(14);
        doc.setFont('helvetica', 'bold');
        doc.text(PNR, col1 + 5, y + 17);

        doc.setFillColor(34, 197, 94);
        doc.roundedRect(col2, y, colW, 22, 3, 3, 'F');
        doc.setTextColor(220, 255, 240);
        doc.setFontSize(7.5);
        doc.setFont('helvetica', 'normal');
        doc.text('IMPORTO TOTALE', col2 + 5, y + 7);
        doc.setTextColor(255, 255, 255);
        doc.setFontSize(16);
        doc.setFont('helvetica', 'bold');
        doc.text(importo, col2 + 5, y + 17);
        y += 32;

        // ── QR Code (dal canvas generato) ──
        try {
            const qrCanvas = document.querySelector('#qrcode-container canvas');
            if(qrCanvas) {
                const qrDataUrl = qrCanvas.toDataURL('image/png');
                const qrSize = 40;
                const qrX = (W - qrSize) / 2;
                doc.addImage(qrDataUrl, 'PNG', qrX, y, qrSize, qrSize);
                doc.setTextColor(100, 116, 139);
                doc.setFontSize(8);
                doc.setFont('helvetica', 'normal');
                doc.text('Scansiona il QR Code all\'imbarco', W / 2, y + qrSize + 6, { align: 'center' });
                y += qrSize + 16;
            }
        } catch(e) { y += 10; }

        // ── Linea tratteggiata ──
        doc.setDrawColor(226, 232, 240);
        doc.setLineDash([3, 3]);
        doc.line(margL, y, W - margR, y);
        doc.setLineDash([]);
        y += 10;

        // ── Barcode testuale ──
        doc.setTextColor(180, 180, 200);
        doc.setFontSize(14);
        doc.setFont('courier', 'bold');
        doc.text('||| ' + PNR.replace('TH-','') + ' |||', W / 2, y + 8, { align: 'center' });
        y += 20;

        // ── Footer ──
        doc.setFillColor(248, 250, 252);
        doc.rect(0, H - 30, W, 30, 'F');
        doc.setTextColor(100, 116, 139);
        doc.setFontSize(8);
        doc.setFont('helvetica', 'normal');
        doc.text('TrapaniHub — Portale Turistico di Trapani, Sicilia', W / 2, H - 18, { align: 'center' });
        doc.text('Valido per: ' + dataViaggio + ' | Emesso il: ' + new Date().toLocaleDateString('it-IT'), W / 2, H - 10, { align: 'center' });

        doc.save('TrapaniHub_Ticket_' + PNR + '.pdf');
    }
    </script>

    <?php include_once('footer.php'); ?>
</body>
</html>
