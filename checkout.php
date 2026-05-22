<?php
include_once('db.php');
if(!isset($_SESSION['utente_id'])) { header("Location: index.php"); exit(); }

if(!isset($_POST['mezzo_id']) && !isset($_SESSION['checkout_mezzo_id'])) {
    header("Location: prenota.php");
    exit();
}

if(isset($_POST['mezzo_id'])) {
    $_SESSION['checkout_mezzo_id'] = $_POST['mezzo_id'];
}

$mezzo_id = $_SESSION['checkout_mezzo_id'];
$res = $conn->query("SELECT * FROM mezzi WHERE id='$mezzo_id'");
$mezzo = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dettagli Passeggero - TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container" style="max-width: 600px;">
        <div class="glass-card animated-fade">
            <h2 style="margin-bottom: 15px;">Dettagli di Prenotazione</h2>
            <p style="color:#94a3b8; font-size:14px; margin-bottom: 25px;">Stai prenotando: <strong><?php echo $mezzo['tipo']; ?> (ore <?php echo substr($mezzo['orario'],0,5); ?>)</strong> a <strong>€<?php echo number_format($mezzo['prezzo'], 2); ?></strong></p>
            
            <form action="pagamento.php" method="POST">
                <div class="input-group">
                    <label>Nome Passeggero</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($_SESSION['utente_nome']); ?>" required>
                </div>
                <div class="input-group">
                    <label>Cognome Passeggero</label>
                    <input type="text" name="cognome" class="form-control" value="<?php echo htmlspecialchars($_SESSION['utente_cognome']); ?>" required>
                </div>
                <div class="input-group">
                    <label>Codice Fiscale</label>
                    <input type="text" name="codice_fiscale" class="form-control" placeholder="RSSMRA80A01H501W" maxlength="16" required style="text-transform: uppercase;">
                </div>
                <div class="input-group">
                    <label>Indirizzo Email per Ricevuta PDF</label>
                    <input type="email" name="email_conferma" class="form-control" placeholder="tua@email.com" required>
                </div>
                
                <button type="submit" class="btn-submit" style="margin-top: 15px;">Procedi al Pagamento sicuro</button>
            </form>
        </div>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>