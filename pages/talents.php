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

@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(10,166,180,.35);}50%{box-shadow:0 0 0 8px rgba(10,166,180,0);}}

.rv{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv.in{opacity:1;transform:translateY(0);}
.rv-l{opacity:0;transform:translateX(-30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-l.in{opacity:1;transform:translateX(0);}
.rv-r{opacity:0;transform:translateX(30px);transition:opacity .7s cubic-bezier(.23,1,.32,1),transform .7s cubic-bezier(.23,1,.32,1);}
.rv-r.in{opacity:1;transform:translateX(0);}

/* ====================================================
   SECTION 1 — HERO
   Photo 100% pleine largeur en fond
   Bloc teal2 à gauche, arrondi bas-droit uniquement
==================================================== */
.s-hero {
  position: relative;
  width: 100%;
  height: 480px;
  overflow: hidden;
  display: flex;
  align-items: stretch;
}

.hero-bg {
  position: absolute;
  inset: 0;
  z-index: 0;
}

.hero-bg img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  /* PAS de border-radius — photo rectangle 100% normale */
}

.hero-content-wrapper {
  position: relative;
  z-index: 10;
  /* S'adapte au contenu — pas full height */
  align-self: flex-start;
  width: auto;
  max-width: 42%;
}

.hero-textblock {
  background: var(--teal2);
  padding: 40px 44px 50px 8%;
  color: #fff;
  border-radius: 0 0 130px 0;
  display: inline-flex;
  flex-direction: column;
  justify-content: flex-start;
}

.hero-textblock .hero-sub {
  font-size: .82rem;
  font-weight: 700;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: .06em;
  margin-bottom: 6px;
  opacity: .9;
}

.hero-textblock h1 {
  font-size: clamp(15px, 1.8vw, 21px);
  font-weight: 800;
  line-height: 1.3;
  margin-bottom: 16px;
  text-transform: uppercase;
  letter-spacing: .04em;
}

.hero-textblock p {
  font-size: .85rem;
  line-height: 1.7;
  color: rgba(255,255,255,.93);
  margin-bottom: 28px;
}

.hero-btn {
  border: 1.5px solid #fff;
  background: transparent;
  color: #fff;
  padding: 10px 22px;
  border-radius: 30px;
  cursor: pointer;
  font-size: .8rem;
  font-family: 'DM Sans', sans-serif;
  font-weight: 600;
  letter-spacing: .05em;
  transition: all .3s ease;
  align-self: flex-start;
}
.hero-btn:hover { background: #fff; color: var(--teal2); }

/* ====================================================
   SECTION 2 — INTRO
   Photo à droite = cylindre (rectangle + demi-cercle à gauche)
   collé à l'extrémité droite, 30-35% de largeur
   Petit cercle teal2 décoratif en haut
==================================================== */
.s-intro {
  padding: 70px 8% 60px;
  display: flex;
  align-items: center;
  gap: 50px;
  background: #fff;
  margin-bottom: 20px;
}

.intro-text { flex: 1; }

.intro-text h2 {
  font-size: clamp(22px, 2.8vw, 36px);
  font-weight: 800;
  color: var(--teal);
  line-height: 1.25;
  margin-bottom: 20px;
}

.intro-text p {
  font-size: .9rem;
  color: var(--text);
  line-height: 1.75;
  text-align: justify;
}

/* Wrapper photo droite — collée 100% au bord droit */
.intro-img-wrap {
  flex: 0 0 35%;
  max-width: 35%;
  right
  position: relative;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  margin-right: -10%; /* annule le padding droit de .s-intro */
  padding-right: 0;
}

/* Petit cercle teal2 décoratif en haut à gauche */
.intro-img-wrap::before {
  content: '';
  position: absolute;
  top: 0px;
  right : 0;
  left: 10px;
  width: 55px;
  height: 55px;
  background: var(--teal2);
  border-radius: 50%;
  z-index: 2;
}

/* Forme : demi-cercle à gauche, bord droit plat collé au bord de page */
.intro-img-shape {
  position: relative;
  z-index: 1;
  width: 100%;
  height: 320px;
  border-radius: 200px 0 0 200px;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(0,96,122,.15);
}

.intro-img-shape img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
}

/* ====================================================
   SECTION 3 — CATÉGORIES DE TALENTS
==================================================== */
.s-categories {
  background: #fff;
  padding: 20px 8% 60px;
}

.s-categories-inner {
  max-width: 1000px;
  margin: 0 auto;
}

.cat-block { margin-bottom: 64px; }
.cat-block:last-child { margin-bottom: 0; }

.cat-header { margin-bottom: 10px; text-align: center; }

.cat-header h3 {
  font-size: clamp(18px, 2.2vw, 26px);
  font-weight: 800;
  color: var(--teal);
  margin-bottom: 8px;
  line-height: 1.2;
  text-align: center;
}

.cat-header .cat-desc {
  font-size: .86rem;
  color: var(--text);
  line-height: 1.7;
  margin: 0 auto 24px auto;
  max-width: 760px;
  text-align: center;
}

.cat-header .cat-desc strong { color: var(--teal2); font-weight: 700; }

.cat-tbl-wrap { max-width: 860px; margin: 0 auto; }

.cat-tbl {
  width: 100%;
  border-collapse: separate;
  border-spacing: 6px;
  table-layout: fixed;
}

.cat-tbl thead th {
  background: var(--teal2);
  color: #fff;
  padding: 13px 22px;
  font-size: .82rem;
  font-weight: 700;
  text-align: center;
  border-radius: 30px;
}

.cat-tbl th:nth-child(1) { width: 32%; }
.cat-tbl th:nth-child(2) { width: 68%; }

.cat-tbl tbody td {
  padding: 14px 20px;
  font-size: .84rem;
  color: var(--text);
  background: #fff;
  text-align: center;
  vertical-align: middle;
  word-wrap: break-word;
  border: 1.5px solid rgba(10,166,180,.35);
  border-radius: 30px;
  transition: background .2s, box-shadow .2s;
}

.cat-tbl tbody tr { transition: transform .3s ease; }
.cat-tbl tbody tr:hover { transform: translateY(-3px); }
.cat-tbl tbody tr:hover td { background: #f0fbf9; box-shadow: 0 6px 18px rgba(10,166,180,.13); }

.cat-tbl tbody td:first-child {
  font-weight: 700;
  font-size: .8rem;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: var(--teal);
  background: var(--mint);
  border-color: rgba(0,96,122,.2);
}

.cat-tbl tbody tr:hover td:first-child { background: #c4e4df; }

/* ====================================================
   SECTION 4 — PROCESSUS
   Photo carrée normale collée à gauche, 35% de la page
==================================================== */
.s-process {
  background: #fff;
  padding: 60px 0 60px 0;
  display: flex;
  align-items: center;
  gap: 0;
  border-top: 2px solid var(--mint);
  margin-left: -15px;
  overflow: hidden;
}

/* Photo carrée collée à gauche, 35% de la page, PAS de border-radius */
.process-img {
  flex: 0 0 35%;
  max-width: 35%;
  align-self: stretch;
}

.process-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border-radius: 16px; /* coins légèrement arrondis */
}

.process-text {
  flex: 1;
  padding: 50px 8% 50px 6%;
}

.process-text h2 {
  font-size: clamp(15px, 1.8vw, 20px);
  font-weight: 800;
  color: var(--teal);
  line-height: 1.4;
  margin-bottom: 28px;
}

.process-plain-item {
  margin-bottom: 18px;
  padding-bottom: 18px;
  border-bottom: 1px solid rgba(10,166,180,.15);
  font-size: .88rem;
  color: var(--text);
  line-height: 1.75;
  text-align: justify;
  transition: transform .3s ease;
}
.process-plain-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
.process-plain-item:hover { transform: translateX(4px); }
.process-plain-item strong { color: var(--teal); font-weight: 800; }

/* ====================================================
   SECTION 5 — CTA FINAL
   Photo fond plein
   Bloc teal = cylindre (rectangle + demi-cercle à DROITE)
   collé à GAUCHE, ~45% de la page
==================================================== */
.s-cta-final {
  position: relative;
  width: 100%; /* pleine largeur pour que le cadre puisse aller au bord droit */
  height: 280px;
  display: flex;
  align-items: center;
  overflow: visible;
  margin-bottom: 60px;
}

/* Photo : collée à gauche, 80% de la page, demi-cercle à droite */
.cta-final-img {
  position: absolute;
  left: 0;
  top: 0;
  width: 80%;
  height: 100%;
  z-index: 0;
  border-radius: 0 200px 200px 0;
  overflow: hidden;
}

.cta-final-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center left;
}

/* Cadre texte : collé à droite, 30%, indépendant de la photo */
.cta-final-content {
  position: relative;
  z-index: 2;
  width: 45%;
  height: 75%;
  margin-left: auto;
  background: var(--teal);
  border-radius: 200px 0 0 200px;
  padding: 30px 36px 30px 60px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: left;
  margin-top: 15px; /* ← cadre décalé de 15px vers le bas */
}

.cta-final-content h2 {
  font-size: clamp(13px, 1.5vw, 17px);
  font-weight: 800;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: .06em;
  line-height: 1.35;
  margin-bottom: 10px;
}

.cta-final-content p {
  font-size: .82rem;
  color: rgba(255,255,255,.9);
  line-height: 1.7;
  margin-bottom: 12px;
  text-align: center;
}

.cta-final-content .cta-link-r {
  display: block;
  font-size: .82rem;
  font-weight: 600;
  color: rgba(255,255,255,.8);
  font-style: italic;
  cursor: pointer;
  text-align: right;
  transition: letter-spacing .3s, color .3s;
}
.cta-final-content .cta-link-r:hover { letter-spacing: .04em; color: #fff; }

/* ====================================================
   RESPONSIVE
==================================================== */
@media(max-width:960px){
  .s-hero { height: 380px; }
  .hero-content-wrapper { width: 58%; }
  .s-intro { flex-direction: column; gap: 36px; padding: 60px 7% 40px; }
  .intro-img-wrap { flex: 0 0 100%; max-width: 100%; margin-right: 0; }
  .intro-img-shape { height: 260px; border-radius: 140px 0 0 140px; }
  .s-process { flex-direction: column; }
  .process-img { flex: 0 0 100%; max-width: 100%; height: 260px; }
  .s-cta-final { height: auto; min-height: 220px; }
  .cta-final-content { width: 60%; border-radius: 0 120px 120px 0; padding: 28px 50px 28px 6%; }
}
@media(max-width:620px){
  .hero-content-wrapper { width: 80%; }
  .cat-tbl thead th, .cat-tbl tbody td { padding: 10px; font-size: .76rem; }
  .cta-final-content { width: 85%; border-radius: 0 80px 80px 0; padding: 24px 40px 24px 5%; }
}
</style>


<!-- SECTION 1 — HERO (photo 100% pleine, bloc teal2 arrondi bas-droit) -->
<section class="s-hero">
  <div class="hero-bg">
    <img src="../assets/images/talents-hero.jpg" alt="Expert IT au travail">
  </div>
  <div class="hero-content-wrapper">
    <div class="hero-textblock rv-l">
      <p class="hero-sub">Notre Réseau de Talents :</p>
      <h1>Le Partenariat qui fait<br>Grandir vos Équipes.</h1>
      <p>HECHAM CONSULTING met son réseau à votre service. Nous qualifions et déléguons des experts IT, du Praticien de terrain à l'Architecte Stratégique, en assurant une adéquation parfaite entre la compétence et l'humain.</p>
      <button class="hero-btn" onclick="window.location.href='../pages/contact.php'">
        Consulter nos offres et postuler
      </button>
    </div>
  </div>
</section>


<!-- SECTION 2 — INTRO (photo cylindre droite + cercle déco) -->
<section class="s-intro">
  <div class="intro-text rv-l">
    <h2>Du Technicien à l'Ingénieur :<br>L'expertise mesurée pour votre projet.</h2>
    <p>Chez HECHAM CONSULTING, nous allons au-delà des niveaux de classification traditionnels. Nous identifions le rôle exact que notre Talent jouera au sein de votre structure. Notre sourcing est précis : il garantit que la personne déléguée correspond non seulement aux spécifications techniques, mais aussi à la dynamique de votre organisation.</p>
  </div>
  <div class="intro-img-wrap rv-r">
    <div class="intro-img-shape">
      <img src="../assets/images/talents-team.jpg" alt="Experts IT en discussion">
    </div>
  </div>
</section>


<!-- SECTION 3 — CATÉGORIES DE TALENTS -->
<section class="s-categories">
  <div class="s-categories-inner">

    <div class="cat-block rv">
      <div class="cat-header">
        <h3>Technicien : Le Garant de la Continuité de Service.</h3>
        <p class="cat-desc">
          <strong>Rôle &amp; Impact :</strong> Ces professionnels sont la fondation de votre infrastructure. Leur mission est la stabilité, la réactivité et la gestion proactive des incidents pour assurer le bon fonctionnement de l'expérience utilisateur.
        </p>
      </div>
      <div class="cat-tbl-wrap">
        <table class="cat-tbl">
          <thead><tr><th>Rôles Clés</th><th>Leur Mission (Chez vous)</th></tr></thead>
          <tbody>
            <tr>
              <td>Technicien Support<br>/ Helpdesk</td>
              <td>Assurer le premier niveau d'assistance, la gestion des tickets et la satisfaction utilisateur.</td>
            </tr>
            <tr>
              <td>Technicien Systèmes<br>et Réseaux</td>
              <td>Maintenir la bonne santé des serveurs, des postes de travail et du réseau local.</td>
            </tr>
            <tr>
              <td>Technicien Maintenance<br>/ Déploiement</td>
              <td>Gérer les mises à jour, le déploiement de matériel et la logistique technique.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cat-block rv">
      <div class="cat-header">
        <h3>Administrateur : L'Optimisation et la Sécurisation de vos Systèmes.</h3>
        <p class="cat-desc">
          <strong>Rôle &amp; Impact :</strong> Profils expérimentés et autonomes. Leur mission est l'optimisation, la configuration avancée et la sécurisation des plateformes critiques (serveurs, bases de données, environnements Cloud).
        </p>
      </div>
      <div class="cat-tbl-wrap">
        <table class="cat-tbl">
          <thead><tr><th>Rôles Clés</th><th>Leur Mission (Chez vous)</th></tr></thead>
          <tbody>
            <tr>
              <td>Administrateur Systèmes,<br>Réseaux ou Cloud</td>
              <td>Gérer l'environnement virtualisé et garantir la disponibilité des services (IaaS/PaaS).</td>
            </tr>
            <tr>
              <td>Administrateur Bases<br>de Données (DBA)</td>
              <td>Optimiser les requêtes, gérer les accès et assurer la résilience des données.</td>
            </tr>
            <tr>
              <td>Développeur Applicatif<br>/ Full-Stack</td>
              <td>Contribuer activement au développement, à l'intégration et à la maintenance des applications.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cat-block rv">
      <div class="cat-header">
        <h3>Ingénieur / Expert : La Co-Construction de votre Futur IT.</h3>
        <p class="cat-desc">
          <strong>Rôle &amp; Impact :</strong> Ces experts sont vos partenaires stratégiques. Leur mission est la conception, la sécurisation, le pilotage et la mise en œuvre des solutions complexes qui définissent votre avenir numérique.
        </p>
      </div>
      <div class="cat-tbl-wrap">
        <table class="cat-tbl">
          <thead><tr><th>Rôles Clés</th><th>Leur Mission (Chez vous)</th></tr></thead>
          <tbody>
            <tr>
              <td>Ingénieur Systèmes,<br>Cloud ou DevOps</td>
              <td>Concevoir des architectures résilientes et automatiser l'intégralité de la chaîne de déploiement.</td>
            </tr>
            <tr>
              <td>Ingénieur Cybersécurité<br>/ Architecte SI</td>
              <td>Définir la stratégie de sécurité, effectuer des audits et garantir la conformité réglementaire.</td>
            </tr>
            <tr>
              <td>Chef de Projet IT<br>/ Consultant Stratégique</td>
              <td>Gérer la complexité des grands programmes, assurer le lien entre le métier et la technique.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>


<!-- SECTION 4 — PROCESSUS (photo carrée collée à gauche 35%) -->
<section class="s-process">
  <div class="process-img rv-l">
    <img src="../assets/images/reseau-laptop.jpg" alt="Processus de sourcing IT">
  </div>
  <div class="process-text rv-r">
    <h2>Notre processus de sourcing pour le réseau HECHAM repose sur un triple contrôle :</h2>
    <div class="process-plain-item">
      <strong>Technique :</strong> Validation des Hard Skills et des certifications par nos propres Ingénieurs.
    </div>
    <div class="process-plain-item">
      <strong>Expérience :</strong> Traçabilité et vérification des missions antérieures (cadre ITBELSYS).
    </div>
    <div class="process-plain-item">
      <strong>Culturel :</strong> Évaluation des Soft Skills pour garantir une intégration fluide et une collaboration fructueuse au sein de vos équipes.
    </div>
  </div>
</section>


<!-- SECTION 5 — CTA FINAL (cylindre collé à gauche, demi-cercle à droite) -->
<section class="s-cta-final">
  <div class="cta-final-img">
    <img src="../assets/images/reseau-cta.jpg" alt="Trouvez le talent IT idéal">
  </div>
  <div class="cta-final-content rv-l">
    <h2>Trouvez le Talent qui correspond<br>à la Culture de votre Équipe.</h2>
    <p>Votre besoin est unique. Échangez avec notre Équipe Talent pour une analyse précise et la présentation de profils ciblés.</p>
    <span class="cta-link-r" onclick="window.location.href='../pages/contact.php'">
      Décrivez-nous le rôle que vous recherchez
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