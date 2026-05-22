<?php
include_once('db.php');
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&display=swap" rel="stylesheet">

<nav class="navbar">
    <div class="logo">
        <a href="home.php">TrapaniHub</a>
    </div>
    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li class="dropdown">
            <button class="dropbtn">Esplora ▾</button>
            <div class="dropdown-content">
                <a href="home.php#storia">Storia</a>
                <a href="home.php#blog">Blog & News</a>
                <a href="home.php#info">Informazioni Utili</a>
                <a href="blog_couscous.php">🍽️ Couscous Fest</a>
                <a href="blog_saline.php">🌿 Vie del Sale</a>
                <a href="blog_misteri.php">✝️ Misteri di Trapani</a>
            </div>
        </li>
        <li><a href="prenota.php">Viaggi & Prenotazioni</a></li>
        
        <?php if(isset($_SESSION['utente_id'])): ?>
            <li>
                <div class="user-badge">
                    <div class="user-icon">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                    <span>Ciao, <strong style="color:#00f2fe;"><?php echo htmlspecialchars($_SESSION['utente_nome']); ?></strong></span>
                </div>
            </li>
            <li><a href="logout.php" style="color:#ff5e62;">Esci</a></li>
        <?php else: ?>
            <li><a href="index.php" style="background:var(--grad-primary); padding: 9px 18px; border-radius:8px; color:white;">Accedi</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- Back to Top Button -->
<button id="back-to-top" title="Torna in cima" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>
<script>
window.addEventListener('scroll', function() {
    const btn = document.getElementById('back-to-top');
    if(btn) {
        if(window.scrollY > 300) btn.classList.add('visible');
        else btn.classList.remove('visible');
    }
});
</script>
