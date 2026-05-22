/**
 * TrapaniHub – Logica Front-End v2.0
 */

document.addEventListener("DOMContentLoaded", function () {

    /* ─── 1. Rilevamento circuito carta di credito ─── */
    const numCartaInput = document.getElementById('num_carta');
    if (numCartaInput) {
        numCartaInput.addEventListener('input', function (e) {
            // Rimuove spazi e formatta ogni 4 cifre
            let raw = e.target.value.replace(/\D/g, '').slice(0, 16);
            let formatted = raw.match(/.{1,4}/g);
            e.target.value = formatted ? formatted.join(' ') : raw;

            const badge = document.getElementById('circuito-badge');
            if (!badge) return;

            badge.className = 'badge-circuito';
            badge.innerHTML = '';

            if (raw.length === 0) {
                badge.classList.remove('visible');
                return;
            }

            badge.classList.add('visible');

            if (raw.startsWith('4')) {
                badge.classList.add('badge-visa');
                badge.innerHTML = `
                    <svg class="badge-logo" viewBox="0 0 780 500" xmlns="http://www.w3.org/2000/svg">
                      <path d="M293 348.73l33.36-195.76h53.36L346.3 348.73z" fill="#3C58BF"/>
                      <path d="M293 348.73l41.72-195.76h44.99L346.3 348.73z" fill="#293688"/>
                      <path d="M555.3 156.18c-10.56-3.96-27.12-8.28-47.76-8.28-52.68 0-89.76 26.52-90.12 64.44-.36 28.08 26.4 43.68 46.56 53.04 20.7 9.6 27.72 15.72 27.6 24.24-.12 13.08-16.56 19.08-31.92 19.08-21.36 0-32.76-2.97-50.4-10.32l-6.9-3.12-7.5 43.92c12.48 5.4 35.52 10.14 59.52 10.38 56.16 0 92.64-26.28 93.06-66.96.2-22.32-14.04-39.3-44.88-53.28-18.72-9.06-30.12-15.12-30-24.36.12-8.16 9.72-16.8 30.48-16.8 17.52-.24 30.12 3.54 40.08 7.5l4.8 2.28 7.38-43.8z" fill="#3C58BF"/>
                      <path d="M555.3 156.18c-10.56-3.96-27.12-8.28-47.76-8.28-52.68 0-82.44 26.52-82.8 64.44-.36 28.08 19.08 43.68 39.24 53.04 20.7 9.6 27.72 15.72 27.6 24.24-.12 13.08-16.56 19.08-31.92 19.08-21.36 0-32.76-2.97-50.4-10.32l-6.9-3.12-7.5 43.92c12.48 5.4 35.52 10.14 59.52 10.38 56.16 0 92.64-26.28 93.06-66.96.2-22.32-14.04-39.3-44.88-53.28-18.72-9.06-30.12-15.12-30-24.36.12-8.16 9.72-16.8 30.48-16.8 17.52-.24 30.12 3.54 40.08 7.5l4.8 2.28 7.38-43.8z" fill="#293688"/>
                      <path d="M661.38 152.97h-41.16c-12.72 0-22.32 3.48-27.96 16.2L516.78 348.7h56.16s9.18-24.24 11.28-29.52h68.64c1.56 6.9 6.48 29.52 6.48 29.52H710l-48.62-195.73zm-65.82 124.44c4.44-11.28 21.24-54.6 21.24-54.6-.36.48 4.44-11.4 7.08-18.84l3.6 17.04s10.2 46.8 12.36 56.4h-44.28z" fill="#3C58BF"/>
                      <path d="M672.66 152.97h-52.44c-12.72 0-22.32 3.48-27.96 16.2L516.78 348.7h56.16s9.18-24.24 11.28-29.52h68.64c1.56 6.9 6.48 29.52 6.48 29.52H710l-37.34-195.73zm-77.1 124.44c5.76-14.76 21.24-54.6 21.24-54.6-.36.48 4.44-11.4 7.08-18.84l3.6 17.04s10.2 46.8 12.36 56.4h-44.28z" fill="#293688"/>
                      <path d="M168.72 152.97l-52.2 130.08-5.64-27.24c-9.72-31.44-40.2-65.52-74.28-82.56l47.64 175.44h56.52l84-195.72h-56.04z" fill="#3C58BF"/>
                      <path d="M168.72 152.97l-52.2 130.08-5.64-27.24c-9.72-31.44-40.2-65.52-74.28-82.56l47.64 175.44h56.52l84-195.72h-56.04z" fill="#293688"/>
                      <path d="M82.8 152.97H.84L0 156.81c63.72 15.48 105.84 52.92 123.36 97.92l-17.76-85.08c-3.12-12.6-12.48-16.32-22.8-16.68z" fill="#FFBC00"/>
                    </svg>
                    <span>Rilevato: <strong>VISA</strong> — Connessione sicura</span>`;
            } else if (/^5[1-5]/.test(raw) || /^2[2-7]/.test(raw)) {
                badge.classList.add('badge-mastercard');
                badge.innerHTML = `
                    <svg class="badge-logo" viewBox="0 0 131.39 86.9" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="43.45" cy="43.45" r="43.45" fill="#EB001B"/>
                      <circle cx="87.94" cy="43.45" r="43.45" fill="#F79E1B"/>
                      <path d="M65.7 15.3a43.43 43.43 0 0 1 0 56.3 43.43 43.43 0 0 1 0-56.3z" fill="#FF5F00"/>
                    </svg>
                    <span>Rilevato: <strong>MASTERCARD</strong> — Circuito Sicuro</span>`;
            } else {
                badge.classList.add('badge-other');
                badge.innerHTML = `<span>🔒 Circuito in elaborazione...</span>`;
            }
        });
    }

    /* ─── 2. Formattazione scadenza MM/AA ─── */
    const expInput = document.getElementById('exp_carta');
    if (expInput) {
        expInput.addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, '');
            if (v.length >= 3) v = v.slice(0, 2) + '/' + v.slice(2, 4);
            e.target.value = v;
        });
    }

    /* ─── 3. Validazione form pagamento ─── */
    const formPagamento = document.getElementById('form-pagamento');
    if (formPagamento) {
        formPagamento.addEventListener('submit', function (e) {
            const metodo = document.getElementById('metodo').value;
            if (metodo === 'Carta di Credito') {
                const num = document.getElementById('num_carta').value.replace(/\s/g, '');
                if (num.length < 13) {
                    e.preventDefault();
                    mostraErrorePagamento('Inserisci un numero di carta valido (min. 13 cifre).');
                    return;
                }
                const cvv = document.getElementById('cvv_carta').value;
                if (!/^\d{3,4}$/.test(cvv)) {
                    e.preventDefault();
                    mostraErrorePagamento('Il CVV deve essere di 3 o 4 cifre.');
                    return;
                }
                const exp = document.getElementById('exp_carta').value;
                if (!/^\d{2}\/\d{2}$/.test(exp)) {
                    e.preventDefault();
                    mostraErrorePagamento('Data di scadenza non valida. Usa il formato MM/AA.');
                    return;
                }
            }
        });
    }

    /* ─── 4. Login/Registrazione toggle ─── */
    // (le funzioni mostraRegistrati/mostraLogin sono globali sotto)

    /* ─── 5. Stagger animation sulle card ─── */
    document.querySelectorAll('.glass-card').forEach((card, i) => {
        card.style.animationDelay = (i * 0.07) + 's';
    });
});

/* ─── Switch metodi pagamento ─── */
function gestisciMetodo() {
    const m = document.getElementById('metodo').value;
    document.getElementById('campi-carta').style.display    = (m === 'Carta di Credito') ? 'block' : 'none';
    document.getElementById('campi-paypal').style.display   = (m === 'PayPal')           ? 'block' : 'none';
    document.getElementById('campi-gift').style.display     = (m === 'Carta Regalo')      ? 'block' : 'none';
    document.getElementById('campi-contanti').style.display = (m === 'Contanti')          ? 'block' : 'none';
}

function mostraErrorePagamento(msg) {
    let box = document.getElementById('pay-error');
    if (!box) {
        box = document.createElement('div');
        box.id = 'pay-error';
        box.className = 'alert alert-danger';
        document.getElementById('form-pagamento').prepend(box);
    }
    box.textContent = '⚠️ ' + msg;
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

/* ─── Simulazione PayPal SDK ─── */
async function avviaPayPal(importo) {
    const btn = document.getElementById('btn-paypal');
    const statusBox = document.getElementById('paypal-status');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Connessione a PayPal...';
    statusBox.className = 'alert alert-info'; statusBox.style.display = 'block';
    statusBox.textContent = '🔐 Apertura sessione sicura PayPal...';

    await delay(1200);
    statusBox.textContent = '📡 Autenticazione OAuth 2.0 in corso...';
    await delay(900);
    statusBox.textContent = '💳 Creazione ordine PayPal (€' + importo + ')...';
    await delay(800);
    statusBox.textContent = '✅ Ordine PayPal confermato! Reindirizzamento...';
    statusBox.className = 'alert alert-success';
    await delay(700);

    // Invia il form
    document.getElementById('form-pagamento').submit();
}

function delay(ms) { return new Promise(r => setTimeout(r, ms)); }

/* ─── OTP recupero password ─── */
let codiceGenerato = null;

function inviaOTP() {
    const tel = document.getElementById('telefono').value;
    if (!tel || tel.length < 7) {
        alert('⚠️ Inserisci un numero di cellulare valido per ricevere l\'SMS!');
        return;
    }
    codiceGenerato = Math.floor(1000 + Math.random() * 9000);
    alert(`📱 [SMS TRAPANIHUB SIMULATO]\n──────────────────────\nCodice OTP: ${codiceGenerato}\nValido per 2 minuti.`);
    document.getElementById('step-cellulare').style.display = 'none';
    document.getElementById('step-otp').style.display = 'block';
}

function verificaOTP() {
    const inserito = document.getElementById('codice_inserito').value;
    if (inserito == codiceGenerato) {
        alert('✅ Identità verificata con successo!');
        document.getElementById('step-otp').style.display = 'none';
        document.getElementById('step-nuova-pass').style.display = 'block';
    } else {
        alert('❌ Codice errato. Controlla l\'SMS e riprova.');
    }
}

function salvaNuovaPassword() {
    const pass = document.getElementById('nuova_pass').value;
    if (pass.length < 6) {
        alert('⚠️ La password deve avere almeno 6 caratteri!');
        return;
    }
    alert('🎉 Password aggiornata con successo!');
    window.location.href = 'index.php';
}

/* ─── Toggle auth ─── */
function mostraRegistrati() {
    document.getElementById('box-login').style.display = 'none';
    document.getElementById('box-register').style.display = 'block';
}
function mostraLogin() {
    document.getElementById('box-register').style.display = 'none';
    document.getElementById('box-login').style.display = 'block';
}
