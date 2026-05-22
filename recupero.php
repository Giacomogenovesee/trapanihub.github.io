<?php
include_once('db.php');
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ripristino Account - TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>.container-recupero { max-width:440px; margin: 100px auto; text-align:center; }</style>
</head>
<body>
    <div class="overlay-tint"></div>
    <div class="container-recupero animated-fade">
        <div class="glass-card">
            <h2 style="font-weight: 800; margin-bottom: 10px;">Ripristino Account</h2>
            <p style="color:#64748b; font-size:14px; margin-bottom: 25px;">Inserisci il cellulare per ricevere un codice OTP di verifica simulato.</p>
            
            <div id="step-cellulare">
                <div class="input-group">
                    <label>Cellulare</label>
                    <input type="tel" id="telefono" class="form-control" placeholder="333 1234567">
                </div>
                <button type="button" class="btn-submit" onclick="inviaOTP()">Ricevi SMS OTP</button>
            </div>

            <div id="step-otp" style="display:none;">
                <div class="input-group">
                    <label>Codice di sblocco ricevuto</label>
                    <input type="text" id="codice_inserito" class="form-control" placeholder="0000" maxlength="4" style="text-align:center; font-size:22px; letter-spacing:8px; font-weight:800; color:#00f2fe;">
                </div>
                <button type="button" class="btn-submit" onclick="verificaOTP()" style="background:var(--grad-sunset);">Conferma Codice</button>
            </div>

            <div id="step-nuova-pass" style="display:none;">
                <div class="input-group">
                    <label>Nuova Password</label>
                    <input type="password" id="nuova_pass" class="form-control" placeholder="••••••••">
                </div>
                <button type="button" class="btn-submit" onclick="salvaNuovaPassword()">Salva Modifiche</button>
            </div>
            
            <p style="margin-top:25px;"><a href="index.php" style="color:#94a3b8; text-decoration:none; font-size:14px;">Torna al login</a></p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>