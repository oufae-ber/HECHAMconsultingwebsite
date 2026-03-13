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

@keyframes fadeUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes shimmer{0%{transform:translateX(-100%);}100%{transform:translateX(200%);}}
@keyframes floatY{0%,100%{transform:translateY(0);}50%{transform:translateY(-7px);}}
@keyframes slideLeft{from{opacity:0;transform:translateX(-40px);}to{opacity:1;transform:translateX(0);}}

.rv{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv.in{opacity:1;transform:translateY(0);}
.rv-l{opacity:0;transform:translateX(-30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-l.in{opacity:1;transform:translateX(0);}
.rv-r{opacity:0;transform:translateX(30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-r.in{opacity:1;transform:translateX(0);}

/* ====================================================
/* ====================================================
   SECTION 1 — HERO (VERSION GOUTTE D'EAU CORRIGÉE)
==================================================== */
/* ====================================================
   SECTION 1 — HERO CORRIGÉ PROPREMENT
==================================================== */

.s-hero {
  position: relative;
  min-height: 600px; /* plus d’espace pour le cercle */
  background: #fff;
  display: flex;
  justify-content: flex-end;
  overflow: visible; /* important */
}

/* Image */
.hero-bg {
  position: relative;
  width: 80%;
  height: 500px;
  z-index: 1;
}

.hero-bg img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-bottom-left-radius: 80px;
}

/* Wrapper texte */
.hero-content-wrapper {
  position: absolute;
  top: 40px;
  left: 0;
  z-index: 10;
  width: 45%;
}

/* Bloc texte */
.hero-textblock {
  background: var(--teal);
  padding: 50px 40px 60px 40px;
  color: #fff;
  border-radius: 0 0 180px 0;
  position: relative;
  z-index: 5;
}

/* ✅ CERCLE VRAIMENT SOUS LE CADRE */
.hero-circle {
  position: absolute;
  right: -7px;   /* ajuste horizontalement */
  bottom: -80px;  /* descend sous la section */
  width: 230px;
  height: 240px;
  background: var(--teal2);
  border-radius: 150%;
  z-index: 2; /* entre image et texte */
}


.hero-btn {
  border: 1.5px solid #fff;
  background: transparent;
  color: #fff;
  padding: 10px 20px;
  border-radius: 30px;
  cursor: pointer;
  font-size: 0.8rem;
}

/* ====================================================
   SECTION 2 — CO-CONSTRUCTION
   Fond teal2, texte gauche, cercle photo droite
==================================================== */
/* ====================================================
   SECTION 2 — CO-CONSTRUCTION (CADRE ARRONDI)
==================================================== */
/* ====================================================
   SECTION 2 — CO-CONSTRUCTION (CERCLE COLLÉ À LA COURBE)
==================================================== */
/* ====================================================
   SECTION 2 — CO-CONSTRUCTION (CERCLE INTERNE)
==================================================== */
.s-coco {
  background: #fff;
  padding: 60px 0;
  margin-bottom: 80px;
}

.coco-container {
  width: 88%; 
  background: var(--teal2);
  /* Demi-cercle à droite */
  border-radius: 0 500px 500px 0; 
  /* On met un padding à droite plus grand pour que le cercle ne touche pas le bord */
  padding: 40px 60px 40px 8%;
  position: relative;
  overflow: hidden; /* Empêche tout débordement */
  display: flex;
  align-items: center;
  min-height: 300px;
}

.coco-inner {
  display: flex;
  align-items: center;
  justify-content: space-between; /* Pousse le texte à gauche et le cercle à droite */
  width: 100%;
  gap: 30px;
}

.coco-text {
  flex: 1;
}

.coco-text h2 {
  font-size: clamp(18px, 2.2vw, 28px);
  color: #fff;
  font-weight: 800;
  margin-bottom: 15px;
}

.coco-text p {
  font-size: .88rem;
  color: #fff;
  line-height: 1.7;
}

/* LE CERCLE : Reste dans le cadre, à l'extrémité droite */
.coco-circle {
  width: 180px;
  min-width: 180px;
  height: 180px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid rgba(255, 255, 255, 0.3);
  flex-shrink: 0;
  /* On le centre verticalement si besoin via le flex du parent */
  animation: floatY 4s ease-in-out infinite;
}

.coco-circle img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Responsive */
@media(max-width:960px){
  .coco-container { 
    width: 95%; 
    border-radius: 0 100px 100px 0; 
    padding: 40px 5%;
  }
  .coco-inner {
    flex-direction: column;
    text-align: center;
  }
}







/* ====================================================
   SECTION 3 — PROBLÉMATIQUES
   Titre simple (pas de cadre pointillé), 
   pilules ENTIÈREMENT arrondies des deux côtés
==================================================== */
.s-prob{
  background:#fff;
  padding:60px 8%;
  margin-bottom:80px;
}
/* Titre sans cadre pointillé — juste le texte */
.s-prob > h2{
  font-size:clamp(16px,2vw,24px);
  color:var(--teal);
  font-weight:800;
  margin-bottom:44px;
  line-height:1.3;
}
.prob-list {
  max-width: 820px;
  display: flex;
  flex-direction: column;
  gap: 20px;
  margin: 0 auto; /* ✅ Ajoute ceci pour centrer la liste */
}
.prob-row{
  display:flex;
  align-items:center;
  gap:0;
  transition:transform .4s cubic-bezier(.34,1.56,.64,1);
}
.prob-row:hover{transform:translateX(6px);}

/* Cercle icône teal foncé */
.prob-ico{
  width:74px;
  min-width:74px;
  height:74px;
  border-radius:50%;
  background:var(--teal);
  display:flex;
  align-items:center;
  justify-content:center;
  flex-shrink:0;
  z-index:2;
  box-shadow:0 6px 18px rgba(0,96,122,.3);
  transition:transform .4s cubic-bezier(.34,1.56,.64,1);
}
.prob-row:hover .prob-ico{transform:scale(1.08) rotate(-4deg);}
.prob-ico svg{
  width:36px;height:36px;
  fill:#fff;flex-shrink:0;
}

/* Pilule ENTIÈREMENT arrondie — border-radius 50px des 2 côtés */
.prob-pill{
  flex:1;
  background:var(--teal2);
  /* Entièrement arrondie comme dans le screenshot */
  border-radius:50px;
  padding:18px 32px 18px 42px;
  margin-left:-24px;
  position:relative;
  overflow:hidden;
  box-shadow:0 4px 14px rgba(10,166,180,.2);
  transition:box-shadow .3s;
}
.prob-row:hover .prob-pill{box-shadow:0 8px 24px rgba(10,166,180,.32);}
.prob-pill::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent);
  transform:translateX(-100%);pointer-events:none;
}
.prob-row:hover .prob-pill::before{animation:shimmer .8s ease;}
.prob-pill h4{
  font-size:.97rem;
  font-weight:700;
  color:#fff;
  margin-bottom:4px;
}
.prob-pill p{
  font-size:.84rem;
  color:rgba(255,255,255,.93);
  line-height:1.6;
  margin:0;
}

/* ====================================================
   SECTION 4 — SOLUTIONS
   Titre sans cadre, tableau avec cellules arrondies
==================================================== */
.s-sol{
  background:#fff;
  padding:60px 8%;
  margin-bottom:80px;
}
.s-sol > h2{
  font-size:clamp(18px,2.2vw,26px);
  color:var(--teal);
  font-weight:800;
  line-height:1.3;
  margin-bottom:36px;
}

/* Tableau avec bordures arrondies sur chaque cellule */
/* Modification pour le conteneur du tableau */
.sol-tbl-wrap {
  max-width: 920px;
  overflow: visible;
  margin: 0 auto; /* ✅ Ajoute ceci pour centrer le tableau */
}

/* Optionnel : Centrer aussi les titres H2 des sections pour un rendu parfait */
.s-prob > h2, .s-sol > h2, .s-tal > h2, .s-gar > h2 {
  text-align: center; /* ✅ Centre les titres au-dessus des tableaux/listes */
}
.sol-tbl{
  width:100%;
  border-collapse:separate;
  border-spacing:6px;
  table-layout:fixed;
}
/* En-têtes arrondies teal2 */
.sol-tbl thead th{
  background:var(--teal2);
  color:#fff;
  padding:13px 18px;
  font-size:.82rem;
  font-weight:700;
  text-align:center;
  border-radius:30px;
}
.sol-tbl th:nth-child(1){ width:22%; }
.sol-tbl th:nth-child(2){ width:48%; }
.sol-tbl th:nth-child(3){ width:30%; }

/* Cellules avec bordure teal2 arrondie */
.sol-tbl tbody td{
  padding:16px 18px;
  font-size:.84rem;
  color:var(--text);
  background:#fff;
  text-align:center;
  vertical-align:middle;
  word-wrap:break-word;
  border:1.5px solid rgba(10,166,180,.35);
  border-radius:14px;
  transition:background .2s;
}
.sol-tbl tbody tr:hover td{background:#f5fdfb;}
.sol-tbl tbody td:first-child{
  font-weight:600;
  color:var(--text);
}

/* ====================================================
   PHOTO LAPTOP SÉPARATEUR
   Coin teal2 arrondi en haut-gauche
==================================================== */
/* ====================================================
   SÉPARATEUR PHOTO LAPTOP (CORRIGÉ ET INVERSÉ)
==================================================== */

.s-laptop-wrapper {
  position: relative;
  margin: 0 0 80px 0;
  width: 100%;
  display: flex;
  justify-content: flex-end; /* ✅ Colle le cadre à droite */
}

.s-laptop {
  /* Cadre occupe 80% de la page */
  width: 100%;
  right: -100px;
  position: relative;
  height: 250px; 
  
  /* ✅ Côté GAUCHE courbé comme un grand demi-cercle */
  /* On arrondit uniquement le coin supérieur gauche et inférieur gauche */
  border-radius: 500px 0 0 500px; 
  
  overflow: hidden; /* Important pour l'image */
  background: #0d1f2d;
  box-shadow: 0 8px 30px rgba(0,96,122,.14);
  z-index: 1; /* Assure d'être derrière le petit cadre bleu clair */
}

/* Image de fond (Laptop) */
.s-laptop img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  display: block;
  z-index: 1; /* Derrière tout le reste */
}

/* LE CADRE BLEU CLAIR : À L'EXTÉRIEUR (Haut à gauche) */
.s-laptop::before {
  content: '';
  position: absolute;
  /* Positionné à l'extérieur, en haut à gauche */
  left: -20px; 
  top: -20px;
  /* Taille du petit cadre */
  width: 90px;
  height: 90px;
  background: var(--teal2);
  
  /* --- FORME PÉTALE (Inspiré de image_0480da.png) --- */
  /* On arrondit un seul coin opposé pour créer la pointe */
  border-radius: 0 0 90px 0; 
  /* ---------------------------------------------------- */
  
  z-index: 10; /* Assure d'être au-dessus de l'image */
  box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
}

/* Optionnel : Ajustement pour mobile pour garder le design cohérent */
@media(max-width:960px){
  .s-laptop {
    width: 90%;
    height: 180px;
    border-radius: 100px 0 0 100px;
  }
  .s-laptop::before {
    width: 60px;
    height: 60px;
    left: -10px;
    top: -10px;
    border-radius: 0 0 60px 0;
  }
}
/* ====================================================
   SECTION 5 — TALENTS
   Titre simple + sous-titre italique
   Icônes contour teal2 + barre verticale teal2 + texte MAJUSCULE
==================================================== */
.s-tal{
  background:#fff;
  padding:50px 8% 60px;
  margin-bottom:0;
  display:flex;
  flex-direction:column;
  align-items:center;
}
/* Titre sans cadre */
.s-tal > h2{
  font-size:clamp(18px,2.2vw,26px);
  color:var(--teal);
  font-weight:800;
  margin-bottom:8px;
  line-height:1.3;
}
.tal-sub{
  font-size:.9rem;
  color:var(--muted);
  margin-bottom:40px;
}
.tal-list{
  max-width:820px;
  display:flex;
  flex-direction:column;
  gap:34px;
  margin:0 auto;
}
.tal-row{
  display:flex;
  align-items:flex-start;
  gap:0;
  transition:transform .4s cubic-bezier(.34,1.56,.64,1);
}
.tal-row:hover{transform:translateX(6px);}
/* Icône cercle contour teal2 (fond quasi-transparent) */
.tal-ico{
  width:58px;
  min-width:58px;
  height:58px;
  border-radius:50%;
  background:rgba(10,166,180,.08);
  border:2px solid var(--teal2);
  display:flex;
  align-items:center;
  justify-content:center;
  flex-shrink:0;
  transition:all .4s cubic-bezier(.34,1.56,.64,1);
}
.tal-row:hover .tal-ico{background:var(--teal2);border-color:var(--teal2);}
.tal-ico svg{
  width:28px;height:28px;
  fill:var(--teal2);
  flex-shrink:0;
  transition:fill .3s;
}
.tal-row:hover .tal-ico svg{fill:#fff;}
/* Barre verticale teal2 */
.tal-bar{
  width:3px;min-width:3px;
  align-self:stretch;
  background:var(--teal2);
  border-radius:2px;
  margin:4px 16px;
  min-height:44px;
}
.tal-body{flex:1;padding-top:2px;}
.tal-body h4{
  font-size:.88rem;
  font-weight:800;
  color:var(--teal);
  text-transform:uppercase;
  letter-spacing:.8px;
  margin-bottom:8px;
}
.tal-body p{
  font-size:.86rem;
  color:var(--text);
  line-height:1.7;
  margin:0;
  text-align:justify;
}

/* ====================================================
   SECTION 6 — GARANTIES ITBELSYS
   Titre simple, 3 cards : icône contour + box mint,
   texte justifié dans les cards
==================================================== */
.s-gar{
  background:#fff;
  padding:50px 8% 60px;
  border-top:2px solid var(--mint);
}
/* Titre sans cadre */
.s-gar > h2{
  font-size:clamp(16px,2vw,22px);
  color:var(--teal);
  font-weight:800;
  margin-bottom:8px;
  line-height:1.3;
}
.gar-sub{
  font-size:.88rem;
  color:rgba(44, 62, 80, 0.35);
  margin-bottom:36px;
  text-align:center;
}
.gar-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  max-width: 900px;
  margin: 0 auto; /* ✅ Ajoute ceci pour centrer la grille */
}
.gar-card{
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  transition:transform .4s cubic-bezier(.34,1.56,.64,1);
}
.gar-card:hover{transform:translateY(-6px);}
/* Icône cercle contour teal2 */
.gar-ico{
  width:64px;height:64px;
  border-radius:50%;
  background:rgba(10,166,180,.08);
  border:2px solid var(--teal2);
  display:flex;align-items:center;justify-content:center;
  margin-bottom:12px;
  flex-shrink:0;
  animation:floatY 3.8s ease-in-out infinite;
  transition:all .4s cubic-bezier(.34,1.56,.64,1);
}
.gar-card:nth-child(2) .gar-ico{animation-delay:.5s;}
.gar-card:nth-child(3) .gar-ico{animation-delay:1s;}
.gar-card:hover .gar-ico{background:var(--teal2);border-color:var(--teal2);}
.gar-ico svg{
  width:30px;height:30px;
  fill:var(--teal2);
  flex-shrink:0;
  transition:fill .3s;
}
.gar-card:hover .gar-ico svg{fill:#fff;}
/* Box mint avec texte justifié */
.gar-box{
  border:1.5px solid rgba(10,166,180,.3);
  border-radius:12px;
  padding:18px 14px;
  background:var(--mint);
  width:100%;
  transition:background .3s,box-shadow .3s;
}
.gar-card:hover .gar-box{background:#c4e4df;box-shadow:0 6px 18px rgba(0,96,122,.1);}
.gar-box h4{
  font-size:.88rem;
  font-weight:700;
  color:var(--teal2);
  margin-bottom:10px;
}
.gar-box p{
  font-size:.8rem;
  color:var(--text);
  line-height:1.7;
  margin:0;
  text-align:justify;
}

/* ====================================================
   SECTION 7 — CTA FINAL
   Fond teal, cercle photo gauche, texte droite,
   lien italic aligné à droite, bouton centré contour blanc
==================================================== */
.s-cta{
  background:#fff;
  padding:20px 0 40px;
}

.cta-top{
  display:flex;
  align-items:center;
  gap:28px;
  padding:30px 60px 30px 40px;
  width:90%;
  margin:0 0 0 auto;
  background:var(--teal);
  border-radius:500px 0 0 500px;
  position:relative;
}

.cta-circle{
  width:130px;min-width:130px;height:130px;
  border-radius:50%;
  overflow:hidden;
  border:4px solid #fff;
  flex-shrink:0;
  background:#fff;
  box-shadow:0 4px 20px rgba(0,0,0,.15);
}

.cta-circle img{
  width:100%;height:100%;
  object-fit:cover;
}

.cta-txt{flex:1;}

.cta-txt h3{
  font-size:clamp(14px,1.5vw,17px);
  font-weight:800;
  color:#fff;
  margin-bottom:8px;
}

.cta-txt p{
  font-size:.84rem;
  color:rgba(255,255,255,.9);
  line-height:1.7;
  margin:0;
}

.cta-link-r{
  display:block;
  text-align:right;
  margin-top:10px;
  font-size:.83rem;
  font-weight:600;
  color:#fff;
  font-style:italic;
  cursor:pointer;
}

.cta-hr{display:none;}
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
  font-size: 0.88rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--teal);
  background: transparent;
  border: 2px solid var(--teal);
  border-radius: 50px;
  cursor: pointer;
  overflow: hidden;
  transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
  z-index: 0;
}

/* Fill animé au hover */
.btn-oval::before {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--teal);
  border-radius: 50px;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
  z-index: -1;
}

.btn-oval:hover::before {
  transform: scaleX(1);
}

.btn-oval:hover {
  color: #fff;
  box-shadow: 0 8px 28px rgba(0, 96, 122, 0.35);
  transform: translateY(-2px);
}

.btn-oval:active {
  transform: translateY(0);
  box-shadow: 0 3px 10px rgba(0, 96, 122, 0.2);
}
/* ====================================================
   RESPONSIVE
==================================================== */
@media(max-width:960px){
  .hero-textblock{width:100%;border-radius:0;padding:40px 7% 60px;}
  .hero-arc{display:none;}
  .coco-inner{flex-direction:column;gap:26px;text-align:center;}
  .coco-circle{margin:0 auto;}
  .gar-grid{grid-template-columns:1fr 1fr;}
  .cta-top{flex-direction:column;gap:20px;text-align:center;}
  .cta-link-r{text-align:center;}
}
@media(max-width:620px){
  .gar-grid{grid-template-columns:1fr;}
  .sol-tbl thead th,.sol-tbl tbody td{padding:10px 8px;font-size:.76rem;}
  .s-laptop{height:140px;}
  .prob-pill{border-radius:36px;}
}
</style>


<!-- SECTION 1 — HERO -->
<section class="s-hero">
  
  <div class="hero-content-wrapper">
    <div class="hero-circle"></div>
    <div class="hero-textblock">
      <h1>Votre Agilité RH est notre Priorité :<br>Conseil et Solutions IT.</h1>
      <p>HECHAM CONSULTING est votre facilitateur de ressources à Bruxelles. Nous vous aidons à intégrer des Talents IT qualifiés rapidement, garantissant une adéquation parfaite entre l'expertise et la culture de votre entreprise.</p>
      <button class="hero-btn">Échanger sur mon besoin en ressources</button>
    </div>
  </div>

  <div class="hero-bg">
    <img src="../assets/images/consulty-hero.jpg" alt="Développeur IT">
  </div>

</section>


<!-- SECTION 2 — CO-CONSTRUCTION -->
<section class="s-coco">
  <div class="coco-container rv-l"> <div class="coco-inner">

      <div class="coco-text">
        <h2>Plus que du Sourcing :<br>un Service de Co-construction.</h2>
        <p>Face aux défis de l'innovation et à la rareté des compétences IT, vous attendez un partenaire capable de comprendre l'urgence et la spécificité de vos enjeux...</p>
      </div>

      <div class="coco-circle">
        <img src="../assets/images/consulty-meeting.jpg" alt="Réunion Co-construction HECHAM">
      </div>

    </div>
  </div>
</section>
<!-- SECTION 3 — PROBLÉMATIQUES -->
<section class="s-prob">

  <h2 class="rv">Nous vous aidons à résoudre trois problématiques clés :</h2>

  <div class="prob-list">

    <div class="prob-row rv">
      <div class="prob-ico">
        <!-- Mains + engrenage -->
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M21 6.5c0-.28-.21-.5-.5-.5h-1.88C18.38 5.17 17.78 4.5 17 4.5c-.78 0-1.38.67-1.62 1.5H15V5c0-.28-.22-.5-.5-.5S14 4.72 14 5v1.5h-.62C13.14 5.67 12.54 5 11.76 5s-1.38.67-1.62 1.5H8.26C8.02 5.67 7.42 5 6.64 5c-.78 0-1.38.67-1.62 1.5H3.5c-.29 0-.5.22-.5.5S3.21 7.5 3.5 7.5h1.52C5.26 8.33 5.86 9 6.64 9c.78 0 1.38-.67 1.62-1.5h1.88C10.38 8.33 10.98 9 11.76 9s1.38-.67 1.62-1.5H14V9c0 .28.22.5.5.5S15 9.28 15 9V7.5h.38C15.62 8.33 16.22 9 17 9c.78 0 1.38-.67 1.62-1.5H20.5c.29 0 .5-.22.5-.5zM12 15.5A3.5 3.5 0 0 1 8.5 12 3.5 3.5 0 0 1 12 8.5a3.5 3.5 0 0 1 3.5 3.5 3.5 3.5 0 0 1-3.5 3.5m7.43-2.92c.04-.3.07-.62.07-.93s-.03-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/>
        </svg>
      </div>
      <div class="prob-pill">
        <h4>L'Urgence du Renfort</h4>
        <p>Intégrer rapidement un renfort technique pour un projet imminent (Modèle Régie).</p>
      </div>
    </div>

    <div class="prob-row rv">
      <div class="prob-ico">
        <!-- Personne + étoiles/médaille -->
        <svg viewBox="0 0 24 24">
          <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
          <path d="M18.5 8.5l.94 1.96 2.06.3-1.5 1.46.35 2.06L18.5 13.27l-1.85.97.35-2.06-1.5-1.46 2.06-.3z"/>
        </svg>
      </div>
      <div class="prob-pill">
        <h4>Le Besoin d'Expertise</h4>
        <p>Mobiliser une compétence rare pour une mission stratégique et ciblée (Conseil Ponctuel).</p>
      </div>
    </div>

    <div class="prob-row rv">
      <div class="prob-ico">
        <!-- Document + bouclier -->
        <svg viewBox="0 0 24 24">
          <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm-1 7V3.5L18.5 9H13z"/>
          <path d="M12 11l-4 1.5V16c0 1.66 1.71 3.16 4 3.5 2.29-.34 4-1.84 4-3.5v-3.5L12 11zm2.5 4.15l-.5.34V17c0 .65-.87 1.32-2 1.71-1.13-.39-2-1.06-2-1.71v-1.51l-.5-.34-.5-.34V13l3-1.13 3 1.13v1.82l-.5.33z"/>
        </svg>
      </div>
      <div class="prob-pill">
        <h4>La Sécurité Contractuelle</h4>
        <p>Externaliser la gestion administrative et juridique des profils externes, dans un cadre 100% conforme au droit belge.</p>
      </div>
    </div>

  </div>

</section>


<!-- SECTION 4 — SOLUTIONS -->
<section class="s-sol" id="s-sol">

  <h2 class="rv">Des solutions sur mesure pour la mise à disposition de vos ressources.</h2>

  <div class="sol-tbl-wrap rv">
    <table class="sol-tbl">
      <thead>
        <tr>
          <th>Notre Solution</th>
          <th>Description</th>
          <th>Votre Avantage Principal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Délégation de Talents</td>
          <td>Mise à disposition de consultants experts (Techniciens, Administrateurs, Ingénieurs) pour renforcer vos équipes à court ou long terme.</td>
          <td>Vitesse et Flexibilité sans alourdir votre masse salariale.</td>
        </tr>
        <tr>
          <td>Partenariat de Co-sourcing</td>
          <td>Collaboration sécurisée avec votre ESN pour vous aider à répondre aux grands appels d'offres en apportant l'expertise du réseau ITBELSYS.</td>
          <td>Accès à un vivier de profils qualifiés et rareté sur le marché</td>
        </tr>
        <tr>
          <td>Portage Hébergé</td>
          <td>Vous avez trouvé votre Talent indépendant ? Nous assurons son portage salarial en toute conformité et transparence.</td>
          <td>Sécurité Juridique Totale pour votre entreprise (conformité ONSS/SPF).</td>
        </tr>
      </tbody>
    </table>
  </div>

</section>


<!-- SÉPARATEUR PHOTO LAPTOP -->
<div class="s-laptop rv">
  <img src="../assets/images/consulty-laptop.jpg"
       alt="Expertise technique IT HECHAM CONSULTING">
</div>


<!-- SECTION 5 — TALENTS -->
<section class="s-tal">

  <h2 class="rv">Le Talent que vous recherchez est dans notre réseau.</h2>
  <p class="tal-sub rv">Mettre en avant l'éventail des compétences avec un vocabulaire axé sur le résultat</p>

  <div class="tal-list">

    <div class="tal-row rv">
      <div class="tal-ico">
        <!-- Cloud + Globe -->
        <svg viewBox="0 0 24 24">
          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
        </svg>
      </div>
      <div class="tal-bar"></div>
      <div class="tal-body">
        <h4>L'Architecte-Partenaire</h4>
        <p>Pour concevoir vos solutions Cloud, définir la stratégie Cybersécurité ou piloter la transformation (Ingénieurs, Architectes SI/Data, Chefs de Projet).</p>
      </div>
    </div>

    <div class="tal-row rv">
      <div class="tal-ico">
        <!-- Écran code -->
        <svg viewBox="0 0 24 24">
          <path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/>
        </svg>
      </div>
      <div class="tal-bar"></div>
      <div class="tal-body">
        <h4>L'Artisan de la Performance</h4>
        <p>Pour le développement d'applications, l'optimisation des bases de données et la gestion des systèmes critiques (Développeurs Full-Stack, Administrateurs Cloud/Sécurité).</p>
      </div>
    </div>

    <div class="tal-row rv">
      <div class="tal-ico">
        <!-- Serveur infrastructure -->
        <svg viewBox="0 0 24 24">
          <path d="M20 3H4v10c0 2.21 1.79 4 4 4h6c2.21 0 4-1.79 4-4v-3h2c1.11 0 2-.89 2-2V5c0-1.11-.89-2-2-2zm0 5h-2V5h2v3zM4 19h16v2H4z"/>
        </svg>
      </div>
      <div class="tal-bar"></div>
      <div class="tal-body">
        <h4>Assurance RC Pro Incluse</h4>
        <p>Pour assurer le support, la maintenance et la stabilité de votre infrastructure (Techniciens Systèmes &amp; Réseaux, Helpdesk).</p>
      </div>
    </div>

  </div>

</section>


<!-- SECTION 6 — GARANTIES ITBELSYS -->
<section class="s-gar">

  <h2 class="rv">L'Agilité du Conseil, la Rigueur du Groupe ITBELSYS.</h2>
  <p class="gar-sub rv" style="color:rgba(0,0,0,0.25); text-align:center;">
  Le choix d'HECHAM CONSULTING, c'est l'assurance d'un partenariat sans mauvaise surprise :
</p>
  <div class="gar-grid">

    <div class="gar-card rv">
      <div class="gar-ico">
        <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
      </div>
      <div class="gar-box">
        <h4>Sécurité Contractuelle</h4>
        <p>Délégation dans un cadre juridique strict, vous protégeant du risque de requalification ou de non-conformité.</p>
      </div>
    </div>

    <div class="gar-card rv">
      <div class="gar-ico">
        <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
      </div>
      <div class="gar-box">
        <h4>Transparence du Sourcing</h4>
        <p>Chaque profil délégué est qualifié sur ses Hard Skills et ses Soft Skills pour une intégration réussie dans votre équipe.</p>
      </div>
    </div>

    <div class="gar-card rv">
      <div class="gar-ico">
        <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
      </div>
      <div class="gar-box">
        <h4>Proximité et Réactivité</h4>
        <p>Un interlocuteur unique et localisé à Bruxelles, vous garantissant un suivi de mission constant et personnalisé.</p>
      </div>
    </div>

  </div>

</section>


<!-- SECTION 7 — CTA FINAL -->
<section class="s-cta">

  <div class="cta-top">

    <div class="cta-circle rv-l">
      <img src="../assets/images/consulty-clipboard.jpg"
           alt="Contact Équipe Conseil HECHAM CONSULTING">
    </div>

    <div class="cta-txt rv">
      <h3>Votre besoin IT est unique. Notre réponse le sera aussi.</h3>
      <p>Contactez notre Équipe Conseil dès aujourd'hui pour une analyse rapide de votre besoin. Nous nous engageons à vous présenter des profils pertinents et qualifiés dans un délai de 48 heures ouvrées.</p>
      <span class="cta-link-r"
            
        Je contacte l'Équipe Conseil
      </span>
    </div>

  </div>

  <hr class="cta-hr">

  <div class="cta-bottom rv">
    <button class="btn-oval"
       <span class="cta-link-r" onclick="window.location.href='../index/index.php'">
      Consulter notre Réseau de Talents
    </button>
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