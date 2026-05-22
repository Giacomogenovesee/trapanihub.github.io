<?php
include_once('db.php');

$errore = "";
$messaggio = "";

if (isset($_POST['azione'])) {
    if ($_POST['azione'] == 'registrati') {
        $nome = $conn->real_escape_string($_POST['nome']);
        $cognome = $conn->real_escape_string($_POST['cognome']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        
        $check = $conn->query("SELECT id FROM utenti WHERE email='$email'");
        if ($check->num_rows > 0) {
            $errore = "Questa email è già registrata!";
        } else {
            $sql = "INSERT INTO utenti (nome, cognome, email, password) VALUES ('$nome', '$cognome', '$email', '$password')";
            if ($conn->query($sql)) {
                $messaggio = "Registrazione completata! Effettua il Login.";
            } else {
                $errore = "Errore durante la registrazione.";
            }
        }
    } elseif ($_POST['azione'] == 'accedi') {
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];
        
        $res = $conn->query("SELECT * FROM utenti WHERE email='$email'");
        if ($res->num_rows == 1) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['utente_id'] = $user['id'];
                $_SESSION['utente_nome'] = $user['nome'];
                $_SESSION['utente_cognome'] = $user['cognome'];
                header("Location: home.php");
                exit();
            } else {
                $errore = "Password errata!";
            }
        } else {
            $errore = "Nessun utente trovato con questa email!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Accedi / Registrati - TrapaniHub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-container { max-width: 420px; margin: 80px auto; text-align: center; }
        .toggle-link { color: #00f2fe; cursor: pointer; font-weight: 600; text-decoration: underline; }
        .alert { padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; text-align: left; }
        .alert-danger { background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5; }
        .alert-success { background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e; color: #bbf7d0; }
    </style>
</head>
<body>
    <div class="overlay-tint"></div>

    <div class="auth-container animated-fade" style="padding-bottom:40px;">
        <h1 style="margin-bottom: 25px; font-weight:800; font-size:38px; background: var(--grad-hero); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">TrapaniHub</h1>
        
        <?php if($errore): ?> <div class="alert alert-danger">⚠️ <?php echo $errore; ?></div> <?php endif; ?>
        <?php if($messaggio): ?> <div class="alert alert-success">✅ <?php echo $messaggio; ?></div> <?php endif; ?>

        <div class="glass-card" id="box-login">
            <h2 style="margin-bottom: 20px; font-weight:800;">Accedi</h2>
            <form action="index.php" method="POST">
                <input type="hidden" name="azione" value="accedi">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="esempio@email.it">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-submit">Entra</button>
            </form>
            <p style="margin-top: 20px; font-size: 14px; color:#94a3b8;">
                Nuovo utente? <span class="toggle-link" onclick="mostraRegistrati()">Registrati</span>
            </p>
            <p style="margin-top: 10px; font-size: 13px;">
                <a href="recupero.php" style="color: #64748b; text-decoration:none;">Password dimenticata?</a>
            </p>
        </div>

        <div class="glass-card" id="box-register" style="display: none;">
            <h2 style="margin-bottom: 20px; font-weight:800;">Registrati</h2>
            <form action="index.php" method="POST">
                <input type="hidden" name="azione" value="registrati">
                <div class="input-group">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control" required placeholder="Mario">
                </div>
                <div class="input-group">
                    <label>Cognome</label>
                    <input type="text" name="cognome" class="form-control" required placeholder="Rossi">
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="mario@email.it">
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Minimo 6 caratteri">
                </div>
                <button type="submit" class="btn-submit">Crea Account</button>
            </form>
            <p style="margin-top: 20px; font-size: 14px; color:#94a3b8;">
                Hai un account? <span class="toggle-link" onclick="mostraLogin()">Accedi</span>
            </p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>