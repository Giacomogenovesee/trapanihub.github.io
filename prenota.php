<?php
include_once('db.php');
if(!isset($_SESSION['utente_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Viaggi & Prenotazioni - TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="overlay-tint"></div>
    <?php include_once('header.php'); ?>

    <div class="container">
        <div style="text-align: center; margin-bottom: 40px;" class="animated-fade">
            <h1 style="font-size:36px; font-weight:800;">Sistema Prenotazione Posti</h1>
            <p style="color:#94a3b8; margin-top:5px;">Scegli il mezzo di trasporto. I posti sono limitati: se esauriti, il pulsante diventerà grigio automaticamente.</p>
        </div>

        <div class="grid-3">
            <?php
            $risultato = $conn->query("SELECT * FROM mezzi");
            while ($mezzo = $risultato->fetch_assoc()) {
                $disponibile = $mezzo['posti_disponibili'] > 0;
                ?>
                <div class="glass-card animated-fade <?php echo !$disponibile ? '' : 'accent-ocean'; ?>" style="<?php echo !$disponibile ? 'opacity: 0.5;' : ''; ?>">
                    <h3 class="mezzo-tipo"><?php echo htmlspecialchars($mezzo['tipo']); ?></h3>
                    
                    <div style="margin-bottom: 20px; font-size:14px; line-height:1.8; color:#cbd5e1;">
                        <p>🕒 Orario Partenza: <strong><?php echo substr($mezzo['orario'], 0, 5); ?></strong></p>
                        <p>💰 Tariffa Passeggero: <strong style="color:#34d399; font-size:16px;">€<?php echo number_format($mezzo['prezzo'], 2); ?></strong></p>
                        <p>💺 Disponibilità: <strong><?php echo $mezzo['posti_disponibili']; ?> su <?php echo $mezzo['posti_totali']; ?> posti</strong></p>
                        <?php
                        $pct = ($mezzo['posti_totali'] > 0) ? round(($mezzo['posti_disponibili']/$mezzo['posti_totali'])*100) : 0;
                        $barColor = $pct > 50 ? '#34D399' : ($pct > 20 ? 'var(--gold)' : 'var(--coral)');
                        ?>
                        <div class="posti-bar"><div class="posti-fill" style="width:<?php echo $pct; ?>%; background:<?php echo $barColor; ?>;"></div></div>
                    </div>

                    <?php if($disponibile): ?>
                        <form action="checkout.php" method="POST">
                            <input type="hidden" name="mezzo_id" value="<?php echo $mezzo['id']; ?>">
                            <button type="submit" class="btn-submit">Seleziona e Continua</button>
                        </form>
                    <?php else: ?>
                        <button class="btn-submit btn-disabled" disabled>Posti Esauriti</button>
                    <?php endif; ?>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <?php include_once('footer.php'); ?>
</body>
</html>