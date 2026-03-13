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

@keyframes floatY{0%,100%{transform:translateY(0);}50%{transform:translateY(-7px);}}
@keyframes shimmer{0%{transform:translateX(-100%);}100%{transform:translateX(200%);}}

.rv{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv.in{opacity:1;transform:translateY(0);}
.rv-l{opacity:0;transform:translateX(-30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-l.in{opacity:1;transform:translateX(0);}
.rv-r{opacity:0;transform:translateX(30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-r.in{opacity:1;transform:translateX(0);}

/* ====================================================
   SECTION 1 — HERO
==================================================== */
.s-hero {
  position: relative;
  min-height: 520px;
  background: #fff;
  display: flex;
  justify-content: flex-end;
  overflow: visible;
}

.hero-bg {
  position: relative;
  width: 80%;
  height: 460px;
  z-index: 1;
}

.hero-bg img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-bottom-left-radius: 80px;
}

.hero-content-wrapper {
  position: absolute;
  top: 40px;
  left: 0;
  z-index: 10;
  width: 42%;
}

.hero-textblock {
  background: var(--teal);
  padding: 50px 40px 60px 40px;
  color: #fff;
  border-radius: 0 0 180px 0;
  position: relative;
  z-index: 5;
}

.hero-textblock h1 {
  font-size: clamp(16px, 2vw, 21px);
  font-weight: 800;
  line-height: 1.3;
  margin-bottom: 20px;
  text-transform: uppercase;
  letter-spacing: .04em;
}

.hero-textblock p {
  font-size: .86rem;
  line-height: 1.75;
  color: rgba(255,255,255,.92);
}

.hero-circle {
  position: absolute;
  right: -7px;
  bottom: -80px;
  width: 220px;
  height: 230px;
  background: var(--teal2);
  border-radius: 150%;
  z-index: 2;
}

/* ====================================================
   SECTION 2 — CONVICTION
==================================================== */
.s-conviction {
  padding: 80px 8% 60px;
  background: #fff;
}

.conviction-text {
  max-width: 820px;
  margin: 0 auto;
  text-align: left;
}

.conviction-text h2 {
  font-size: clamp(20px, 2.8vw, 34px);
  font-weight: 800;
  color: var(--teal);
  line-height: 1.25;
  margin-bottom: 20px;
}

.conviction-text h2 span {
  color: var(--text);
  font-weight: 400;
}

.conviction-text p {
  font-size: .9rem;
  color: var(--text);
  line-height: 1.75;
  text-align: justify;
}

/* ====================================================
   SECTION 3 — DOUBLE MISSION (2 cards)
==================================================== */
.s-mission {
  padding: 20px 8% 60px;
  background: #fff;
}

.mission-title {
  font-size: clamp(15px, 1.8vw, 20px);
  font-weight: 700;
  color: var(--text);
  margin-bottom: 40px;
  text-align: center;
  max-width: 720px;
  margin-left: auto;
  margin-right: auto;
}

.mission-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  max-width: 760px;
  margin: 0 auto 60px;
}

.mission-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  transition: transform .4s cubic-bezier(.34,1.56,.64,1);
}

.mission-card:hover {
  transform: translateY(-6px);
}

.mission-ico {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: var(--teal2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 14px;
  animation: floatY 4s ease-in-out infinite;
  box-shadow: 0 6px 20px rgba(10,166,180,.3);
  transition: transform .4s cubic-bezier(.34,1.56,.64,1);
}

.mission-card:nth-child(2) .mission-ico { animation-delay: .6s; }

.mission-ico svg {
  width: 34px;
  height: 34px;
  fill: #fff;
  flex-shrink: 0;
}

.mission-box {
  background: var(--mint);
  border: 1.5px solid rgba(10,166,180,.25);
  border-radius: 14px;
  padding: 20px 18px;
  width: 100%;
  transition: background .3s, box-shadow .3s;
}

.mission-card:hover .mission-box {
  background: #c4e4df;
  box-shadow: 0 6px 20px rgba(0,96,122,.1);
}

.mission-box h4 {
  font-size: .92rem;
  font-weight: 700;
  color: var(--teal2);
  margin-bottom: 10px;
}

.mission-box p {
  font-size: .82rem;
  color: var(--text);
  line-height: 1.7;
  text-align: justify;
}

/* ====================================================
   ESPRIT HECHAM — image + liste
==================================================== */
.s-esprit {
  padding: 0 8% 70px;
  background: #fff;
}

.esprit-inner {
  display: flex;
  align-items: center;
  gap: 40px;
  max-width: 820px;
  margin: 0 auto;
}

.esprit-img {
  width: 160px;
  min-width: 160px;
  height: 160px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid var(--mint);
  box-shadow: 0 6px 20px rgba(0,96,122,.12);
  flex-shrink: 0;
}

.esprit-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.esprit-content h3 {
  font-size: clamp(15px, 1.8vw, 19px);
  font-weight: 800;
  color: var(--teal);
  margin-bottom: 16px;
}

.esprit-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.esprit-list li {
  font-size: .87rem;
  color: var(--text);
  line-height: 1.6;
  padding-left: 18px;
  position: relative;
}

.esprit-list li::before {
  content: '–';
  position: absolute;
  left: 0;
  color: var(--teal2);
  font-weight: 700;
}

.esprit-list li strong {
  color: var(--teal);
  font-weight: 700;
}

/* ====================================================
   SECTION 4 — FONDATIONS (3 cards)
==================================================== */
.s-fondations {
  padding: 60px 8%;
  background: #fff;
  border-top: 2px solid var(--mint);
}

.fondations-header {
  text-align: center;
  margin-bottom: 12px;
}

.fondations-header h2 {
  font-size: clamp(18px, 2.2vw, 26px);
  font-weight: 700;
  color: var(--teal);
  font-style: italic;
  margin-bottom: 14px;
}

.fondations-header p {
  font-size: .87rem;
  color: var(--text);
  line-height: 1.7;
  max-width: 720px;
  margin: 0 auto 40px;
}

.fondations-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  max-width: 900px;
  margin: 0 auto;
}

.fond-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  transition: transform .4s cubic-bezier(.34,1.56,.64,1);
}

.fond-card:hover { transform: translateY(-6px); }

.fond-ico {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: var(--teal2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 14px;
  animation: floatY 4s ease-in-out infinite;
  box-shadow: 0 6px 20px rgba(10,166,180,.3);
  transition: transform .4s cubic-bezier(.34,1.56,.64,1);
}

.fond-card:nth-child(2) .fond-ico { animation-delay: .5s; }
.fond-card:nth-child(3) .fond-ico { animation-delay: 1s; }

.fond-card:hover .fond-ico { transform: scale(1.08); }

.fond-ico svg {
  width: 34px;
  height: 34px;
  fill: #fff;
  flex-shrink: 0;
}

.fond-box {
  background: var(--mint);
  border: 1.5px solid rgba(10,166,180,.25);
  border-radius: 14px;
  padding: 20px 16px;
  width: 100%;
  transition: background .3s, box-shadow .3s;
}

.fond-card:hover .fond-box {
  background: #c4e4df;
  box-shadow: 0 6px 20px rgba(0,96,122,.1);
}

.fond-box h4 {
  font-size: .9rem;
  font-weight: 700;
  color: var(--teal2);
  margin-bottom: 10px;
}

.fond-box p {
  font-size: .8rem;
  color: var(--text);
  line-height: 1.7;
  text-align: justify;
}

/* ====================================================
   SECTION 5 — AGILITE HECHAM + LOGOS GROUPE
==================================================== */
.s-groupe {
  padding: 60px 8%;
  background: #fff;
  border-top: 2px solid var(--mint);
}

.groupe-header {
  text-align: center;
  margin-bottom: 40px;
}

.groupe-header h2 {
  font-size: clamp(20px, 2.5vw, 30px);
  font-weight: 800;
  color: var(--teal);
  margin-bottom: 12px;
}

.groupe-header p {
  font-size: .88rem;
  color: var(--text);
  line-height: 1.7;
  max-width: 720px;
  margin: 0 auto;
  text-align: justify;
}

.groupe-inner {
  display: flex;
  align-items: flex-start;
  gap: 50px;
  max-width: 900px;
  margin: 0 auto;
}

/* Logos côté gauche */
.groupe-logos {
  display: flex;
  flex-direction: column;
  gap: 24px;
  min-width: 180px;
  align-items: center;
  padding-top: 8px;
}

.logo-badge {
  display: flex;
  align-items: center;
  gap: 12px;
  background: var(--mint);
  border: 1.5px solid rgba(10,166,180,.25);
  border-radius: 14px;
  padding: 14px 20px;
  width: 100%;
  transition: background .3s, box-shadow .3s;
}

.logo-badge:hover {
  background: #c4e4df;
  box-shadow: 0 4px 14px rgba(0,96,122,.1);
}

.logo-badge .logo-icon {
  width: 42px;
  height: 42px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.logo-badge .logo-icon.hecham { background: var(--teal); }
.logo-badge .logo-icon.itbelsys { background: #1a4fa0; }

.logo-badge .logo-icon svg {
  width: 26px;
  height: 26px;
  fill: #fff;
}

.logo-badge .logo-name {
  display: flex;
  flex-direction: column;
  line-height: 1.2;
}

.logo-badge .logo-name span:first-child {
  font-size: .82rem;
  font-weight: 800;
  color: var(--teal);
}

.logo-badge .logo-name span:last-child {
  font-size: .72rem;
  font-weight: 600;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .04em;
}

/* Liste avantages côté droit */
.groupe-avantages {
  flex: 1;
}

.avantage-item {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 1px solid rgba(10,166,180,.15);
  transition: transform .3s ease;
}

.avantage-item:last-child {
  border-bottom: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

.avantage-item:hover { transform: translateX(5px); }

.avantage-dot {
  width: 8px;
  min-width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--teal2);
  margin-top: 7px;
  flex-shrink: 0;
}

.avantage-item p {
  font-size: .86rem;
  color: var(--text);
  line-height: 1.7;
  text-align: justify;
}

.avantage-item p strong {
  color: var(--teal);
  font-weight: 700;
}

/* ====================================================
   SECTION 6 — CTA FINAL "Poursuivons l'échange"
==================================================== */
.s-cta {
  background: #fff;
  padding: 20px 0 40px;
}

.cta-top {
  display: flex;
  align-items: center;
  gap: 28px;
  padding: 30px 60px 30px 40px;
  width: 90%;
  margin: 0 0 0 auto;
  background: var(--teal2);
  border-radius: 500px 0 0 500px;
  position: relative;
}

.cta-circle {
  width: 130px;
  min-width: 130px;
  height: 130px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid #fff;
  flex-shrink: 0;
  background: #fff;
  box-shadow: 0 4px 20px rgba(0,0,0,.15);
}

.cta-circle img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.cta-txt { flex: 1; }

.cta-txt h3 {
  font-size: clamp(16px, 1.8vw, 20px);
  font-weight: 800;
  color: #fff;
  margin-bottom: 8px;
}

.cta-txt p {
  font-size: .84rem;
  color: rgba(255,255,255,.92);
  line-height: 1.7;
  margin: 0 0 10px;
}

.cta-link-r {
  display: block;
  font-size: .83rem;
  font-weight: 600;
  color: #fff;
  font-style: italic;
  cursor: pointer;
  text-align: right;
  transition: letter-spacing .3s;
}

.cta-link-r:hover { letter-spacing: .03em; }

/* Bouton oval */
.cta-bottom {
  padding: 30px 8%;
  display: flex;
  justify-content: center;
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
.btn-oval:active {
  transform: translateY(0);
  box-shadow: 0 3px 10px rgba(0,96,122,.2);
}

/* ====================================================
   RESPONSIVE
==================================================== */
@media(max-width:960px){
  .mission-grid { grid-template-columns: 1fr; max-width: 400px; }
  .fondations-grid { grid-template-columns: 1fr 1fr; }
  .groupe-inner { flex-direction: column; }
  .groupe-logos { flex-direction: row; flex-wrap: wrap; justify-content: center; }
  .esprit-inner { flex-direction: column; text-align: center; }
  .cta-top { flex-direction: column; text-align: center; }
  .cta-link-r { text-align: center; }
}
@media(max-width:620px){
  .fondations-grid { grid-template-columns: 1fr; }
  .hero-bg { height: 320px; }
  .hero-content-wrapper { width: 68%; }
}
</style>


<!-- SECTION 1 — HERO -->
<section class="s-hero">

  <div class="hero-content-wrapper">
    <div class="hero-circle"></div>
    <div class="hero-textblock">
      <h1>L'Esprit HECHAM :<br>L'Humain, l'Agilité<br>et la Proximité.</h1>
      <p>Nous sommes HECHAM CONSULTING, une entité à taille humaine à Bruxelles, dédiée à la réussite de vos projets IT et à l'épanouissement de nos Talents. Découvrez notre vision d'un partenariat basé sur la confiance et l'évolution constante.</p>
    </div>
  </div>

  <div class="hero-bg">
    <img src="../assets/images/consulty-team.jpg" alt="L'équipe HECHAM CONSULTING">
  </div>

</section>


<!-- SECTION 2 — CONVICTION -->
<section class="s-conviction">
  <div class="conviction-text rv">
    <h2>Notre Conviction :<br><span>La performance naît de la confiance.</span></h2>
    <p>Nous avons créé HECHAM CONSULTING avec une conviction simple : pour atteindre l'excellence technique, il faut d'abord privilégier l'humain. Notre rôle va au-delà du service ; nous sommes des facilitateurs d'opportunités et des partenaires de croissance.</p>
  </div>
</section>


<!-- SECTION 3 — DOUBLE MISSION -->
<section class="s-mission">

  <p class="mission-title rv">Notre mission est double et essentielle au marché du numérique actuel :</p>

  <div class="mission-grid">

    <div class="mission-card rv">
      <div class="mission-ico">
        <!-- Icône personne/talent -->
        <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
      </div>
      <div class="mission-box">
        <h4>Pour nos Talents</h4>
        <p>Offrir un cadre d'évolution bienveillant et sécurisé, où chaque mission est un pas en avant (Portage Salarial, Carrières ESN).</p>
      </div>
    </div>

    <div class="mission-card rv">
      <div class="mission-ico">
        <!-- Icône immeuble/client -->
        <svg viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>
      </div>
      <div class="mission-box">
        <h4>Pour nos Clients</h4>
        <p>Simplifier l'accès à l'expertise IT la plus pertinente, en assurant une adéquation parfaite entre le profil et la culture d'entreprise.</p>
      </div>
    </div>

  </div>

  <!-- Esprit HECHAM -->
  <div class="esprit-inner rv">
    <div class="esprit-img">
      <img src="../assets/images/consulty-portrait.jpg" alt="L'Esprit HECHAM">
    </div>
    <div class="esprit-content">
      <h3>L'Esprit HECHAM, c'est :</h3>
      <ul class="esprit-list">
        <li><strong>L'Échange :</strong> Toujours privilégier la conversation et le suivi régulier.</li>
        <li><strong>L'Adaptation :</strong> Être souple pour répondre aux besoins changeants du marché.</li>
        <li><strong>Le Développement :</strong> Investir dans la formation et la progression de chacun.</li>
      </ul>
    </div>
  </div>

</section>


<!-- SECTION 4 — FONDATIONS -->
<section class="s-fondations">

  <div class="fondations-header">
    <h2 class="rv">Les fondations de notre collaboration.</h2>
    <p class="rv">HECHAM CONSULTING bénéficie directement de la structure, de l'expérience et de l'éthique du groupe ITBELSYS CONSULTING. Ce partenariat est votre garantie de confiance :</p>
  </div>

  <div class="fondations-grid">

    <div class="fond-card rv">
      <div class="fond-ico">
        <!-- Proximité -->
        <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
      </div>
      <div class="fond-box">
        <h4>Proximité &amp; Échange</h4>
        <p>Un management accessible et basé localement à Bruxelles, garantissant une communication fluide et une compréhension immédiate de vos enjeux.</p>
      </div>
    </div>

    <div class="fond-card rv">
      <div class="fond-ico">
        <!-- Transparence -->
        <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm-1 7V3.5L18.5 9H13zm-2 9H7v-2h4v2zm4-4H7v-2h8v2zm0-4H7V8h4v2z"/></svg>
      </div>
      <div class="fond-box">
        <h4>Transparence &amp; Éthique</h4>
        <p>Des contrats clairs, une gestion administrative irréprochable et un modèle économique sans surprise (Portage Salarial ITBELSYS).</p>
      </div>
    </div>

    <div class="fond-card rv">
      <div class="fond-ico">
        <!-- Évolution -->
        <svg viewBox="0 0 24 24"><path d="M12 2.5l1.5 4.5H19l-4 3 1.5 4.5L12 12l-4.5 2.5L9 10 5 7h5.5z M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.93V17h2v-.07c2.76-.45 4-2.19 4-3.93 0-2-1.5-3-4-3.5-1.7-.34-2-.66-2-1 0-.55.45-1 1.5-1 .9 0 1.39.37 1.45 1h2.1c-.07-1.72-1.32-2.82-3.05-3V5h-2v.5C9.03 5.96 8 7.06 8 8.5c0 1.94 1.5 2.88 4 3.39 1.5.3 2 .71 2 1.11 0 .55-.45 1-1.5 1-1.05 0-1.68-.5-1.75-1.27H8.6c.1 1.81 1.38 2.84 3.4 3.2z"/></svg>
      </div>
      <div class="fond-box">
        <h4>Évolution &amp; Talent</h4>
        <p>Nous croyons au potentiel de chacun. Nous sommes un tremplin de carrière pour nos consultants et un levier d'innovation pour nos clients.</p>
      </div>
    </div>

  </div>

</section>


<!-- SECTION 5 — AGILITÉ HECHAM / GROUPE ITBELSYS -->
<section class="s-groupe">

  <div class="groupe-header rv">
    <h2>L'Agilité HECHAM, la Rigueur ITBELSYS.</h2>
    <p>En tant qu'entité sœur du groupe ITBELSYS CONSULTING, HECHAM CONSULTING bénéficie d'une structure établie, reconnue sur les marchés du Benelux et de la France.</p>
  </div>

  <div class="groupe-inner">

    <!-- Logos -->
    <div class="groupe-logos rv-l">
      <div class="logo-badge">
        <div class="logo-icon hecham">
          <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H8V7h2v4h4V7h2v10h-2v-4h-4v4z"/></svg>
        </div>
        <div class="logo-name">
          <span>HECHAM</span>
          <span>Consulting</span>
        </div>
      </div>
      <div class="logo-badge">
        <div class="logo-icon itbelsys">
          <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
        </div>
        <div class="logo-name">
          <span>ITBELSYS</span>
          <span>Consulting</span>
        </div>
      </div>
    </div>

    <!-- Avantages -->
    <div class="groupe-avantages rv-r">
      <div class="avantage-item">
        <div class="avantage-dot"></div>
        <p><strong>Sécurité Financière et Juridique :</strong> L'appui d'un groupe expert assure la conformité absolue de nos modèles de portage et de délégation, protégeant nos Talents et nos Clients.</p>
      </div>
      <div class="avantage-item">
        <div class="avantage-dot"></div>
        <p><strong>Portée Européenne :</strong> Nous offrons l'accès à un vaste réseau de missions et de compétences grâce à la portée géographique du groupe ITBELSYS.</p>
      </div>
      <div class="avantage-item">
        <div class="avantage-dot"></div>
        <p><strong>Expertise Partagée :</strong> Nous intégrons les meilleures pratiques en Ingénierie IT, Cybersécurité et Cloud issues de l'ensemble du groupe.</p>
      </div>
    </div>

  </div>

</section>


<!-- SECTION 6 — CTA FINAL -->
<section class="s-cta">

  <div class="cta-top">

    <div class="cta-circle rv-l">
      <img src="../assets/images/consulty-handshake.jpg" alt="Partenariat HECHAM CONSULTING">
    </div>

    <div class="cta-txt rv">
      <h3>Poursuivons l'échange.</h3>
      <p>L'Esprit HECHAM se vit mieux qu'il ne se raconte. Que vous ayez un projet de recrutement ou un plan de carrière, nous serions ravis de discuter autour d'un café.</p>
      <span class="cta-link-r" onclick="window.location.href='../pages/contact.php'">
        Contacter notre Équipe Talent
      </span>
    </div>

  </div>

  <div class="cta-bottom rv">
     <span class="cta-link-r" onclick="window.location.href='../pages/contact.php'">
      Discutons de votre projet
    </span>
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