<?php include '../includes/header.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

<style>
/* ===========================================
   RESET & VARIABLES
=========================================== */
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'DM Sans',sans-serif;color:#1a2e3b;background:#fff;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}

:root{
  --teal:    #00607A;
  --teal2:   #0aa6b4;
  --mint:    #E8F6F3;
  --indigo:  #3F4494;
  --text:    #2c3e50;
  --muted:   #6b8a92;
  --r20:     20px;
  --r36:     36px;
}

/* ===========================================
   KEYFRAMES
=========================================== */
@keyframes fadeUp{from{opacity:0;transform:translateY(32px);}to{opacity:1;transform:translateY(0);}}
@keyframes slideLeft{from{opacity:0;transform:translateX(-60px);}to{opacity:1;transform:translateX(0);}}
@keyframes slideRight{from{opacity:0;transform:translateX(60px);}to{opacity:1;transform:translateX(0);}}
@keyframes shimmer{0%{transform:translateX(-100%) rotate(45deg);}100%{transform:translateX(200%) rotate(45deg);}}
@keyframes pulse{0%,100%{transform:scale(1);opacity:.8;}50%{transform:scale(1.2);opacity:0;}}
@keyframes floatY{0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);}}
@keyframes lineGrow{from{width:0;}to{width:70px;}}
@keyframes lineGrowCenter{from{width:0;}to{width:90px;}}
@keyframes popIn{from{opacity:0;transform:scale(.85) translateY(20px);}to{opacity:1;transform:scale(1) translateY(0);}}

/* ===========================================
   SCROLL REVEAL
=========================================== */
.rv{opacity:0;transform:translateY(36px);transition:opacity .75s cubic-bezier(.23,1,.32,1),transform .75s cubic-bezier(.23,1,.32,1);}
.rv.in{opacity:1;transform:translateY(0);}
.rv-l{opacity:0;transform:translateX(-44px);transition:opacity .75s cubic-bezier(.23,1,.32,1),transform .75s cubic-bezier(.23,1,.32,1);}
.rv-l.in{opacity:1;transform:translateX(0);}
.rv-r{opacity:0;transform:translateX(44px);transition:opacity .75s cubic-bezier(.23,1,.32,1),transform .75s cubic-bezier(.23,1,.32,1);}
.rv-r.in{opacity:1;transform:translateX(0);}

/* ===========================================
   HERO
=========================================== */
.hero{
  position:relative;
  min-height:620px;
  background:#fff;
  display:flex;align-items:stretch;
  overflow:visible;
}

.hero-photo{
  position:absolute;right:0;top:0;bottom:0;width:52%;z-index:1;
  background:#e8f4f7;
}
.hero-photo img{
  width:100%;height:100%;object-fit:cover;object-position:center;
  display:block;
}

.hero-wave{
  position:absolute;right:44%;top:0;bottom:0;width:260px;
  z-index:2;background:#fff;
  clip-path:ellipse(100% 100% at 0% 50%);
}

.hero-content{
  position:relative;z-index:3;
  width:52%;padding:90px 48px 140px 10%;
  background:#fff;
  display:flex;flex-direction:column;justify-content:center;gap:26px;
  animation:slideLeft .9s cubic-bezier(.23,1,.32,1) both;
}

/* ---- TITRE HERO : 2 lignes ---- */
.hero-content h1{
  font-size:clamp(22px,2.6vw,38px);
  color:var(--teal);font-weight:800;
  line-height:1.15;text-transform:uppercase;letter-spacing:.4px;
  animation:fadeUp .8s .15s ease both;opacity:0;
}
/* Sous-ligne stylisée Simple · Sécurisé · Accompagné */
.hero-content h1 .hero-tagline{
  display:block;
  font-size:clamp(13px,1.4vw,20px);
  font-weight:600;
  color:var(--teal2);
  letter-spacing:2.5px;
  text-transform:uppercase;
  margin-top:16px;
  opacity:.95;
}

.hero-content p{
  font-size:1.08rem;color:var(--text);line-height:1.85;max-width:440px;
  animation:fadeUp .8s .3s ease both;opacity:0;
}
.hero-cta{
  animation:fadeUp .8s .45s ease both;opacity:0;align-self:flex-start;
  display:inline-flex;align-items:center;gap:10px;
  background:var(--teal);color:#fff;
  padding:18px 42px;border:none;border-radius:10px;
  font-size:1.05rem;font-weight:700;font-family:'DM Sans',sans-serif;
  cursor:pointer;position:relative;overflow:hidden;
  transition:all .4s cubic-bezier(.34,1.56,.64,1);
}
.hero-cta::before{
  content:'';position:absolute;top:50%;left:50%;width:0;height:0;
  border-radius:50%;background:rgba(255,255,255,.2);
  transform:translate(-50%,-50%);transition:width .6s,height .6s;
}
.hero-cta:hover::before{width:400px;height:300px;}
.hero-cta:hover{background:#004d62;transform:translateY(-4px) scale(1.04);box-shadow:0 14px 36px rgba(0,96,122,.35);}

.hero-badge{
  position:absolute;bottom:-58px;left:calc(52% - 58px);
  z-index:10;width:116px;height:116px;border-radius:50%;
  background:var(--teal);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  box-shadow:0 10px 36px rgba(0,96,122,.4);
  animation:fadeUp .8s .6s ease both;opacity:0;
  transition:transform .4s cubic-bezier(.34,1.56,.64,1),box-shadow .4s;
}
.hero-badge::before{
  content:'';position:absolute;top:-7px;left:-7px;right:-7px;bottom:-7px;
  border-radius:50%;border:2.5px solid rgba(10,166,180,.4);
  animation:pulse 2.8s ease-in-out infinite;
}
.hero-badge:hover{transform:scale(1.1) rotate(6deg);box-shadow:0 16px 44px rgba(0,96,122,.5);}
.badge-icon{
  font-size:1.8rem;font-weight:900;color:#fff;
  font-family:'DM Serif Display',serif;line-height:1;letter-spacing:-1px;
}
.badge-label{
  font-size:.43rem;color:rgba(255,255,255,.9);font-weight:700;
  letter-spacing:.9px;text-transform:uppercase;text-align:center;
  margin-top:4px;line-height:1.4;
}

/* ===========================================
   AGILITE
=========================================== */
.agilite{background:#fff;padding:140px 9% 100px;}
.agilite-inner{max-width:900px;margin:0 auto;}
.agilite-inner .sec-title{
  font-size:clamp(28px,3.5vw,46px);
  color:var(--teal);font-weight:800;line-height:1.15;
  margin-bottom:10px;
  position:relative;display:inline-block;padding-bottom:16px;
}
.agilite-inner .sec-title::after{
  content:'';position:absolute;bottom:0;left:0;
  height:5px;border-radius:3px;
  background:linear-gradient(90deg,var(--teal2),var(--teal));
  animation:lineGrow 1s ease .3s both;
}
.agilite-desc{
  font-size:1.1rem;color:var(--text);line-height:1.9;
  margin-bottom:52px;max-width:780px;
}
.agilite-sub{
  font-size:clamp(22px,3vw,34px);color:var(--teal);font-weight:700;
  margin-bottom:28px;
  position:relative;display:inline-block;padding-bottom:12px;
}
.agilite-sub::after{
  content:'';position:absolute;bottom:0;left:0;
  width:50px;height:4px;border-radius:2px;
  background:linear-gradient(90deg,var(--teal2),var(--teal));
}

.promise{
  display:flex;align-items:center;
  margin-bottom:20px;
  background:var(--mint);
  border-radius:0 60px 60px 0;
  overflow:hidden;
  transition:transform .4s cubic-bezier(.34,1.56,.64,1),box-shadow .4s;
  position:relative;cursor:default;
  min-height:96px;
}
.promise::before{
  content:'';position:absolute;top:0;left:0;width:100%;height:100%;
  background:linear-gradient(90deg,transparent 0%,rgba(255,255,255,.25) 50%,transparent 100%);
  transform:translateX(-100%);transition:transform .01s;
  pointer-events:none;
}
.promise:hover::before{transform:translateX(0);animation:shimmer .8s ease;}
.promise:hover{transform:translateX(10px);box-shadow:0 10px 32px rgba(0,96,122,.15);}
.promise-ico{
  width:100px;min-width:100px;height:96px;
  display:flex;align-items:center;justify-content:center;
  background:var(--mint);
  transition:transform .4s cubic-bezier(.34,1.56,.64,1);
}
.promise:hover .promise-ico{transform:scale(1.12) rotate(-6deg);}
.promise-ico svg{width:52px;height:52px;}
.promise-body{padding:20px 36px 20px 12px;flex:1;}
.promise-body h4{
  font-size:1rem;font-weight:800;color:var(--indigo);
  text-transform:uppercase;letter-spacing:.7px;margin-bottom:6px;
}
.promise-body p{font-size:.95rem;color:var(--text);line-height:1.65;}

/* ===========================================
   ENGAGEMENT
=========================================== */
.engagement{background:#f4fbfa;padding:100px 9%;}
.engagement-hd{text-align:center;margin-bottom:60px;}
.engagement-hd .sec-title{
  font-size:clamp(26px,3.2vw,42px);
  color:var(--teal);font-weight:800;line-height:1.2;
  display:inline-block;position:relative;padding-bottom:16px;
}
.engagement-hd .sec-title::after{
  content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);
  height:5px;border-radius:3px;
  background:linear-gradient(90deg,var(--teal2),var(--teal));
  animation:lineGrowCenter 1s ease .3s both;
}
.engagement-hd .eng-sub{
  margin-top:18px;font-size:1.2rem;color:var(--teal);font-weight:600;
}
.eng-grid-3{
  display:grid;grid-template-columns:repeat(3,1fr);gap:28px;
  max-width:1100px;margin:0 auto 28px;
}
.eng-grid-2{
  display:grid;grid-template-columns:repeat(2,1fr);gap:28px;
  max-width:73%;margin:0 auto;
}
.eng-card{transition:transform .45s cubic-bezier(.34,1.56,.64,1);}
.eng-card:hover{transform:translateY(-10px) scale(1.02);}
.eng-card-lbl{
  font-size:.9rem;font-weight:800;color:var(--teal);
  text-transform:uppercase;letter-spacing:.7px;
  margin-bottom:14px;padding:0 4px;
}
.eng-card-body{
  background:var(--mint);border-radius:var(--r20);
  padding:28px 28px;position:relative;overflow:hidden;
  transition:background .3s,box-shadow .3s;
}
.eng-card-body::before{
  content:'';position:absolute;top:0;left:0;width:100%;height:100%;
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);
  transform:translateX(-100%);pointer-events:none;
}
.eng-card:hover .eng-card-body::before{animation:shimmer .9s ease;}
.eng-card:hover .eng-card-body{background:#c9e8e2;box-shadow:0 8px 24px rgba(0,96,122,.13);}
.eng-card-guar{
  font-size:.82rem;font-weight:700;color:var(--teal);
  margin-bottom:12px;
}
.eng-card-body p{font-size:.9rem;color:var(--text);line-height:1.75;}

/* ===========================================
   SIMULATION
=========================================== */
.simulation{background:#fff;padding:100px 9%;}
.sim-hd{text-align:center;margin-bottom:48px;}
.sim-hd .sec-title{
  font-size:clamp(26px,3.2vw,42px);
  color:var(--teal);font-weight:800;
  display:inline-block;position:relative;padding-bottom:16px;
}
.sim-hd .sec-title::after{
  content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);
  height:5px;border-radius:3px;
  background:linear-gradient(90deg,var(--teal2),var(--teal));
  animation:lineGrowCenter 1s ease .3s both;
}
.sim-hd p{font-size:1.05rem;color:var(--text);line-height:1.8;max-width:700px;margin:18px auto 0;}

.sim-tbl-wrap{
  max-width:860px;margin:0 auto 16px;
  border-radius:18px;overflow:hidden;
  border:2px solid #c8e4ea;
  box-shadow:0 6px 28px rgba(0,96,122,.08);
}
.sim-tbl{width:100%;border-collapse:collapse;}
.sim-tbl th{
  padding:18px 22px;font-size:.9rem;font-weight:700;
  color:var(--teal);background:#e8f8fa;text-align:center;
  border-bottom:2px solid #c8e4ea;
}
.sim-tbl td{
  padding:16px 22px;font-size:.95rem;text-align:center;
  color:var(--text);background:#fff;border-bottom:1px solid #e4f2f5;
  transition:background .2s;
}
.sim-tbl tbody tr:last-child td{border-bottom:none;}
.sim-tbl tbody tr:hover td{background:#f2fbfc;}
.sim-note{
  text-align:center;font-size:.83rem;color:var(--muted);
  margin:14px auto 40px;max-width:720px;font-style:italic;
}

.sim-cta{
  max-width:700px;margin:0 auto;
  background:linear-gradient(135deg,var(--teal2),var(--teal));
  border-radius:70px;display:flex;align-items:center;
  overflow:hidden;cursor:pointer;
  transition:all .45s cubic-bezier(.34,1.56,.64,1);
  box-shadow:0 10px 36px rgba(10,166,180,.4);
  position:relative;
}
.sim-cta::before{
  content:'';position:absolute;top:50%;left:50%;width:0;height:0;
  border-radius:50%;background:rgba(255,255,255,.18);
  transform:translate(-50%,-50%);transition:width .7s,height .7s;
}
.sim-cta:hover::before{width:600px;height:200px;}
.sim-cta:hover{transform:translateY(-5px) scale(1.02);box-shadow:0 20px 48px rgba(0,96,122,.45);}
.sim-cta-ico{
  width:90px;height:90px;min-width:90px;
  background:rgba(255,255,255,.2);border-radius:50%;margin:9px;
  display:flex;align-items:center;justify-content:center;
  transition:transform .4s cubic-bezier(.34,1.56,.64,1),background .3s;z-index:1;
}
.sim-cta:hover .sim-cta-ico{transform:rotate(15deg) scale(1.12);background:rgba(255,255,255,.3);}
.sim-cta-ico svg{width:42px;height:42px;fill:#fff;}
.sim-cta-txt{font-size:1.25rem;font-weight:700;color:#fff;padding:0 32px;letter-spacing:.2px;z-index:1;}

/* ===========================================
   MODAL POPUP SIMULATION
=========================================== */
.modal-overlay{
  display:none;position:fixed;inset:0;z-index:9999;
  background:rgba(0,30,42,.65);backdrop-filter:blur(8px);
  align-items:center;justify-content:center;padding:20px;
}
.modal-overlay.open{display:flex;animation:fadeIn .3s ease;}
@keyframes fadeIn{from{opacity:0;}to{opacity:1;}}

.modal-box{
  background:#fff;border-radius:28px;
  width:100%;max-width:780px;max-height:90vh;overflow-y:auto;
  box-shadow:0 32px 80px rgba(0,30,42,.35);
  animation:popIn .4s cubic-bezier(.34,1.56,.64,1);
  position:relative;
}

.modal-head{
  background:linear-gradient(135deg,var(--teal2),var(--teal));
  border-radius:28px 28px 0 0;
  padding:36px 44px 32px;
  position:relative;overflow:hidden;
}
.modal-head::before{
  content:'';position:absolute;top:-40%;left:-20%;width:200%;height:200%;
  background:linear-gradient(45deg,transparent 30%,rgba(255,255,255,.08) 50%,transparent 70%);
  animation:shimmer 3s linear infinite;
}
.modal-head h2{
  font-size:1.7rem;font-weight:800;color:#fff;
  margin-bottom:6px;position:relative;z-index:1;
}
.modal-head p{
  font-size:.95rem;color:rgba(255,255,255,.85);
  position:relative;z-index:1;
}
.modal-close{
  position:absolute;top:18px;right:20px;z-index:2;
  width:38px;height:38px;border-radius:50%;border:none;
  background:rgba(255,255,255,.2);color:#fff;
  font-size:1.3rem;cursor:pointer;display:flex;align-items:center;justify-content:center;
  transition:all .3s;
}
.modal-close:hover{background:rgba(255,255,255,.35);transform:rotate(90deg);}

.modal-body{padding:40px 44px 44px;}
.modal-inputs{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:28px;}
.m-inp-group{display:flex;flex-direction:column;gap:9px;}
.m-inp-group label{font-size:.88rem;font-weight:700;color:var(--teal);}
.m-inp-group input{
  padding:16px 22px;border-radius:14px;
  border:2px solid rgba(0,96,122,.18);
  font-size:1.1rem;transition:all .25s;outline:none;
  background:#f7fdfe;font-family:'DM Sans',sans-serif;
  font-weight:500;
}
.m-inp-group input:focus{border-color:var(--teal);background:#fff;box-shadow:0 0 0 4px rgba(0,96,122,.1);}

.slider-row{margin-bottom:28px;}
.slider-row label{font-size:.88rem;font-weight:700;color:var(--teal);display:block;margin-bottom:12px;}
input[type=range]{
  width:100%;height:8px;border-radius:8px;
  -webkit-appearance:none;appearance:none;
  background:linear-gradient(90deg,var(--teal2) 0%,var(--teal) 100%);
  outline:none;cursor:pointer;transition:opacity .2s;
}
input[type=range]::-webkit-slider-thumb{
  -webkit-appearance:none;appearance:none;
  width:24px;height:24px;border-radius:50%;
  background:#fff;border:3px solid var(--teal);
  box-shadow:0 2px 8px rgba(0,96,122,.3);cursor:pointer;
  transition:transform .2s;
}
input[type=range]::-webkit-slider-thumb:hover{transform:scale(1.2);}
.slider-val{
  text-align:center;font-size:1.4rem;font-weight:800;
  color:var(--teal);margin-top:8px;
}

.btn-calc-modal{
  width:100%;padding:18px;border:none;border-radius:14px;
  background:linear-gradient(135deg,var(--teal2),var(--teal));color:#fff;
  font-size:1.1rem;font-weight:700;cursor:pointer;
  font-family:'DM Sans',sans-serif;
  transition:all .4s cubic-bezier(.34,1.56,.64,1);
  position:relative;overflow:hidden;
  box-shadow:0 6px 22px rgba(0,96,122,.3);
}
.btn-calc-modal::before{
  content:'';position:absolute;top:50%;left:50%;width:0;height:0;
  border-radius:50%;background:rgba(255,255,255,.15);
  transform:translate(-50%,-50%);transition:width .5s,height .5s;
}
.btn-calc-modal:hover::before{width:500px;height:200px;}
.btn-calc-modal:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(0,96,122,.4);}

.modal-result{
  display:none;margin-top:28px;
  border-radius:20px;overflow:hidden;
}
.modal-result.visible{display:block;animation:fadeUp .5s cubic-bezier(.23,1,.32,1);}

.res-head{
  background:linear-gradient(135deg,var(--teal),#0c7d8f);
  padding:20px 28px;color:#fff;
  font-size:.78rem;text-transform:uppercase;letter-spacing:1.2px;font-weight:700;
}
.res-cards{
  display:grid;grid-template-columns:repeat(3,1fr);
  background:linear-gradient(135deg,var(--teal),#0c7d8f);
  gap:3px;padding:0 3px 3px;
}
.res-card{background:#fff;padding:22px 18px;text-align:center;}
.res-card:first-child{border-radius:0 0 0 18px;}
.res-card:last-child{border-radius:0 0 18px 0;}
.res-card .rc-lbl{
  font-size:.72rem;text-transform:uppercase;letter-spacing:.9px;
  color:var(--muted);margin-bottom:10px;font-weight:600;
}
.res-card .rc-val{font-size:1.4rem;font-weight:800;color:var(--teal);}
.res-card .rc-val.accent{color:var(--teal2);font-size:1.65rem;}

.modal-footnote{
  font-size:.78rem;color:var(--muted);font-style:italic;
  text-align:center;margin-top:16px;
}
.modal-actions{display:flex;gap:14px;margin-top:20px;flex-wrap:wrap;}
.btn-pdf{
  flex:1;padding:15px 24px;border:none;border-radius:12px;
  background:var(--teal);color:#fff;
  font-size:.95rem;font-weight:700;cursor:pointer;
  font-family:'DM Sans',sans-serif;
  display:flex;align-items:center;justify-content:center;gap:8px;
  transition:all .35s cubic-bezier(.34,1.56,.64,1);
}
.btn-pdf:hover{background:#004d62;transform:translateY(-2px);box-shadow:0 8px 22px rgba(0,96,122,.3);}
.btn-reset{
  padding:15px 24px;border:2px solid #c8e0e7;border-radius:12px;
  background:#fff;color:var(--muted);
  font-size:.95rem;font-weight:600;cursor:pointer;
  font-family:'DM Sans',sans-serif;
  transition:all .3s;
}
.btn-reset:hover{border-color:var(--teal);color:var(--teal);}

/* ===========================================
   FAQ
=========================================== */
.faq{background:#f4fbfa;padding:100px 9%;}
.faq-hd{text-align:center;margin-bottom:60px;}
.faq-hd .sec-title{
  font-size:clamp(26px,3.2vw,42px);
  color:var(--teal);font-weight:800;
  display:inline-block;position:relative;padding-bottom:16px;
}
.faq-hd .sec-title::after{
  content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);
  height:5px;border-radius:3px;
  background:linear-gradient(90deg,var(--teal2),var(--teal));
  animation:lineGrowCenter 1s ease .3s both;
}
.faq-inner{
  display:flex;gap:72px;align-items:flex-start;
  max-width:1000px;margin:0 auto;
}
.faq-illus{min-width:150px;display:flex;flex-direction:column;align-items:center;padding-top:10px;}
.faq-bubbles{position:relative;width:120px;height:120px;}
.bbl{
  position:absolute;display:flex;align-items:center;justify-content:center;
  font-weight:800;
}
.bbl-main{
  width:80px;height:80px;background:var(--teal);color:#fff;
  border-radius:14px 14px 14px 0;font-size:1.2rem;
  top:22px;left:18px;z-index:2;
  animation:floatY 3s ease-in-out infinite;
}
.bbl-y{width:38px;height:34px;background:#f5c842;top:4px;right:0;border-radius:8px 8px 8px 0;animation:floatY 3.6s ease-in-out infinite reverse;}
.bbl-g{width:30px;height:28px;background:#4CAF50;top:0;left:4px;border-radius:8px 8px 8px 0;animation:floatY 4.1s ease-in-out infinite;}
.bbl-r{width:30px;height:28px;background:#E53935;bottom:0;right:8px;border-radius:8px 8px 0 8px;animation:floatY 2.9s ease-in-out infinite reverse;}
.bbl-b{width:26px;height:24px;background:#1E88E5;bottom:8px;left:0;border-radius:8px 8px 0 8px;animation:floatY 3.3s ease-in-out infinite;}

.faq-list{flex:1;}
.faq-item{margin-bottom:14px;}
.faq-q{
  background:#dceaee;border-radius:60px;
  padding:16px 26px;font-size:.97rem;font-weight:600;color:var(--text);
  cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:14px;
  transition:background .25s,transform .4s cubic-bezier(.34,1.56,.64,1),box-shadow .25s;
  user-select:none;
}
.faq-q:hover{background:#c2d8e0;transform:translateX(8px);box-shadow:0 6px 20px rgba(0,96,122,.12);}
.faq-q svg{min-width:20px;transition:transform .35s cubic-bezier(.34,1.56,.64,1);fill:var(--teal);}
.faq-item.open .faq-q{background:#b6d2db;}
.faq-item.open .faq-q svg{transform:rotate(45deg);}
.faq-a{
  max-height:0;overflow:hidden;
  transition:max-height .4s ease,padding .3s;
  padding:0 26px;font-size:.93rem;color:var(--text);line-height:1.8;background:#fff;
}
.faq-item.open .faq-a{max-height:200px;padding:16px 26px 8px;}

/* ===========================================
   RESPONSIVE
=========================================== */
@media(max-width:960px){
  .hero-content{width:100%;padding:70px 7% 120px;}
  .hero-photo,.hero-wave,.hero::before,.hero::after{display:none;}
  .hero-badge{left:50%;transform:translateX(-50%);}
  .agilite{padding:120px 7% 80px;}
  .eng-grid-3{grid-template-columns:1fr 1fr;}
  .eng-grid-2{max-width:100%;grid-template-columns:1fr 1fr;}
  .faq-inner{flex-direction:column;gap:36px;}
  .faq-illus{flex-direction:row;gap:22px;}
  .sim-inputs{grid-template-columns:1fr;}
  .res-grid{grid-template-columns:1fr;}
}
@media(max-width:620px){
  .eng-grid-3,.eng-grid-2{grid-template-columns:1fr;max-width:100%;}
  .sim-tbl th,.sim-tbl td{padding:12px 14px;font-size:.82rem;}
  .sim-cta-txt{font-size:1rem;}
  .sim-form{padding:36px 28px;}
  .hero-content h1 .hero-tagline{letter-spacing:1.5px;}
}
</style>


<!-- ======================================================
     HERO
======================================================= -->
<section class="hero" id="accueil">

  <div class="hero-photo rv-r">
    <img src="../assets/images/portagesalarial.jpg" alt="Portage Salarial HECHAM CONSULTING Bruxelles">
  </div>
  <div class="hero-wave"></div>

  <div class="hero-content">
    <h1>
      Devenez le Talent<br>que vous Voulez Être
      <span class="hero-tagline">Simple &nbsp;·&nbsp; Sécurisé &nbsp;·&nbsp; Accompagné</span>
    </h1>
    <p>HECHAM CONSULTING vous offre un Portage Salarial IT transparent à Bruxelles. Bénéficiez du statut salarié complet et de la force du groupe ITBELSYS, avec une commission de gestion unique de <strong>8%</strong>.</p>
    <button class="hero-cta" onclick="document.getElementById('simulation').scrollIntoView({behavior:'smooth'})">
      Planifier un échange pour ma simulation
    </button>
  </div>

  <div class="hero-badge">
    <div class="badge-icon">HiT</div>
    <div class="badge-label">HECHAM<br>CONSULTING</div>
  </div>

</section>


<!-- ======================================================
     AGILITE
======================================================= -->
<section class="agilite">
  <div class="agilite-inner">

    <div class="rv">
      <h2 class="sec-title">L'Agilité de l'Indépendance sans les Contraintes Administratives.</h2>
      <p class="agilite-desc">Le Portage Salarial est bien plus qu'une simple gestion de paie. C'est un partenariat de confiance qui vous permet de vous concentrer sur votre expertise IT. Chez HECHAM CONSULTING, nous prenons en charge la complexité administrative pour que vous puissiez vous dédier entièrement à vos missions.</p>
    </div>

    <div class="rv">
      <h3 class="agilite-sub">Notre Promesse de Simplicité</h3>
    </div>

    <div class="promise rv">
      <div class="promise-ico">
        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="22" cy="16" r="5" stroke="#00607A" stroke-width="2" fill="none"/>
          <line x1="22" y1="8" x2="22" y2="11" stroke="#00607A" stroke-width="2"/>
          <line x1="22" y1="21" x2="22" y2="24" stroke="#00607A" stroke-width="2"/>
          <line x1="14" y1="16" x2="17" y2="16" stroke="#00607A" stroke-width="2"/>
          <line x1="27" y1="16" x2="30" y2="16" stroke="#00607A" stroke-width="2"/>
          <line x1="16.5" y1="10.5" x2="18.7" y2="12.7" stroke="#00607A" stroke-width="2"/>
          <line x1="25.3" y1="19.3" x2="27.5" y2="21.5" stroke="#00607A" stroke-width="2"/>
          <line x1="27.5" y1="10.5" x2="25.3" y2="12.7" stroke="#00607A" stroke-width="2"/>
          <line x1="18.7" y1="19.3" x2="16.5" y2="21.5" stroke="#00607A" stroke-width="2"/>
          <line x1="22" y1="24" x2="22" y2="30" stroke="#00607A" stroke-width="1.5"/>
          <line x1="16" y1="30" x2="28" y2="30" stroke="#00607A" stroke-width="1.5"/>
          <circle cx="16" cy="30" r="2" fill="#00607A"/>
          <circle cx="28" cy="30" r="2" fill="#00607A"/>
          <path d="M10 38 Q10 34 14 34 L30 34 Q34 34 34 38 L34 42 Q30 44 22 44 Q14 44 10 42 Z" stroke="#00607A" stroke-width="1.5" fill="none"/>
        </svg>
      </div>
      <div class="promise-body">
        <h4>Vous gérez vos missions</h4>
        <p>Vous trouvez et négociez vos contrats avec vos clients en toute autonomie.</p>
      </div>
    </div>

    <div class="promise rv">
      <div class="promise-ico">
        <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
          <rect x="4" y="8" width="10" height="32" rx="3" fill="#0aa6b4"/>
          <rect x="17" y="8" width="27" height="8" rx="3" fill="#0aa6b4"/>
          <rect x="26" y="16" width="8" height="24" rx="3" fill="#0aa6b4"/>
        </svg>
      </div>
      <div class="promise-body">
        <h4>Nous gérons le reste</h4>
        <p>De la facturation à l'ONSS, en passant par votre fiche de paie et votre déclaration de TVA.</p>
      </div>
    </div>

    <div class="promise rv">
      <div class="promise-ico">
        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M24 6 L8 13 L8 24 C8 33 16 41 24 44 C32 41 40 33 40 24 L40 13 Z" stroke="#00607A" stroke-width="2" fill="none"/>
          <path d="M17 24 L22 29 L31 19" stroke="#0aa6b4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="promise-body">
        <h4>Protection totale</h4>
        <p>Chômage, retraite, couverture maladie — tous les droits du salarié belge.</p>
      </div>
    </div>

  </div>
</section>


<!-- ======================================================
     ENGAGEMENT
======================================================= -->
<section class="engagement">
  <div class="engagement-hd rv">
    <h2 class="sec-title">La Transparence HECHAM :<br>Notre Engagement de Confiance.</h2>
    <p class="eng-sub">L'Engagement HECHAM</p>
  </div>

  <div class="eng-grid-3">
    <div class="eng-card rv">
      <div class="eng-card-lbl">Le Prix Juste</div>
      <div class="eng-card-body">
        <div class="eng-card-guar">Votre Garantie</div>
        <p>Un modèle économique éthique avec une commission de gestion fixe de 8%, garantie par l'expertise du groupe ITBELSYS. Zéro frais caché.</p>
      </div>
    </div>
    <div class="eng-card rv">
      <div class="eng-card-lbl">Sécurité Complète</div>
      <div class="eng-card-body">
        <div class="eng-card-guar">Votre Garantie</div>
        <p>Vous signez un contrat de travail (CDI ou CDD) et accédez à tous les droits du salarié : chômage, retraite, couverture maladie.</p>
      </div>
    </div>
    <div class="eng-card rv">
      <div class="eng-card-lbl">Proximité &amp; Accompagnement</div>
      <div class="eng-card-body">
        <div class="eng-card-guar">Votre Garantie</div>
        <p>Une équipe RH et de gestion basée à Bruxelles, disponible pour vous conseiller sur vos choix (frais, avantages, statut).</p>
      </div>
    </div>
  </div>

  <div class="eng-grid-2">
    <div class="eng-card rv">
      <div class="eng-card-lbl">Rapidité d'Action</div>
      <div class="eng-card-body">
        <div class="eng-card-guar">Votre Garantie</div>
        <p>Devenez opérationnel et facturez votre première mission dans les 48 heures ouvrées après validation.</p>
      </div>
    </div>
    <div class="eng-card rv">
      <div class="eng-card-lbl">Évolution du Talent</div>
      <div class="eng-card-body">
        <div class="eng-card-guar">Votre Garantie</div>
        <p>Accès à des conseils et à un réseau pour valoriser vos tarifs et orienter votre carrière vers les meilleures opportunités.</p>
      </div>
    </div>
  </div>
</section>


<!-- ======================================================
     SIMULATION
======================================================= -->
<section class="simulation" id="simulation">

  <div class="sim-hd rv">
    <h2 class="sec-title">Clarifiez votre revenu net</h2>
    <p>La transparence est la base de notre confiance. Voici des exemples concrets de conversion de vos honoraires en salaire net.</p>
  </div>

  <div class="sim-tbl-wrap rv">
    <table class="sim-tbl">
      <thead>
        <tr>
          <th>TJM HT</th>
          <th>Jours Facturés</th>
          <th>Commission HECHAM (8%)</th>
          <th>Salaire Net Estimé</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>500 €</td><td>20</td><td>800 €</td><td>~ 6 300 €</td></tr>
        <tr><td>700 €</td><td>20</td><td>1 120 €</td><td>~ 8 800 €</td></tr>
      </tbody>
    </table>
  </div>

  <p class="sim-note">*Nos conseillers sont disponibles pour réaliser une simulation précise basée sur vos frais professionnels réels.</p>

  <div class="sim-cta rv" onclick="openSimModal()">
    <div class="sim-cta-ico">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
      </svg>
    </div>
    <div class="sim-cta-txt">Je demande ma simulation détaillée</div>
  </div>

</section>


<!-- ======================================================
     MODAL POPUP SIMULATEUR
======================================================= -->
<div class="modal-overlay" id="simModal" onclick="handleOverlayClick(event)">
  <div class="modal-box">

    <div class="modal-head">
      <button class="modal-close" onclick="closeSimModal()">✕</button>
      <h2>🧮 Votre Simulation Personnalisée</h2>
      <p>Calculez votre salaire net estimé en quelques secondes — 100% gratuit et sans engagement.</p>
    </div>

    <div class="modal-body">

      <div class="slider-row">
        <label>Votre Taux Journalier Moyen (TJM HT) — <span id="sliderLabel">500 €</span></label>
        <input type="range" id="tjmSlider" min="100" max="2000" step="50" value="500"
               oninput="syncSlider(this.value)">
      </div>

      <div class="modal-inputs">
        <div class="m-inp-group">
          <label for="m_tjm">TJM HT (€) — éditable</label>
          <input type="number" id="m_tjm" placeholder="Ex : 500" value="500" min="0" oninput="syncInput(this.value)">
        </div>
        <div class="m-inp-group">
          <label for="m_jours">Jours facturés / mois</label>
          <input type="number" id="m_jours" placeholder="Ex : 20" value="20" min="1" max="31">
        </div>
      </div>

      <button class="btn-calc-modal" onclick="calcModal()">
        ⚡ Calculer mon salaire net estimé
      </button>

      <div class="modal-result" id="modalResult">
        <div class="res-head">📊 Résultats de votre simulation HECHAM</div>
        <div class="res-cards">
          <div class="res-card">
            <div class="rc-lbl">Chiffre d'Affaires HT</div>
            <div class="rc-val" id="mCA">—</div>
          </div>
          <div class="res-card">
            <div class="rc-lbl">Commission HECHAM 8%</div>
            <div class="rc-val" id="mComm">—</div>
          </div>
          <div class="res-card">
            <div class="rc-lbl">Salaire Net Estimé</div>
            <div class="rc-val accent" id="mNet">—</div>
          </div>
        </div>
        <p class="modal-footnote">* Estimation basée sur un taux moyen de charges salariales belges (~25%). Une simulation précise avec vos frais réels est disponible sur demande.</p>
        <div class="modal-actions">
          <button class="btn-pdf" onclick="generatePDF()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
            Télécharger ma simulation PDF
          </button>
          <button class="btn-reset" onclick="resetModal()">Recalculer</button>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- ======================================================
     FAQ
======================================================= -->
<section class="faq" id="faq">

  <div class="faq-hd rv">
    <h2 class="sec-title">Foire Aux Questions</h2>
  </div>

  <div class="faq-inner">

    <div class="faq-illus rv-l">
      <div class="faq-bubbles">
        <div class="bbl bbl-g"></div>
        <div class="bbl bbl-y"></div>
        <div class="bbl bbl-main">FAQ</div>
        <div class="bbl bbl-b"></div>
        <div class="bbl bbl-r"></div>
      </div>
    </div>

    <div class="faq-list rv-r">

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Q : Suis-je vraiment salarié ?
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        </div>
        <div class="faq-a">R : Oui. Vous signez un contrat de travail (CDD ou CDI) avec HECHAM CONSULTING, qui devient votre employeur légal. Vous bénéficiez de tous les droits du salarié belge : chômage, retraite, assurance maladie.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Q : Y a-t-il des frais cachés en plus des 8% ?
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        </div>
        <div class="faq-a">R : Non. Notre commission de gestion est unique et fixe à 8% de votre chiffre d'affaires HT. Pas de frais d'adhésion, pas de frais de sortie, pas de frais cachés.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Q : Combien de temps pour démarrer ?
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        </div>
        <div class="faq-a">R : Dès validation de votre dossier et signature du contrat, vous pouvez facturer votre première mission dans les 48 heures ouvrées.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Q : Puis-je avoir plusieurs clients simultanément ?
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        </div>
        <div class="faq-a">R : Absolument. Le portage salarial vous permet de gérer plusieurs missions et clients en parallèle sous un même contrat de travail.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Q : Que se passe-t-il entre deux missions ?
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        </div>
        <div class="faq-a">R : Si vous êtes en CDI de portage, vous bénéficiez de l'accompagnement de notre équipe RH pour retrouver une nouvelle mission rapidement.</div>
      </div>

    </div>
  </div>

</section>


<!-- ======================================================
     JAVASCRIPT
======================================================= -->
<script>
/* ---- SCROLL REVEAL ---- */
(function(){
  const all = document.querySelectorAll('.rv,.rv-l,.rv-r');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(!e.isIntersecting) return;
      const sibs = [...e.target.parentElement.querySelectorAll('.rv,.rv-l,.rv-r')];
      const idx = sibs.indexOf(e.target);
      setTimeout(()=>e.target.classList.add('in'), idx * 90);
      io.unobserve(e.target);
    });
  },{threshold:.1});
  all.forEach(el=>io.observe(el));
})();

/* ---- FAQ ---- */
function toggleFaq(el){
  const item = el.parentElement;
  const open = item.classList.contains('open');
  document.querySelectorAll('.faq-item').forEach(i=>i.classList.remove('open'));
  if(!open) item.classList.add('open');
}

/* ---- MODAL OPEN / CLOSE ---- */
function openSimModal(){
  document.getElementById('simModal').classList.add('open');
  document.body.style.overflow='hidden';
}
function closeSimModal(){
  document.getElementById('simModal').classList.remove('open');
  document.body.style.overflow='';
}
function handleOverlayClick(e){
  if(e.target===document.getElementById('simModal')) closeSimModal();
}
document.addEventListener('keydown',e=>{if(e.key==='Escape') closeSimModal();});

/* ---- SLIDER SYNC ---- */
function syncSlider(val){
  document.getElementById('m_tjm').value = val;
  document.getElementById('sliderLabel').textContent = val + ' €';
  const pct = ((val-100)/(2000-100))*100;
  document.getElementById('tjmSlider').style.background =
    `linear-gradient(90deg,#0aa6b4 0%,#0aa6b4 ${pct}%,#d0e8ec ${pct}%,#d0e8ec 100%)`;
}
function syncInput(val){
  const v = Math.min(Math.max(parseInt(val)||100,100),2000);
  document.getElementById('tjmSlider').value = v;
  syncSlider(v);
}
window.addEventListener('load',()=>syncSlider(500));

/* ---- CALCUL ---- */
function fmt(n){return Math.round(n).toLocaleString('fr-BE');}

function calcModal(){
  const tjm   = parseFloat(document.getElementById('m_tjm').value)   || 0;
  const jours = parseFloat(document.getElementById('m_jours').value) || 0;
  if(!tjm||!jours){alert('Merci de renseigner votre TJM et le nombre de jours.');return;}
  const ca   = tjm*jours, comm = ca*.08, net = (ca-comm)*.75;
  document.getElementById('mCA').textContent   = fmt(ca)+' €';
  document.getElementById('mComm').textContent = fmt(comm)+' €';
  document.getElementById('mNet').textContent  = '~ '+fmt(net)+' €';
  document.getElementById('modalResult').classList.add('visible');
  document.getElementById('modalResult').scrollIntoView({behavior:'smooth',block:'nearest'});
}
function resetModal(){
  document.getElementById('modalResult').classList.remove('visible');
  document.getElementById('m_tjm').value=500;
  document.getElementById('m_jours').value=20;
  syncSlider(500);
}

/* ---- PDF ---- */
function generatePDF(){
  const {jsPDF}=window.jspdf;
  const tjm  =parseFloat(document.getElementById('m_tjm').value)||0;
  const jours=parseFloat(document.getElementById('m_jours').value)||0;
  if(!tjm||!jours){alert('Veuillez d\'abord calculer votre simulation.');return;}
  const ca=tjm*jours,comm=ca*.08,net=(ca-comm)*.75;
  const doc=new jsPDF({unit:'mm',format:'a4'});
  const W=doc.internal.pageSize.getWidth(),H=doc.internal.pageSize.getHeight();
  doc.setFillColor(0,96,122);doc.rect(0,0,W,55,'F');
  doc.setFillColor(10,166,180);doc.rect(0,51,W,6,'F');
  doc.setTextColor(255,255,255);doc.setFontSize(20);doc.setFont('helvetica','bold');
  doc.text('HECHAM CONSULTING',20,24);
  doc.setFontSize(9);doc.setFont('helvetica','normal');doc.setTextColor(200,235,240);
  doc.text('Portage Salarial IT · Bruxelles · Groupe ITBELSYS',20,32);
  doc.setFontSize(14);doc.setFont('helvetica','bold');doc.setTextColor(255,255,255);
  doc.text('Simulation de Revenu Net',20,44);
  const ds=new Date().toLocaleDateString('fr-BE',{day:'2-digit',month:'long',year:'numeric'});
  doc.setFontSize(8);doc.setFont('helvetica','normal');doc.setTextColor(200,235,240);
  doc.text('Générée le '+ds,W-20,44,{align:'right'});
  let y=72;
  doc.setFontSize(12);doc.setFont('helvetica','bold');doc.setTextColor(0,96,122);
  doc.text('Paramètres',20,y);
  y+=6;doc.setDrawColor(10,166,180);doc.setLineWidth(.6);doc.line(20,y,W-20,y);y+=10;
  [['TJM HT',fmt(tjm)+' €'],['Jours facturés',jours+' jours'],['Commission','8% fixe — sans frais cachés']].forEach(([l,v],i)=>{
    if(i%2===0){doc.setFillColor(232,246,243);doc.rect(20,y-4,W-40,9,'F');}
    doc.setFontSize(9);doc.setFont('helvetica','normal');doc.setTextColor(80,100,110);doc.text(l,24,y+1);
    doc.setFont('helvetica','bold');doc.setTextColor(0,96,122);doc.text(v,W-24,y+1,{align:'right'});
    y+=9;
  });
  y+=12;doc.setFontSize(12);doc.setFont('helvetica','bold');doc.setTextColor(0,96,122);
  doc.text('Résultats',20,y);y+=6;doc.setDrawColor(10,166,180);doc.line(20,y,W-20,y);y+=14;
  const bW=(W-40-10)/3;
  [{label:'CA HT',value:fmt(ca)+' €',color:[0,96,122]},{label:'Commission 8%',value:fmt(comm)+' €',color:[10,166,180]},{label:'Salaire Net',value:'~ '+fmt(net)+' €',color:[7,130,90]}].forEach((r,i)=>{
    const bx=20+i*(bW+5);
    doc.setFillColor(...r.color);doc.roundedRect(bx,y,bW,34,4,4,'F');
    doc.setTextColor(255,255,255);doc.setFontSize(7);doc.setFont('helvetica','normal');
    doc.text(r.label.toUpperCase(),bx+bW/2,y+10,{align:'center'});
    doc.setFontSize(13);doc.setFont('helvetica','bold');doc.text(r.value,bx+bW/2,y+22,{align:'center'});
  });
  y+=46;doc.setFillColor(232,246,243);doc.roundedRect(20,y,W-40,18,4,4,'F');
  doc.setFontSize(8);doc.setFont('helvetica','italic');doc.setTextColor(80,110,120);
  doc.text('* Estimation basée sur un taux moyen de charges salariales belges (~25%). Non contractuel.',25,y+9);
  doc.setFillColor(0,96,122);doc.rect(0,H-24,W,24,'F');
  doc.setFontSize(8);doc.setFont('helvetica','normal');doc.setTextColor(200,230,235);
  doc.text('HECHAM CONSULTING · contact@hechamconsulting.be · Bruxelles · Groupe ITBELSYS',W/2,H-12,{align:'center'});
  doc.save('simulation_hecham_'+tjm+'EUR_'+jours+'j.pdf');
}
</script>

<?php include '../includes/footer.php'; ?>