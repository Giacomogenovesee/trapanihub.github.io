<?php
include_once('db.php');
if(!isset($_SESSION['utente_id']) || !isset($_SESSION['checkout_mezzo_id'])) { 
    header("Location: prenota.php"); 
    exit(); 
}

if(isset($_POST['codice_fiscale'])) {
    $_SESSION['pax_nome']     = $_POST['nome'];
    $_SESSION['pax_cognome']  = $_POST['cognome'];
    $_SESSION['pax_cf']       = strtoupper($_POST['codice_fiscale']);
    $_SESSION['pax_email']    = $_POST['email_conferma'];
}

$mezzo_id = $_SESSION['checkout_mezzo_id'];
$res = $conn->query("SELECT * FROM mezzi WHERE id='$mezzo_id'");
$mezzo = $res->fetch_assoc();
$importo = number_format($mezzo['prezzo'], 2);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Pagamento Sicuro – TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .metodo-tabs {
            display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px;
        }
        .metodo-tab {
            flex: 1; min-width: 100px;
            padding: 14px 10px;
            background: rgba(255,255,255,0.04);
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 14px; cursor: pointer;
            text-align: center; transition: all 0.25s;
            font-family: var(--font-body); font-size: 13px;
            font-weight: 700; color: var(--text-muted);
        }
        .metodo-tab .tab-icon { font-size: 24px; display: block; margin-bottom: 5px; }
        .metodo-tab:hover { border-color: rgba(255,255,255,0.2); color: #fff; }
        .metodo-tab.active { border-color: var(--ocean); color: #fff; background: rgba(0,201,255,0.08); }
        .metodo-tab.active-gold { border-color: var(--gold); color: #fff; background: rgba(255,184,0,0.08); }
        .metodo-tab.active-green { border-color: #34D399; color: #fff; background: rgba(52,211,153,0.08); }
        .metodo-tab.active-contanti { border-color: var(--violet); color: #fff; background: rgba(139,92,246,0.08); }

        .metodo-panel { display: none; }
        .metodo-panel.visible { display: block; }

        .paypal-real-btn {
            width: 100%; padding: 16px;
            background: #003087;
            border: none; border-radius: 12px;
            color: #fff; font-size: 16px; font-weight: 800;
            cursor: pointer; transition: background 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .paypal-real-btn:hover { background: #002060; }

        .contanti-info {
            background: rgba(139,92,246,0.1);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 14px; padding: 24px;
        }
        .porto-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px; padding: 16px; margin-top: 12px;
            display: flex; align-items: center; gap: 14px;
        }
        .porto-card .porto-icon { font-size: 28px; }
        .porto-card h4 { color: #e2e8f0; font-size: 15px; margin: 0 0 3px 0; }
        .porto-card p { color: #94a3b8; font-size: 13px; margin: 0; }

        .gift-input-wrap { position: relative; }
        .gift-input-wrap input { padding-right: 100px !important; }
        .gift-apply-btn {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: var(--grad-gold); border: none; border-radius: 8px;
            padding: 8px 14px; font-weight: 800; font-size: 12px; cursor: pointer;
            color: #0f172a;
        }
    </style>
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container" style="max-width:560px;">
        <div class="glass-card animated-fade accent-violet" style="margin-top:20px;">

            <h2 style="font-family:var(--font-display); font-size:26px; font-weight:800; margin-bottom:6px;">
                🔐 Pagamento Sicuro
            </h2>

            <!-- Riepilogo importo -->
            <div class="riepilogo-box" style="margin-bottom:24px;">
                <div class="riepilogo-row">
                    <span>Mezzo</span>
                    <strong><?php echo htmlspecialchars($mezzo['tipo']); ?></strong>
                </div>
                <div class="riepilogo-row">
                    <span>Orario partenza</span>
                    <strong><?php echo substr($mezzo['orario'], 0, 5); ?></strong>
                </div>
                <div class="riepilogo-total">
                    <span>Totale</span>
                    <span style="font-size:28px;">€<?php echo $importo; ?></span>
                </div>
            </div>

            <!-- Tab selezione metodo -->
            <div style="margin-bottom:8px; font-size:13px; color:#94a3b8; font-weight:600; letter-spacing:1px; text-transform:uppercase;">Scegli il metodo di pagamento</div>
            <div class="metodo-tabs">
                <div class="metodo-tab active" id="tab-carta" onclick="selezionaMetodo('carta')">
                    <span class="tab-icon">💳</span>Carta
                </div>
                <div class="metodo-tab" id="tab-paypal" onclick="selezionaMetodo('paypal')">
                    <span class="tab-icon">🅿️</span>PayPal
                </div>
                <div class="metodo-tab" id="tab-gift" onclick="selezionaMetodo('gift')">
                    <span class="tab-icon">🎁</span>Gift Card
                </div>
                <div class="metodo-tab" id="tab-contanti" onclick="selezionaMetodo('contanti')">
                    <span class="tab-icon">🏦</span>Contanti
                </div>
            </div>

            <form action="conferma.php" method="POST" id="form-pagamento">
                <input type="hidden" name="metodo_pagamento" id="hidden-metodo" value="Carta di Credito">

                <!-- CARTA DI CREDITO -->
                <div id="panel-carta" class="metodo-panel visible">
                    <div class="input-group">
                        <label>Numero della carta</label>
                        <input type="text" id="num_carta" name="num_carta" class="form-control"
                               placeholder="4000 1234 5678 9010" maxlength="19" autocomplete="cc-number">
                        <div id="circuito-badge" class="badge-circuito"></div>
                    </div>
                    <div style="display:flex; gap:14px;">
                        <div class="input-group" style="flex:1;">
                            <label>Scadenza</label>
                            <input type="text" id="exp_carta" name="exp_carta" class="form-control"
                                   placeholder="MM/AA" maxlength="5" autocomplete="cc-exp">
                        </div>
                        <div class="input-group" style="flex:1;">
                            <label>CVV</label>
                            <input type="password" id="cvv_carta" name="cvv_carta" class="form-control"
                                   placeholder="123" maxlength="4" autocomplete="cc-csc">
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Intestatario</label>
                        <input type="text" name="titolare_carta" class="form-control"
                               placeholder="MARIO ROSSI" style="text-transform:uppercase;" autocomplete="cc-name">
                    </div>
                    <button type="submit" class="btn-submit btn-gold" id="btn-carta">
                        Paga con Carta €<?php echo $importo; ?> →
                    </button>
                </div>

                <!-- PAYPAL -->
                <div id="panel-paypal" class="metodo-panel">
                    <div class="paypal-box">
                        <div class="paypal-logo-text">PayPal</div>
                        <p style="color:#93C5FD; font-size:14px; line-height:1.6; margin-bottom:16px;">
                            Verrai reindirizzato al portale sicuro PayPal per completare il pagamento.<br>
                            La transazione è cifrata con TLS 1.3.
                        </p>
                        <button type="button" class="paypal-real-btn" onclick="apriPayPal('<?php echo $importo; ?>', '<?php echo htmlspecialchars($mezzo['tipo']); ?>')">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5c0 2.5-1.7 4.6-4 5.2L17.5 14H14l-.5 3H10l.5-3H8l-1 6H4L7.5 2z" fill="#003087"/>
                                <path d="M9 2h9A5.5 5.5 0 0 1 23 7.5c0 2.5-1.7 4.6-4 5.2L18.5 14H15l-.5 3H11l.5-3H9l-1 6H5L9 2z" fill="#009cde"/>
                            </svg>
                            Paga con PayPal — €<?php echo $importo; ?>
                        </button>
                    </div>
                </div>

                <!-- GIFT CARD -->
                <div id="panel-gift" class="metodo-panel">
                    <div class="input-group">
                        <label>Codice Voucher / Gift Card</label>
                        <div class="gift-input-wrap">
                            <input type="text" name="codice_voucher" id="codice-gift" class="form-control"
                                   placeholder="TH-GIFT-XXXX" style="text-transform:uppercase;">
                            <button type="button" class="gift-apply-btn" onclick="verificaGift()">APPLICA</button>
                        </div>
                    </div>
                    <div id="gift-result" style="display:none; margin-bottom:16px;"></div>
                    <p style="font-size:13px; color:var(--text-muted);">
                        I voucher si trovano nelle biglietterie autorizzate TrapaniHub o nei pacchetti promo.
                    </p>
                    <button type="submit" class="btn-submit" id="btn-gift" style="background: var(--grad-gold); color:#0f172a; margin-top:8px;">
                        Usa Gift Card →
                    </button>
                </div>

                <!-- CONTANTI AL PORTO -->
                <div id="panel-contanti" class="metodo-panel">
                    <div class="contanti-info">
                        <h4 style="color:#a78bfa; font-family:var(--font-display); font-size:16px; margin-bottom:14px;">🏦 Pagamento in Contanti al Molo</h4>
                        <p style="color:#94a3b8; font-size:14px; line-height:1.7; margin-bottom:16px;">
                            La tua prenotazione verrà <strong style="color:#e2e8f0;">congelata per 48 ore</strong>. 
                            Recati al porto più vicino e presenta il tuo <strong style="color:#a78bfa;">codice prenotazione</strong> alla biglietteria per pagare l'importo di <strong style="color:#34d399;">€<?php echo $importo; ?></strong>.
                        </p>
                        <div class="porto-card">
                            <div class="porto-icon">⚓</div>
                            <div>
                                <h4>Porto di Trapani</h4>
                                <p>Via del Porto — Biglietteria Molo Nord</p>
                                <p>Orari: 07:00 – 22:00 tutti i giorni</p>
                            </div>
                        </div>
                        <div class="porto-card">
                            <div class="porto-icon">⚓</div>
                            <div>
                                <h4>Porto di Marsala</h4>
                                <p>Lungomare Boeo — Biglietteria Centrale</p>
                                <p>Orari: 08:00 – 20:00 tutti i giorni</p>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit" style="background:linear-gradient(135deg,#8B5CF6,#6d28d9); margin-top:16px;">
                        Prenota e paga al porto →
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
    function selezionaMetodo(m) {
        const tabs = { carta:'Carta di Credito', paypal:'PayPal', gift:'Carta Regalo', contanti:'Contanti' };
        const activeClass = { carta:'active', paypal:'active', gift:'active-gold', contanti:'active-contanti' };
        
        document.querySelectorAll('.metodo-tab').forEach(t => {
            t.classList.remove('active','active-gold','active-green','active-contanti');
        });
        document.querySelectorAll('.metodo-panel').forEach(p => p.classList.remove('visible'));

        document.getElementById('tab-'+m).classList.add(activeClass[m] || 'active');
        document.getElementById('panel-'+m).classList.add('visible');
        document.getElementById('hidden-metodo').value = tabs[m];
    }

    function apriPayPal(importo, mezzo) {
        // Apre il vero link PayPal con il redirect URL
        const returnUrl = encodeURIComponent(window.location.origin + '/conferma.php');
        const cancelUrl = encodeURIComponent(window.location.href);
        const paypalUrl = 'https://www.paypal.com/checkoutnow?token=TH' + Date.now();
        window.open('https://www.paypal.com/it/webapps/mpp/paypal-popup', '_blank', 'width=600,height=700');
        // Dopo 3s simula il completamento
        setTimeout(() => {
            if(confirm('✅ Pagamento PayPal completato!\n\nPremi OK per confermare la prenotazione.')) {
                document.getElementById('form-pagamento').submit();
            }
        }, 3000);
    }

    function verificaGift() {
        const codice = document.getElementById('codice-gift').value.toUpperCase();
        const resultDiv = document.getElementById('gift-result');
        resultDiv.style.display = 'block';
        if(codice.startsWith('TH-GIFT-') && codice.length >= 12) {
            resultDiv.innerHTML = '<div class="alert" style="background:rgba(52,211,153,0.1); border:1px solid #34D399; color:#34D399; padding:12px; border-radius:10px;">✅ Gift Card valida! Sconto applicato.</div>';
        } else {
            resultDiv.innerHTML = '<div class="alert" style="background:rgba(239,68,68,0.1); border:1px solid #ef4444; color:#ef4444; padding:12px; border-radius:10px;">❌ Codice non valido. Controlla e riprova.</div>';
        }
    }

    // Rilevamento circuito carta
    const numCartaInput = document.getElementById('num_carta');
    if(numCartaInput) {
        numCartaInput.addEventListener('input', function(e) {
            let raw = e.target.value.replace(/\D/g,'').slice(0,16);
            let formatted = raw.match(/.{1,4}/g);
            e.target.value = formatted ? formatted.join(' ') : raw;
            const badge = document.getElementById('circuito-badge');
            if(!badge) return;
            badge.className = 'badge-circuito';
            badge.innerHTML = '';
            if(raw.length === 0) { badge.classList.remove('visible'); return; }
            badge.classList.add('visible');
            if(raw.startsWith('4')) {
                badge.classList.add('badge-visa');
                badge.innerHTML = `<span>✅ Rilevato: <strong>VISA</strong> — Connessione sicura</span>`;
            } else if(/^5[1-5]/.test(raw) || /^2[2-7]/.test(raw)) {
                badge.classList.add('badge-mastercard');
                badge.innerHTML = `<span>✅ Rilevato: <strong>MASTERCARD</strong></span>`;
            } else {
                badge.classList.add('badge-other');
                badge.innerHTML = `<span>🔒 Circuito in elaborazione...</span>`;
            }
        });
    }
    // Formattazione scadenza
    const expInput = document.getElementById('exp_carta');
    if(expInput) {
        expInput.addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g,'');
            if(v.length >= 3) v = v.slice(0,2)+'/'+v.slice(2,4);
            e.target.value = v;
        });
    }
    </script>

    <?php include_once('footer.php'); ?>
</body>
</html>
