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
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(10,166,180,.35);}50%{box-shadow:0 0 0 10px rgba(10,166,180,0);}}
@keyframes shimmer{0%{transform:translateX(-100%);}100%{transform:translateX(200%);}}

.rv{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv.in{opacity:1;transform:translateY(0);}
.rv-l{opacity:0;transform:translateX(-30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-l.in{opacity:1;transform:translateX(0);}
.rv-r{opacity:0;transform:translateX(30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-r.in{opacity:1;transform:translateX(0);}

/* ====================================================
   HERO
==================================================== */
.s-hero{position:relative;min-height:520px;background:#fff;display:flex;justify-content:flex-end;overflow:hidden;}
.hero-bg{position:relative;width:80%;height:480px;z-index:1;flex-shrink:0;}
.hero-bg img{width:100%;height:100%;object-fit:cover;border-bottom-left-radius:80px;}
.hero-content-wrapper{position:absolute;top:40px;left:0;z-index:10;width:45%;}
.hero-textblock{background:var(--teal);padding:50px 44px 56px 8%;color:#fff;border-radius:0 0 160px 0;position:relative;z-index:5;}
.hero-eyebrow{display:inline-block;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.18em;color:var(--teal2);background:rgba(10,166,180,.15);border:1px solid rgba(10,166,180,.35);border-radius:20px;padding:4px 14px;margin-bottom:16px;}
.hero-textblock h1{font-size:clamp(17px,2.1vw,24px);font-weight:800;line-height:1.3;margin-bottom:16px;text-transform:uppercase;letter-spacing:.03em;}
.hero-textblock p{font-size:.86rem;line-height:1.8;color:rgba(255,255,255,.88);}
.hero-accent{position:absolute;right:-10px;bottom:-70px;width:200px;height:200px;background:var(--teal2);border-radius:50%;z-index:2;opacity:.9;}

/* ====================================================
   CHIFFRES CLÉS (stats rapides)
==================================================== */
.s-stats{
  background: var(--teal);
  padding: 40px 8%;
  display: flex;
  justify-content: center;
  gap: 0;
}

.stat-item{
  flex: 1;
  max-width: 220px;
  text-align: center;
  padding: 20px 16px;
  position: relative;
}

.stat-item:not(:last-child)::after{
  content: '';
  position: absolute;
  right: 0; top: 20%; bottom: 20%;
  width: 1px;
  background: rgba(255,255,255,.2);
}

.stat-num{
  font-size: clamp(28px, 4vw, 46px);
  font-weight: 800;
  color: #fff;
  line-height: 1;
  margin-bottom: 6px;
}

.stat-num span{
  color: var(--teal2);
}

.stat-label{
  font-size: .78rem;
  color: rgba(255,255,255,.75);
  text-transform: uppercase;
  letter-spacing: .1em;
  font-weight: 600;
}

/* ====================================================
   BANDE VALEUR
==================================================== */
.s-valeur{background:#fff;padding:70px 0 60px;overflow:hidden;}
.valeur-container{width:86%;background:var(--teal);border-radius:0 400px 400px 0;padding:44px 80px 44px 8%;display:flex;align-items:center;gap:44px;min-height:240px;}
.valeur-text{flex:1;}
.valeur-text h2{font-size:clamp(16px,1.9vw,22px);font-weight:800;color:#fff;margin-bottom:12px;line-height:1.35;}
.valeur-text p{font-size:.87rem;color:rgba(255,255,255,.88);line-height:1.8;}
.valeur-circle{width:170px;min-width:170px;height:170px;border-radius:50%;overflow:hidden;border:4px solid rgba(255,255,255,.25);flex-shrink:0;animation:floatY 4s ease-in-out infinite;box-shadow:0 8px 30px rgba(0,0,0,.2);}
.valeur-circle img{width:100%;height:100%;object-fit:cover;}

/* ====================================================
   3 PILIERS
==================================================== */
.s-offre{padding:70px 8%;background:#fff;}
.section-heading{text-align:center;margin-bottom:44px;}
.section-heading h2{font-size:clamp(18px,2.2vw,26px);font-weight:800;color:var(--teal);margin-bottom:8px;}
.section-heading p{font-size:.88rem;color:var(--muted);}
.offre-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;max-width:940px;margin:0 auto;}
.offre-card{display:flex;flex-direction:column;align-items:center;text-align:center;transition:transform .4s cubic-bezier(.34,1.56,.64,1);}
.offre-card:hover{transform:translateY(-7px);}
.offre-ico{width:66px;height:66px;border-radius:50%;background:rgba(10,166,180,.07);border:2px solid var(--teal2);display:flex;align-items:center;justify-content:center;margin-bottom:14px;flex-shrink:0;animation:floatY 4s ease-in-out infinite;transition:all .35s cubic-bezier(.34,1.56,.64,1);}
.offre-card:nth-child(2) .offre-ico{animation-delay:.4s;}
.offre-card:nth-child(3) .offre-ico{animation-delay:.8s;}
.offre-card:hover .offre-ico{background:var(--teal2);}
.offre-ico svg{width:30px;height:30px;fill:var(--teal2);transition:fill .3s;}
.offre-card:hover .offre-ico svg{fill:#fff;}
.offre-box{background:var(--mint);border:1.5px solid rgba(10,166,180,.2);border-radius:16px;padding:22px 18px;width:100%;transition:background .3s,box-shadow .3s;}
.offre-card:hover .offre-box{background:#c4e4df;box-shadow:0 8px 24px rgba(0,96,122,.1);}
.offre-box h4{font-size:.9rem;font-weight:700;color:var(--teal);margin-bottom:10px;}
.offre-box p{font-size:.81rem;color:var(--text);line-height:1.72;text-align:justify;}

/* ====================================================
   TABLEAU PROFILS
==================================================== */
.s-profils{background:#f9fdfc;padding:60px 8%;border-top:2px solid var(--mint);border-bottom:2px solid var(--mint);}
.profils-tbl-wrap{max-width:920px;margin:0 auto;}
.profils-tbl{width:100%;border-collapse:separate;border-spacing:6px;table-layout:fixed;}
.profils-tbl thead th{background:var(--teal);color:#fff;padding:13px 20px;font-size:.82rem;font-weight:700;text-align:center;border-radius:30px;}
.profils-tbl th:nth-child(1){width:30%;}
.profils-tbl th:nth-child(2){width:42%;}
.profils-tbl th:nth-child(3){width:28%;}
.profils-tbl tbody td{padding:14px 18px;font-size:.83rem;color:var(--text);background:#fff;text-align:center;vertical-align:middle;border:1.5px solid rgba(10,166,180,.25);border-radius:14px;transition:background .2s,box-shadow .2s;word-wrap:break-word;}
.profils-tbl tbody tr:hover td{background:#f0fbf9;box-shadow:0 3px 10px rgba(10,166,180,.07);}
.profils-tbl tbody td:first-child{font-weight:700;font-size:.79rem;text-transform:uppercase;letter-spacing:.06em;color:var(--teal);background:var(--mint);}
.profils-tbl tbody tr:hover td:first-child{background:#c4e4df;}
.badge{display:inline-block;padding:5px 13px;border-radius:20px;font-size:.73rem;font-weight:700;letter-spacing:.04em;}
.badge-open{background:rgba(10,166,180,.11);color:var(--teal2);border:1px solid rgba(10,166,180,.3);}
.badge-recurrent{background:rgba(0,96,122,.08);color:var(--teal);border:1px solid rgba(0,96,122,.2);}

/* ====================================================
   SECTEURS D'ACTIVITÉ
==================================================== */
.s-secteurs{
  padding: 70px 8%;
  background: #fff;
}

.secteurs-grid{
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  max-width: 940px;
  margin: 0 auto;
}

.secteur-card{
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  padding: 24px 14px 20px;
  border: 1.5px solid rgba(10,166,180,.2);
  border-radius: 16px;
  background: #fff;
  text-align: center;
  transition: all .35s cubic-bezier(.34,1.56,.64,1);
  cursor: default;
}

.secteur-card:hover{
  background: var(--teal);
  border-color: var(--teal);
  transform: translateY(-5px);
  box-shadow: 0 10px 28px rgba(0,96,122,.2);
}

.secteur-ico{
  width: 52px; height: 52px;
  border-radius: 50%;
  background: var(--mint);
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  transition: background .35s;
}

.secteur-card:hover .secteur-ico{ background: rgba(255,255,255,.15); }

.secteur-ico svg{
  width: 26px; height: 26px;
  fill: var(--teal);
  transition: fill .35s;
}

.secteur-card:hover .secteur-ico svg{ fill: #fff; }

.secteur-card h5{
  font-size: .82rem;
  font-weight: 700;
  color: var(--teal);
  text-transform: uppercase;
  letter-spacing: .06em;
  transition: color .35s;
}

.secteur-card:hover h5{ color: #fff; }

.secteur-card p{
  font-size: .76rem;
  color: var(--muted);
  line-height: 1.6;
  transition: color .35s;
}

.secteur-card:hover p{ color: rgba(255,255,255,.8); }

/* ====================================================
   ÉTAPES
==================================================== */
.s-process{padding:70px 8%;background:#fff;border-top:2px solid var(--mint);}
.steps-list{max-width:820px;margin:0 auto;display:flex;flex-direction:column;position:relative;}
.steps-list::before{content:'';position:absolute;left:28px;top:0;bottom:0;width:3px;background:linear-gradient(to bottom,var(--teal2),var(--mint));border-radius:2px;z-index:0;}
.step-row{display:flex;align-items:flex-start;gap:26px;padding-bottom:38px;position:relative;z-index:1;transition:transform .3s ease;}
.step-row:last-child{padding-bottom:0;}
.step-row:hover{transform:translateX(6px);}
.step-num{width:58px;min-width:58px;height:58px;border-radius:50%;background:var(--teal2);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:800;flex-shrink:0;box-shadow:0 4px 16px rgba(10,166,180,.35);animation:pulse 3s ease-in-out infinite;z-index:2;}
.step-row:nth-child(2) .step-num{animation-delay:.5s;}
.step-row:nth-child(3) .step-num{animation-delay:1s;}
.step-row:nth-child(4) .step-num{animation-delay:1.5s;}
.step-body{flex:1;padding-top:10px;}
.step-body h4{font-size:.92rem;font-weight:800;color:var(--teal);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;}
.step-body p{font-size:.85rem;color:var(--text);line-height:1.72;text-align:justify;}

/* ====================================================
   AVANTAGES PORTAGE — 2 colonnes texte + liste
==================================================== */
.s-portage{
  padding: 70px 8%;
  background: #f9fdfc;
  border-top: 2px solid var(--mint);
  border-bottom: 2px solid var(--mint);
}

.portage-inner{
  display: flex;
  align-items: flex-start;
  gap: 60px;
  max-width: 920px;
  margin: 0 auto;
}

.portage-left{ flex: 1.1; }

.portage-left h2{
  font-size: clamp(18px, 2.2vw, 26px);
  font-weight: 800;
  color: var(--teal);
  line-height: 1.3;
  margin-bottom: 14px;
}

.portage-left p{
  font-size: .87rem;
  color: var(--text);
  line-height: 1.8;
  margin-bottom: 28px;
  text-align: justify;
}

.portage-avantages{
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.portage-av-item{
  display: flex;
  align-items: flex-start;
  gap: 12px;
  transition: transform .3s ease;
}

.portage-av-item:hover{ transform: translateX(5px); }

.av-dot{
  width: 36px; min-width: 36px; height: 36px;
  border-radius: 50%;
  background: var(--mint);
  border: 2px solid var(--teal2);
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  margin-top: 1px;
}

.av-dot svg{ width: 16px; height: 16px; fill: var(--teal2); }

.portage-av-item p{
  font-size: .85rem;
  color: var(--text);
  line-height: 1.65;
  margin: 0;
}

.portage-av-item p strong{
  color: var(--teal);
  font-weight: 700;
}

/* Colonne droite — rc pro + cadre */
.portage-right{
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.portage-box{
  background: var(--teal);
  border-radius: 16px;
  padding: 24px 22px;
  color: #fff;
}

.portage-box h4{
  font-size: .92rem;
  font-weight: 800;
  margin-bottom: 10px;
  text-transform: uppercase;
  letter-spacing: .07em;
}

.portage-box p{
  font-size: .82rem;
  color: rgba(255,255,255,.88);
  line-height: 1.7;
}

.portage-box-alt{
  background: var(--mint);
  border: 1.5px solid rgba(10,166,180,.25);
  border-radius: 16px;
  padding: 24px 22px;
}

.portage-box-alt h4{
  font-size: .92rem;
  font-weight: 800;
  color: var(--teal2);
  margin-bottom: 10px;
  text-transform: uppercase;
  letter-spacing: .07em;
}

.portage-box-alt p{
  font-size: .82rem;
  color: var(--text);
  line-height: 1.7;
}

/* ====================================================
   TÉMOIGNAGE / CITATION
==================================================== */
.s-temoignage{
  padding: 60px 8%;
  background: #fff;
}

.temoignage-inner{
  max-width: 820px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 50px;
}

.temoignage-img{
  width: 150px;
  min-width: 150px;
  height: 150px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid var(--mint);
  box-shadow: 0 6px 20px rgba(0,96,122,.12);
  flex-shrink: 0;
}

.temoignage-img img{ width:100%; height:100%; object-fit:cover; }

.temoignage-content{
  flex: 1;
  position: relative;
}

.quote-mark{
  font-size: 5rem;
  line-height: 0;
  color: var(--teal2);
  opacity: .18;
  font-family: 'DM Serif Display', serif;
  position: absolute;
  top: 10px; left: -10px;
  pointer-events: none;
}

.temoignage-content blockquote{
  font-size: .95rem;
  color: var(--text);
  line-height: 1.8;
  font-style: italic;
  padding-left: 20px;
  border-left: 3px solid var(--teal2);
  margin-bottom: 16px;
}

.temoignage-author{
  font-size: .82rem;
  font-weight: 700;
  color: var(--teal);
  text-transform: uppercase;
  letter-spacing: .08em;
}

.temoignage-author span{
  font-weight: 400;
  color: var(--muted);
  text-transform: none;
  letter-spacing: 0;
}

/* ====================================================
   SÉPARATEUR IMAGE
==================================================== */
.s-laptop-wrapper{margin:0 0 70px 0;width:100%;overflow:hidden;}
.s-laptop{width:92%;margin-left:auto;position:relative;height:240px;border-radius:500px 0 0 500px;overflow:hidden;background:#0d1f2d;box-shadow:0 8px 30px rgba(0,96,122,.14);}
.s-laptop img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;display:block;}
.s-laptop::before{content:'';position:absolute;left:0;top:0;width:80px;height:80px;background:var(--teal2);border-radius:0 0 80px 0;z-index:10;}

/* ====================================================
   FAQ — Accordéon
==================================================== */
.s-faq{
  padding: 60px 8% 70px;
  background: #fff;
  border-top: 2px solid var(--mint);
}

.faq-list{
  max-width: 820px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.faq-item{
  border: 1.5px solid rgba(10,166,180,.25);
  border-radius: 14px;
  overflow: hidden;
  transition: box-shadow .3s;
}

.faq-item:hover{ box-shadow: 0 4px 16px rgba(10,166,180,.1); }

.faq-question{
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 22px;
  cursor: pointer;
  background: #fff;
  transition: background .2s;
  gap: 16px;
  user-select: none;
}

.faq-item.open .faq-question{ background: var(--mint); }

.faq-question h5{
  font-size: .88rem;
  font-weight: 700;
  color: var(--teal);
  margin: 0;
  flex: 1;
}

.faq-arrow{
  width: 28px; min-width: 28px; height: 28px;
  border-radius: 50%;
  background: rgba(10,166,180,.1);
  border: 1.5px solid var(--teal2);
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  transition: transform .35s cubic-bezier(.34,1.56,.64,1), background .2s;
}

.faq-item.open .faq-arrow{
  transform: rotate(180deg);
  background: var(--teal2);
}

.faq-arrow svg{ width:14px; height:14px; fill:var(--teal2); transition:fill .2s; }
.faq-item.open .faq-arrow svg{ fill:#fff; }

.faq-answer{
  max-height: 0;
  overflow: hidden;
  transition: max-height .4s cubic-bezier(.23,1,.32,1), padding .3s;
  padding: 0 22px;
  background: #fff;
}

.faq-item.open .faq-answer{
  max-height: 300px;
  padding: 0 22px 18px;
}

.faq-answer p{
  font-size: .85rem;
  color: var(--text);
  line-height: 1.75;
  text-align: justify;
}

/* ====================================================
   CTA FINAL
==================================================== */
.s-cta{background:#fff;padding:10px 0 80px;} /* ← padding-bottom augmenté pour espace avant footer */
.cta-top{display:flex;align-items:center;gap:28px;padding:34px 64px 34px 44px;width:90%;margin:0 0 0 auto;background:var(--teal2);border-radius:500px 0 0 500px;}
.cta-circle{width:120px;min-width:120px;height:120px;border-radius:50%;overflow:hidden;border:4px solid rgba(255,255,255,.4);flex-shrink:0;box-shadow:0 4px 20px rgba(0,0,0,.15);}
.cta-circle img{width:100%;height:100%;object-fit:cover;}
.cta-txt{flex:1;}
.cta-txt h3{font-size:clamp(14px,1.6vw,18px);font-weight:800;color:#fff;margin-bottom:8px;}
.cta-txt p{font-size:.84rem;color:rgba(255,255,255,.9);line-height:1.7;margin:0;}
.cta-link-r{display:block;text-align:right;margin-top:12px;font-size:.83rem;font-weight:600;color:#fff;font-style:italic;cursor:pointer;transition:letter-spacing .3s;}
.cta-link-r:hover{letter-spacing:.03em;}
.cta-bottom{padding:32px 8%;display:flex;justify-content:center;}
.btn-oval{position:relative;display:inline-flex;align-items:center;padding:16px 48px;font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--teal);background:transparent;border:2px solid var(--teal);border-radius:50px;cursor:pointer;overflow:hidden;transition:all .4s cubic-bezier(.23,1,.32,1);z-index:0;}
.btn-oval::before{content:'';position:absolute;inset:0;background:var(--teal);border-radius:50px;transform:scaleX(0);transform-origin:left;transition:transform .4s cubic-bezier(.23,1,.32,1);z-index:-1;}
.btn-oval:hover::before{transform:scaleX(1);}
.btn-oval:hover{color:#fff;box-shadow:0 8px 28px rgba(0,96,122,.35);transform:translateY(-2px);}
.btn-oval:active{transform:translateY(0);}

/* ====================================================
   RESPONSIVE
==================================================== */
@media(max-width:960px){
  .s-stats{flex-wrap:wrap;}
  .stat-item{max-width:50%;min-width:140px;}
  .valeur-container{border-radius:0 80px 80px 0;padding:40px 5%;gap:24px;}
  .valeur-circle{width:130px;min-width:130px;height:130px;}
  .offre-grid{grid-template-columns:1fr 1fr;}
  .secteurs-grid{grid-template-columns:repeat(2,1fr);}
  .profils-tbl thead th,.profils-tbl tbody td{font-size:.75rem;padding:10px 8px;}
  .portage-inner{flex-direction:column;gap:30px;}
  .temoignage-inner{flex-direction:column;text-align:center;}
  .temoignage-content blockquote{border-left:none;border-top:3px solid var(--teal2);padding:14px 0 0;}
  .cta-top{flex-direction:column;text-align:center;border-radius:20px;width:94%;margin:0 auto;}
  .cta-link-r{text-align:center;}
  .s-laptop{width:96%;height:190px;border-radius:200px 0 0 200px;}
}
@media(max-width:620px){
  .offre-grid{grid-template-columns:1fr;}
  .secteurs-grid{grid-template-columns:repeat(2,1fr);}
  .hero-bg{height:340px;}
  .hero-content-wrapper{width:74%;}
  .s-laptop{height:150px;}
  .stat-item{max-width:100%;min-width:100%;}
  .stat-item::after{display:none;}
}
</style>


<!-- ================================================
     HERO
================================================ -->
<section class="s-hero">
  <div class="hero-content-wrapper">
    <div class="hero-accent"></div>
    <div class="hero-textblock">
      <span class="hero-eyebrow">Carrières ESN</span>
      <h1>Rejoignez un Réseau<br>qui Fait Grandir<br>vos Ambitions.</h1>
      <p>HECHAM CONSULTING vous ouvre les portes des meilleures Entreprises de Services du Numérique en Belgique et en Europe. Nous vous plaçons au cœur de missions stimulantes avec un accompagnement humain et continu.</p>
    </div>
  </div>
  <div class="hero-bg">
    <img src="../assets/images/consulty-laptop.jpg" alt="Carrières ESN HECHAM CONSULTING">
  </div>
</section>


<!-- ================================================
     CHIFFRES CLÉS
================================================ -->
<section class="s-stats">
  <div class="stat-item rv">
    <div class="stat-num">+<span>200</span></div>
    <div class="stat-label">Consultants Placés</div>
  </div>
  <div class="stat-item rv">
    <div class="stat-num"><span>48</span>h</div>
    <div class="stat-label">Délai de Réponse</div>
  </div>
  <div class="stat-item rv">
    <div class="stat-num"><span>95</span>%</div>
    <div class="stat-label">Taux de Satisfaction</div>
  </div>
  <div class="stat-item rv">
    <div class="stat-num">+<span>50</span></div>
    <div class="stat-label">ESN Partenaires</div>
  </div>
</section>


<!-- ================================================
     BANDE VALEUR
================================================ -->
<section class="s-valeur">
  <div class="valeur-container rv-l">
    <div class="valeur-text">
      <h2>Plus qu'un placement :<br>un partenariat de carrière durable.</h2>
      <p>Chez HECHAM CONSULTING, nous ne cherchons pas simplement à vous "caser" dans une mission. Nous construisons avec vous une trajectoire professionnelle cohérente, valorisante et évolutive. Chaque mission est une brique de votre expertise.</p>
    </div>
    <div class="valeur-circle">
      <img src="../assets/images/consulty-meeting.jpg" alt="Carrière ESN HECHAM">
    </div>
  </div>
</section>


<!-- ================================================
     3 PILIERS
================================================ -->
<section class="s-offre">
  <div class="section-heading rv">
    <h2>Ce que nous vous offrons.</h2>
    <p>Trois engagements concrets pour votre évolution professionnelle</p>
  </div>
  <div class="offre-grid">
    <div class="offre-card rv">
      <div class="offre-ico">
        <svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.34C18 2.54 15.6.25 13.5.25c-1.3 0-2.44.64-3.13 1.62L10 3l-.37-.13C8.93 1.89 7.79 1.25 6.5 1.25 4.3 1.25 2 3.54 2 5.66c0 .46.08.9.18 1.34H0v14h24V6h-4zm-9.4 12H4V8h6.6v10zm9.4 0h-7.4V8H20v10z"/></svg>
      </div>
      <div class="offre-box">
        <h4>Accès aux Meilleures ESN</h4>
        <p>Notre réseau ITBELSYS vous connecte aux ESN les plus actives du Benelux et de France, pour des missions longues durées dans les secteurs Finance, Public et Industrie.</p>
      </div>
    </div>
    <div class="offre-card rv">
      <div class="offre-ico">
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.93V17h2v-.07c2.76-.45 4-2.19 4-3.93 0-2-1.5-3-4-3.5-1.7-.34-2-.66-2-1 0-.55.45-1 1.5-1 .9 0 1.39.37 1.45 1h2.1c-.07-1.72-1.32-2.82-3.05-3V5h-2v.5C9.03 5.96 8 7.06 8 8.5c0 1.94 1.5 2.88 4 3.39 1.5.3 2 .71 2 1.11 0 .55-.45 1-1.5 1-1.05 0-1.68-.5-1.75-1.27H8.6c.1 1.81 1.38 2.84 3.4 3.2z"/></svg>
      </div>
      <div class="offre-box">
        <h4>Rémunération Compétitive</h4>
        <p>Nous négocions pour vous les meilleures conditions salariales. Notre modèle de portage transparent vous garantit une rémunération juste et sans surprise avec une RC Pro incluse.</p>
      </div>
    </div>
    <div class="offre-card rv">
      <div class="offre-ico">
        <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
      </div>
      <div class="offre-box">
        <h4>Suivi de Carrière Personnalisé</h4>
        <p>Un consultant dédié vous accompagne tout au long de votre parcours : debriefing de mission, montée en compétences, préparation aux entretiens, plan d'évolution à 12 mois.</p>
      </div>
    </div>
  </div>
</section>


<!-- ================================================
     SECTEURS D'ACTIVITÉ
================================================ -->
<section class="s-secteurs">
  <div class="section-heading rv">
    <h2>Les secteurs où nous plaçons nos Talents.</h2>
    <p>Des missions dans les environnements les plus exigeants et stimulants du marché belge</p>
  </div>
  <div class="secteurs-grid">
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
      </div>
      <h5>Finance &amp; Banque</h5>
      <p>Core banking, conformité, transformation digitale</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
      </div>
      <h5>Secteur Public</h5>
      <p>Administrations, e-gouvernement, interopérabilité</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
      </div>
      <h5>Santé &amp; Pharma</h5>
      <p>Systèmes hospitaliers, HL7, conformité RGPD</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M20 3H4v10c0 2.21 1.79 4 4 4h6c2.21 0 4-1.79 4-4v-3h2c1.11 0 2-.89 2-2V5c0-1.11-.89-2-2-2zm0 5h-2V5h2v3zM4 19h16v2H4z"/></svg>
      </div>
      <h5>Industrie &amp; Manufacturing</h5>
      <p>MES, IoT industriel, automatisation des processus</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
      </div>
      <h5>Cybersécurité</h5>
      <p>SOC, SIEM, audit ISO 27001, pentest</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96z"/></svg>
      </div>
      <h5>Cloud &amp; Infrastructure</h5>
      <p>AWS, Azure, GCP, DevOps, conteneurisation</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
      </div>
      <h5>Développement Logiciel</h5>
      <p>Applications métier, APIs, microservices, Agile</p>
    </div>
    <div class="secteur-card rv">
      <div class="secteur-ico">
        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </div>
      <h5>Data &amp; BI</h5>
      <p>Data engineering, analytics, visualisation, ML</p>
    </div>
  </div>
</section>


<!-- ================================================
     TABLEAU PROFILS
================================================ -->
<section class="s-profils">
  <div class="section-heading rv">
    <h2>Les profils que nos partenaires ESN recherchent.</h2>
    <p>Missions actives et récurrentes dans notre réseau — Bruxelles &amp; Benelux</p>
  </div>
  <div class="profils-tbl-wrap rv">
    <table class="profils-tbl">
      <thead>
        <tr><th>Profil</th><th>Missions Typiques</th><th>Disponibilité</th></tr>
      </thead>
      <tbody>
        <tr>
          <td>Développeur Full-Stack</td>
          <td>Applications web/mobile, microservices, intégration API</td>
          <td><span class="badge badge-open">Missions Ouvertes</span></td>
        </tr>
        <tr>
          <td>Ingénieur DevOps / Cloud</td>
          <td>CI/CD, infrastructure AWS/Azure/GCP, automatisation</td>
          <td><span class="badge badge-open">Missions Ouvertes</span></td>
        </tr>
        <tr>
          <td>Administrateur Systèmes &amp; Réseaux</td>
          <td>Supervision serveurs, VPN, sécurité périmétrique</td>
          <td><span class="badge badge-recurrent">Besoin Récurrent</span></td>
        </tr>
        <tr>
          <td>Ingénieur Cybersécurité</td>
          <td>Audit, pentest, conformité ISO 27001, SOC</td>
          <td><span class="badge badge-open">Missions Ouvertes</span></td>
        </tr>
        <tr>
          <td>Chef de Projet IT / Scrum Master</td>
          <td>Pilotage programme, coordination équipes, reporting COPIL</td>
          <td><span class="badge badge-recurrent">Besoin Récurrent</span></td>
        </tr>
        <tr>
          <td>Data Engineer / Analyst</td>
          <td>Pipelines de données, BI, modélisation, visualisation</td>
          <td><span class="badge badge-open">Missions Ouvertes</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</section>


<!-- ================================================
     ÉTAPES
================================================ -->
<section class="s-process">
  <div class="section-heading rv">
    <h2>Votre parcours chez HECHAM, de A à Z.</h2>
  </div>
  <div class="steps-list">
    <div class="step-row rv">
      <div class="step-num">1</div>
      <div class="step-body">
        <h4>Premier Échange &amp; Qualification</h4>
        <p>Un consultant HECHAM vous contacte pour comprendre vos ambitions, vos compétences clés et le type de mission qui correspond à votre trajectoire. Cet entretien est confidentiel et sans engagement.</p>
      </div>
    </div>
    <div class="step-row rv">
      <div class="step-num">2</div>
      <div class="step-body">
        <h4>Matching &amp; Présentation des Opportunités</h4>
        <p>Nous sélectionnons dans notre réseau ESN les missions qui vous correspondent réellement — en termes de stack technique, de localisation, de durée et de package salarial visé.</p>
      </div>
    </div>
    <div class="step-row rv">
      <div class="step-num">3</div>
      <div class="step-body">
        <h4>Préparation &amp; Négociation</h4>
        <p>Nous vous préparons aux entretiens techniques et nous négocions en votre nom les meilleures conditions contractuelles. Vous n'avez qu'à vous concentrer sur votre performance.</p>
      </div>
    </div>
    <div class="step-row rv">
      <div class="step-num">4</div>
      <div class="step-body">
        <h4>Intégration &amp; Suivi de Mission</h4>
        <p>Une fois en poste, votre consultant HECHAM reste votre interlocuteur privilégié. Check-ins réguliers, gestion administrative et anticipation de la prochaine mission — nous sommes là sur la durée.</p>
      </div>
    </div>
  </div>
</section>


<!-- ================================================
     AVANTAGES PORTAGE SALARIAL
================================================ -->
<section class="s-portage">
  <div class="portage-inner">
    <div class="portage-left rv-l">
      <h2>Le Portage Salarial HECHAM :<br>Liberté et Sécurité réunies.</h2>
      <p>Notre modèle de portage vous permet de travailler en tant que consultant indépendant tout en bénéficiant de la protection sociale d'un salarié. Un cadre clair, transparent et 100% conforme au droit belge (ONSS/SPF).</p>
      <div class="portage-avantages">
        <div class="portage-av-item">
          <div class="av-dot"><svg viewBox="0 0 24 24"><path d="M9 11.93l-3.47-3.47-1.06 1.06L9 14.06l9-9-1.06-1.06z"/></svg></div>
          <p><strong>Protection sociale complète :</strong> Couverture maladie, chômage et retraite identiques à un salarié classique.</p>
        </div>
        <div class="portage-av-item">
          <div class="av-dot"><svg viewBox="0 0 24 24"><path d="M9 11.93l-3.47-3.47-1.06 1.06L9 14.06l9-9-1.06-1.06z"/></svg></div>
          <p><strong>Zéro gestion administrative :</strong> Nous gérons facturation, contrats, déclarations fiscales et sociales à votre place.</p>
        </div>
        <div class="portage-av-item">
          <div class="av-dot"><svg viewBox="0 0 24 24"><path d="M9 11.93l-3.47-3.47-1.06 1.06L9 14.06l9-9-1.06-1.06z"/></svg></div>
          <p><strong>Optimisation du TJM :</strong> Nos experts négocient le meilleur taux journalier en fonction de votre profil et du marché.</p>
        </div>
        <div class="portage-av-item">
          <div class="av-dot"><svg viewBox="0 0 24 24"><path d="M9 11.93l-3.47-3.47-1.06 1.06L9 14.06l9-9-1.06-1.06z"/></svg></div>
          <p><strong>Liberté de mission :</strong> Choisissez vos missions, vos clients et votre rythme de travail en toute autonomie.</p>
        </div>
      </div>
    </div>
    <div class="portage-right rv-r">
      <div class="portage-box">
        <h4>RC Pro Incluse</h4>
        <p>Votre responsabilité civile professionnelle est couverte dès votre première mission dans le cadre ITBELSYS. Vous intervenez chez vos clients en toute sérénité, sans frais supplémentaire.</p>
      </div>
      <div class="portage-box-alt">
        <h4>Cadre Légal ONSS / SPF</h4>
        <p>Tous nos contrats de portage sont rédigés en conformité absolue avec la législation belge. Pas de zones grises, pas de mauvaise surprise. Transparence totale sur les frais de gestion et les modalités de paiement.</p>
      </div>
      <div class="portage-box-alt">
        <h4>Accompagnement Formation</h4>
        <p>Accédez à notre catalogue de formations techniques et certifiantes (AWS, Azure, ISTQB, PMP…) négociées à tarif préférentiel pour les consultants du réseau HECHAM.</p>
      </div>
    </div>
  </div>
</section>


<!-- ================================================
     FAQ
================================================ -->
<section class="s-faq">
  <div class="section-heading rv">
    <h2>Questions fréquentes.</h2>
    <p>Tout ce que vous devez savoir avant de rejoindre le réseau</p>
  </div>
  <div class="faq-list">

    <div class="faq-item rv">
      <div class="faq-question" onclick="toggleFaq(this)">
        <h5>Quelle est la différence entre le portage salarial et le statut de freelance ?</h5>
        <div class="faq-arrow"><svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg></div>
      </div>
      <div class="faq-answer">
        <p>Le portage salarial vous permet de travailler comme indépendant tout en conservant le statut de salarié : cotisations sociales, couverture maladie, chômage et retraite. Contrairement au statut freelance pur, vous n'avez aucune structure juridique à créer ni de comptabilité à gérer. HECHAM s'occupe de tout.</p>
      </div>
    </div>

    <div class="faq-item rv">
      <div class="faq-question" onclick="toggleFaq(this)">
        <h5>Combien de temps faut-il pour trouver une mission via HECHAM ?</h5>
        <div class="faq-arrow"><svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg></div>
      </div>
      <div class="faq-answer">
        <p>Après votre premier entretien de qualification, nous nous engageons à vous présenter des opportunités concrètes sous 48 heures ouvrées. La durée jusqu'à la prise de mission dépend ensuite du processus de recrutement de l'ESN partenaire, généralement entre 1 et 3 semaines.</p>
      </div>
    </div>

    <div class="faq-item rv">
      <div class="faq-question" onclick="toggleFaq(this)">
        <h5>Puis-je travailler à distance ou uniquement sur site à Bruxelles ?</h5>
        <div class="faq-arrow"><svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg></div>
      </div>
      <div class="faq-answer">
        <p>Nous proposons des missions en présentiel, hybrides et full remote selon les besoins de l'ESN cliente. La majorité de nos missions Bruxelles-Benelux sont en mode hybride (2 à 3 jours sur site). Nous tenons compte de vos préférences dès la phase de matching.</p>
      </div>
    </div>

    <div class="faq-item rv">
      <div class="faq-question" onclick="toggleFaq(this)">
        <h5>Les frais de gestion du portage sont-ils transparents ?</h5>
        <div class="faq-arrow"><svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg></div>
      </div>
      <div class="faq-answer">
        <p>Absolument. Nos frais de gestion sont communiqués clairement dès le premier entretien, sans coûts cachés. Vous connaissez exactement votre salaire net avant de signer quoi que ce soit. La RC Pro est incluse sans supplément dans notre modèle standard.</p>
      </div>
    </div>

    <div class="faq-item rv">
      <div class="faq-question" onclick="toggleFaq(this)">
        <h5>Est-ce que HECHAM m'aide à préparer mes entretiens techniques ?</h5>
        <div class="faq-arrow"><svg viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg></div>
      </div>
      <div class="faq-answer">
        <p>Oui, c'est une partie intégrante de notre accompagnement. Avant chaque entretien avec une ESN partenaire, votre consultant HECHAM vous briefera sur la culture de l'entreprise, les attentes techniques spécifiques du poste et les questions typiquement posées. Nous assurons également un debriefing post-entretien.</p>
      </div>
    </div>

  </div>
</section>


<!-- ================================================
     CTA FINAL
================================================ -->
<section class="s-cta">
  <div class="cta-top">
    <div class="cta-circle rv-l">
      <img src="../assets/images/consulty-clipboard.jpg" alt="Rejoindre le réseau HECHAM">
    </div>
    <div class="cta-txt rv">
      <h3>Votre prochaine mission commence par une conversation.</h3>
      <p>Partagez-nous votre profil et vos ambitions. Notre Équipe Talent analyse votre dossier et revient vers vous sous 48h ouvrées avec des opportunités concrètes et ciblées.</p>
       <span class="cta-link-r" onclick="window.location.href='../pages/contact.php'">
        Je souhaite rejoindre le réseau HECHAM
      </span>
    </div>
  </div>
</section>


<script>
/* Scroll reveal */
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

/* FAQ accordéon */
function toggleFaq(el){
  const item = el.closest('.faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
  if(!isOpen) item.classList.add('open');
}
</script>

<?php include '../includes/footer.php'; ?>