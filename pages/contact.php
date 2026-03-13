<?php include '../includes/header.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'DM Sans',sans-serif;color:#1a2e3b;background:#fff;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}
:root{
  --teal:#00607A;
  --teal2:#0aa6b4;
  --mint:#d6eeea;
  --text:#2c3e50;
  --muted:#6b8a92;
}

.rv{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv.in{opacity:1;transform:translateY(0);}
.rv-l{opacity:0;transform:translateX(-30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-l.in{opacity:1;transform:translateX(0);}
.rv-r{opacity:0;transform:translateX(30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-r.in{opacity:1;transform:translateX(0);}

/* ====================================================
   SECTION 1 — HERO CONTACT
==================================================== */
.s-hero-contact {
  position: relative;
  width: 100%;
  height: 380px;
  overflow: hidden;
  display: flex;
  align-items: center;
}

.hero-contact-img {
  position: absolute;
  inset: 0;
  z-index: 0;
}

.hero-contact-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
}

.hero-contact-blob {
  position: absolute;
  left: 0;
  top: 0;
  width: 44%;
  height: 100%;
  z-index: 2;
  display: flex;
  align-items: center;
}

.hero-contact-blob::before {
  content: '';
  position: absolute;
  left: -60px;
  top: -40px;
  width: 110%;
  height: 130%;
  background: var(--teal);
  border-radius: 0 60% 60% 0 / 0 50% 50% 0;
  z-index: -1;
}

.hero-contact-text {
  position: relative;
  z-index: 3;
  padding: 0 40px 0 8%;
  color: #fff;
}

.hero-contact-text h1 {
  font-size: clamp(16px, 2vw, 21px);
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .05em;
  line-height: 1.3;
  margin-bottom: 16px;
}

.hero-contact-text p {
  font-size: .85rem;
  line-height: 1.75;
  color: rgba(255,255,255,.92);
  max-width: 340px;
}

/* ====================================================
   SECTION 2 — FORMULAIRE — contenu centré
==================================================== */
.s-form {
  padding: 70px 8% 50px;
  background: #fff;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.s-form h2 {
  font-size: clamp(18px, 2.5vw, 28px);
  font-weight: 700;
  color: var(--teal);
  margin-bottom: 36px;
  font-style: italic;
  width: 100%;
  max-width: 820px;
  text-align: center;
}

.contact-form {
  width: 100%;
  max-width: 820px;
}

/* Tableau-like avec inputs */
.form-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  border: 1.5px solid rgba(10,166,180,.35);
  border-radius: 14px;
  overflow: hidden;
  margin-bottom: 50px;
}

.form-row {
  display: flex;
  border-bottom: 1.5px solid rgba(10,166,180,.2);
}

.form-row:last-child {
  border-bottom: none;
}

.form-label {
  width: 200px;
  min-width: 200px;
  padding: 16px 20px;
  background: var(--mint);
  font-size: .78rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .08em;
  color: var(--teal);
  display: flex;
  align-items: center;
  border-right: 1.5px solid rgba(10,166,180,.2);
}

.form-row.header .form-label,
.form-row.header .form-field {
  background: var(--mint);
  font-weight: 700;
  font-size: .82rem;
  color: var(--teal);
  padding: 14px 20px;
}

.form-row.header .form-label {
  border-right: 1.5px solid rgba(10,166,180,.2);
}

.form-field {
  flex: 1;
  padding: 6px 16px;
  display: flex;
  align-items: center;
}

.form-field input,
.form-field select,
.form-field textarea {
  width: 100%;
  border: none;
  outline: none;
  font-family: 'DM Sans', sans-serif;
  font-size: .87rem;
  color: var(--text);
  background: transparent;
  padding: 10px 4px;
  transition: background .2s;
}

.form-field input::placeholder,
.form-field textarea::placeholder {
  color: rgba(10,166,180,.5);
  font-style: italic;
}

.form-field select {
  cursor: pointer;
  color: var(--text);
  appearance: none;
  background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%230aa6b4' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 12px center;
  padding-right: 30px;
}

.form-field textarea {
  resize: vertical;
  min-height: 80px;
  padding-top: 12px;
}

.form-row:hover .form-field {
  background: rgba(214,238,234,.15);
}

/* ====================================================
   RAPPEL TÉLÉPHONIQUE — centré
==================================================== */
.s-rappel {
  width: 100%;
  max-width: 820px;
  display: flex;
  align-items: flex-start;
  gap: 30px;
  margin-bottom: 40px;
}

.rappel-ico {
  width: 90px;
  min-width: 90px;
  height: 90px;
  border-radius: 50%;
  background: rgba(10,166,180,.08);
  border: 2px solid var(--teal2);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all .3s ease;
}

.rappel-ico:hover { background: var(--teal2); }
.rappel-ico:hover svg { fill: #fff; }

.rappel-ico svg {
  width: 42px;
  height: 42px;
  fill: var(--teal2);
  transition: fill .3s;
}

.rappel-content h3 {
  font-size: clamp(16px, 1.8vw, 20px);
  font-weight: 700;
  color: var(--teal);
  font-style: italic;
  margin-bottom: 10px;
}

.rappel-content p {
  font-size: .85rem;
  color: var(--text);
  line-height: 1.7;
  margin-bottom: 20px;
  text-align: justify;
}

.btn-oval-filled {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 36px;
  font-family: 'DM Sans', sans-serif;
  font-size: .85rem;
  font-weight: 700;
  letter-spacing: .08em;
  color: #fff;
  background: var(--teal);
  border: 2px solid var(--teal);
  border-radius: 50px;
  cursor: pointer;
  overflow: hidden;
  transition: all .4s cubic-bezier(.23,1,.32,1);
}

.btn-oval-filled::before {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--teal2);
  border-radius: 50px;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .4s cubic-bezier(.23,1,.32,1);
  z-index: 0;
}

.btn-oval-filled span { position: relative; z-index: 1; }
.btn-oval-filled:hover::before { transform: scaleX(1); }
.btn-oval-filled:hover {
  border-color: var(--teal2);
  box-shadow: 0 8px 28px rgba(10,166,180,.35);
  transform: translateY(-2px);
}

/* ====================================================
   SECTION 3 — CARTE GOOGLE MAPS — centrée
==================================================== */
.s-map {
  padding: 0 8% 60px;
  background: #fff;
  display: flex;
  justify-content: center;
}

.map-container {
  width: 100%;
  max-width: 820px;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 8px 30px rgba(0,96,122,.12);
  border: 1.5px solid rgba(10,166,180,.2);
}

.map-container iframe {
  width: 100%;
  height: 340px;
  border: none;
  display: block;
}

/* ====================================================
   BOUTON SUBMIT
==================================================== */
.form-submit-wrap {
  display: flex;
  justify-content: center;
  padding: 10px 0 30px;
}

.btn-oval {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 44px;
  font-family: 'DM Sans', sans-serif;
  font-size: .88rem;
  font-weight: 700;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--teal);
  background: transparent;
  border: 2px solid var(--teal);
  border-radius: 50px;
  cursor: pointer;
  overflow: hidden;
  transition: all .4s cubic-bezier(.23,1,.32,1);
  z-index: 0;
}

.btn-oval::before {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--teal);
  border-radius: 50px;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .4s cubic-bezier(.23,1,.32,1);
  z-index: -1;
}

.btn-oval:hover::before { transform: scaleX(1); }
.btn-oval:hover {
  color: #fff;
  box-shadow: 0 8px 28px rgba(0,96,122,.35);
  transform: translateY(-2px);
}

/* ====================================================
   RESPONSIVE
==================================================== */
@media(max-width:960px){
  .s-hero-contact { height: 300px; }
  .hero-contact-blob { width: 60%; }
  .form-label { width: 130px; min-width: 130px; font-size: .72rem; }
  .s-rappel { flex-direction: column; align-items: flex-start; }
}
@media(max-width:620px){
  .s-hero-contact { height: 260px; }
  .hero-contact-blob { width: 80%; }
  .form-label { width: 100px; min-width: 100px; }
}
</style>


<!-- SECTION 1 — HERO -->
<section class="s-hero-contact">

  <div class="hero-contact-img">
    <img src="../assets/images/contact-phone.jpg" alt="Contactez HECHAM CONSULTING">
  </div>

  <div class="hero-contact-blob">
    <div class="hero-contact-text rv-l">
      <h1>Contactez notre Équipe Talent :<br>Votre Partenariat<br>Commence Ici.</h1>
      <p>Chez HECHAM CONSULTING, nous privilégions le premier échange humain. Que votre projet soit un besoin en ressource ou une ambition de carrière, nous vous répondons avec rapidité et écoute depuis Bruxelles.</p>
    </div>
  </div>

</section>


<!-- SECTION 2 — FORMULAIRE -->
<section class="s-form">

  <h2 class="rv">Décrivez-nous votre besoin pour un contact ciblé.</h2>

  <form class="contact-form rv" action="send-contact.php" method="POST">

    <div class="form-table">

      <!-- En-tête -->
      <div class="form-row header">
        <div class="form-label">Champ</div>
        <div class="form-field" style="background:var(--mint);font-weight:700;font-size:.82rem;color:var(--teal);padding:14px 20px;">Description</div>
      </div>

      <!-- Vous êtes -->
      <div class="form-row">
        <div class="form-label">Vous êtes</div>
        <div class="form-field">
          <select name="profil" required>
            <option value="" disabled selected>Sélectionnez votre profil…</option>
            <option value="consultant-portage">1. Consultant (Intéressé par le Portage Salarial)</option>
            <option value="consultant-esn">2. Consultant (Intéressé par Carrières ESN)</option>
            <option value="entreprise">3. Entreprise / ESN (Recherche de Profil)</option>
            <option value="autre">4. Autre / Partenariat</option>
          </select>
        </div>
      </div>

      <!-- Nom & Prénom -->
      <div class="form-row">
        <div class="form-label">Nom &amp; Prénom</div>
        <div class="form-field">
          <input type="text" name="nom" placeholder="Votre nom complet" required>
        </div>
      </div>

      <!-- Email -->
      <div class="form-row">
        <div class="form-label">Email</div>
        <div class="form-field">
          <input type="email" name="email" placeholder="votre@email.com" required>
        </div>
      </div>

      <!-- Téléphone -->
      <div class="form-row">
        <div class="form-label">Téléphone</div>
        <div class="form-field">
          <input type="tel" name="telephone" placeholder="+32 …">
        </div>
      </div>

      <!-- Message -->
      <div class="form-row">
        <div class="form-label">Votre Message</div>
        <div class="form-field">
          <textarea name="message" placeholder="Décrivez votre besoin ou votre projet…"></textarea>
        </div>
      </div>

    </div>

    <!-- Submit -->
    <div class="form-submit-wrap">
      <button type="submit" class="btn-oval">Envoyer ma demande</button>
    </div>

  </form>

  <!-- RAPPEL TÉLÉPHONIQUE -->
  <div class="s-rappel rv">
    <div class="rappel-ico">
      <svg viewBox="0 0 24 24">
        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
      </svg>
    </div>
    <div class="rappel-content">
      <h3>Un besoin immédiat ? Faisons le point par téléphone.</h3>
      <p>Pour toute question urgente sur le portage salarial, un rôle en particulier ou une mission critique, laissez-nous vos coordonnées. Notre Équipe Talent vous rappelle dans les plus brefs délais.<br>Bloc à remplir : Nom, Téléphone, Créneau préféré.</p>
      <button class="btn-oval-filled" type="button" onclick="document.querySelector('[name=message]').focus(); document.querySelector('[name=message]').placeholder='Rappel souhaité — Mon nom : … | Mon téléphone : … | Créneau préféré : …';">
        <span>Être rappelé par un conseiller HECHAM</span>
      </button>
    </div>
  </div>

</section>


<!-- SECTION 3 — CARTE GOOGLE MAPS -->
<section class="s-map rv">
  <div class="map-container">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d40183.07538428539!2d4.267399!3d50.836033!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c3c4dcf7a1b455%3A0xb4b6ebc14d3e9091!2sAnderlecht%2C%20Bruxelles!5e0!3m2!1sfr!2sbe!4v1700000000000"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      title="HECHAM CONSULTING — Anderlecht, Bruxelles">
    </iframe>
  </div>
</section>


<script>
(function(){
  const all = document.querySelectorAll('.rv,.rv-l,.rv-r');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(!e.isIntersecting) return;
      const sibs=[...e.target.parentElement.querySelectorAll('.rv,.rv-l,.rv-r')];
      const idx=sibs.indexOf(e.target);
      setTimeout(()=>e.target.classList.add('in'),idx*90);
      io.unobserve(e.target);
    });
  },{threshold:.1});
  all.forEach(el=>io.observe(el));
})();
</script>

<?php include '../includes/footer.php'; ?>