
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Safae El Ouahabi | Web Developer Portfolio</title>
<meta name="description" content="Portfolio of Safae El Ouahabi, a web developer building modern digital experiences.">
<meta name="theme-color" content="#17131A">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

<style>
/* ===== 1. VARIABLES ===== */
:root{
  --bg:#17131A;
  --card:#211A24;
  --text:#FFF7FB;
  --muted:#c9b9c7;
  --pink:#F3A6C8;
  --blush:#FFD6E7;
  --lavender:#B9A1FF;
  --grad:linear-gradient(135deg,var(--pink),var(--lavender));
  --border:rgba(243,166,200,.22);
  --glass:rgba(33,26,36,.62);
  --radius:20px;
  --shadow:0 12px 40px rgba(0,0,0,.35);
  --head:'Fraunces',Georgia,serif;
  --body:'DM Sans',system-ui,sans-serif;
  --nav-h:68px;
}

/* ===== 2. BASE ===== */
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:calc(var(--nav-h) + 12px)}
body{
  margin:0;
  font-family:var(--body);
  color:var(--text);
  line-height:1.65;
  background:var(--bg);
  background-image:
    radial-gradient(60rem 40rem at 85% -10%,rgba(185,161,255,.14),transparent 60%),
    radial-gradient(50rem 40rem at -10% 30%,rgba(243,166,200,.10),transparent 60%);
  background-attachment:fixed;
  -webkit-font-smoothing:antialiased;
}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
ul{list-style:none;margin:0;padding:0}
h1,h2,h3{font-family:var(--head);line-height:1.2;margin:0}
p{margin:0 0 1em}
:focus-visible{outline:2px solid var(--pink);outline-offset:3px;border-radius:6px}
.container{width:min(1120px,100% - 2.5rem);margin-inline:auto}
.skip-link{position:absolute;left:-999px;top:8px;background:var(--pink);color:#17131A;padding:.5rem 1rem;border-radius:8px;z-index:200}
.skip-link:focus{left:8px}
.text-gradient{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}

/* ===== 3. NAVBAR ===== */
.site-header{
  position:fixed;
  inset:0 0 auto 0;
  z-index:100;
  background:var(--glass);
  -webkit-backdrop-filter:blur(16px) saturate(140%);
  backdrop-filter:blur(16px) saturate(140%);
  border-bottom:1px solid var(--border);
}
.navbar{
  height:var(--nav-h);
  width:min(1120px,100% - 2.5rem);
  margin-inline:auto;
  display:flex;
  align-items:center;
  justify-content:space-between;
}
.brand{display:flex;align-items:center;gap:.7rem;font-family:var(--head);font-weight:600}
.brand__logo{
  width:38px;height:38px;border-radius:12px;
  display:grid;place-items:center;background:var(--grad);
  color:#17131A;font-weight:700;font-size:.95rem;
}
.menu{display:flex;gap:.4rem}
.nav-link{
  position:relative;padding:.5rem .9rem;border-radius:999px;
  color:var(--muted);transition:color .25s,background .25s;
}
.nav-link::after{
  content:"";position:absolute;left:.9rem;right:.9rem;bottom:.25rem;
  height:2px;border-radius:2px;background:var(--grad);
  transform:scaleX(0);transition:transform .3s;
}
.nav-link:hover{color:var(--text)}
.nav-link.is-active{color:var(--text);background:rgba(243,166,200,.1)}
.nav-link:hover::after,.nav-link.is-active::after{transform:scaleX(1)}

.toggle{
  display:none;width:44px;height:44px;border:1px solid var(--border);
  border-radius:12px;background:transparent;cursor:pointer;
  flex-direction:column;align-items:center;justify-content:center;gap:5px;
}
.toggle span{width:20px;height:2px;background:var(--text);border-radius:2px;transition:transform .3s,opacity .3s}
.toggle[aria-expanded="true"] span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.toggle[aria-expanded="true"] span:nth-child(2){opacity:0}
.toggle[aria-expanded="true"] span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}

.progress{position:absolute;left:0;right:0;bottom:-2px;height:3px;background:transparent}
.progress__bar{
  height:100%;width:0;background:var(--grad);
  border-radius:0 3px 3px 0;
  box-shadow:0 0 12px rgba(243,166,200,.75);
  transition:width .12s ease-out;
}

/* ===== 4. BUTTONS, TAGS, CARDS ===== */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:.5rem;
  min-height:46px;padding:.7rem 1.4rem;border-radius:999px;
  border:1px solid transparent;font:600 .95rem var(--body);
  cursor:pointer;transition:transform .25s,box-shadow .25s,background-position .4s,border-color .25s;
}
.btn:hover{transform:translateY(-3px)}
.btn--primary{
  background:var(--grad);background-size:160% 100%;
  color:#17131A;box-shadow:0 6px 22px rgba(243,166,200,.28);
}
.btn--primary:hover{background-position:100% 0;box-shadow:0 10px 30px rgba(185,161,255,.45)}
.btn--outline{border-color:var(--pink);color:var(--blush)}
.btn--outline:hover{background:rgba(243,166,200,.12);box-shadow:0 8px 24px rgba(243,166,200,.2)}
.btn--ghost{color:var(--muted)}
.btn--ghost:hover{color:var(--text);border-color:var(--border)}
.btn--small{min-height:40px;padding:.5rem 1.05rem;font-size:.88rem}
.tags{display:flex;flex-wrap:wrap;gap:.45rem}
.tag{
  font-size:.8rem;padding:.2rem .7rem;border-radius:999px;
  background:rgba(185,161,255,.12);color:var(--blush);
  border:1px solid rgba(185,161,255,.25);
}
.glass-card{
  background:var(--glass);border:1px solid var(--border);
  border-radius:var(--radius);box-shadow:var(--shadow);
  -webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);
}

/* ===== 5. HERO ===== */
.hero{
  position:relative;min-height:100svh;display:flex;align-items:center;
  padding:calc(var(--nav-h) + 3rem) 0 4rem;overflow:hidden;
}
.hero__inner{
  position:relative;display:grid;grid-template-columns:1.25fr .75fr;
  gap:3rem;align-items:center;
}
.status-badge{
  display:inline-flex;align-items:center;gap:.6rem;
  padding:.4rem 1rem;border-radius:999px;
  background:rgba(243,166,200,.1);border:1px solid var(--border);
  font-size:.9rem;color:var(--blush);
}
.status-badge__dot{
  width:9px;height:9px;border-radius:50%;background:#7ee2a8;
  box-shadow:0 0 0 0 rgba(126,226,168,.6);animation:pulse 2s infinite;
}
@keyframes pulse{
  70%{box-shadow:0 0 0 10px rgba(126,226,168,0)}
  100%{box-shadow:0 0 0 0 rgba(126,226,168,0)}
}
.hero__title{
  font-size:clamp(2.2rem,5.2vw,3.8rem);font-weight:600;
  margin:1.2rem 0 .8rem;letter-spacing:-.01em;
}
.hero__role{color:var(--lavender);font-weight:500;margin-bottom:.6rem}
.hero__bio{max-width:52ch;color:var(--muted);font-size:1.05rem}
.hero__actions{display:flex;flex-wrap:wrap;gap:.8rem;margin:1.8rem 0}
.socials{display:flex;gap:.6rem;flex-wrap:wrap}
.social-link{
  padding:.4rem 1rem;border-radius:999px;border:1px solid var(--border);
  color:var(--muted);font-size:.9rem;
  transition:color .25s,border-color .25s,transform .25s,box-shadow .25s;
}
.social-link:hover{
  color:var(--text);border-color:var(--pink);transform:translateY(-3px);
  box-shadow:0 8px 22px rgba(243,166,200,.2);
}
.hero__visual{display:grid;place-items:center}
.profile-frame{
  position:relative;width:min(340px,80%);aspect-ratio:4/5;
  padding:6px;border-radius:32px 32px 120px 32px;
  background:var(--grad);box-shadow:0 0 70px rgba(243,166,200,.28);
}
.profile-frame__inner{
  width:100%;height:100%;border-radius:27px 27px 115px 27px;
  overflow:hidden;background:var(--card);
}
.profile-frame img{width:100%;height:100%;object-fit:cover}
.orb{position:absolute;border-radius:50%;filter:blur(70px);opacity:.5;animation:float 9s ease-in-out infinite}
.orb--pink{width:320px;height:320px;background:var(--pink);top:8%;left:-6%;opacity:.22}
.orb--lavender{width:360px;height:360px;background:var(--lavender);bottom:0;right:-8%;opacity:.22;animation-delay:-4s}
@keyframes float{50%{transform:translateY(-28px) scale(1.06)}}
.sparkle{position:absolute;color:var(--blush);animation:twinkle 3.5s ease-in-out infinite}
.sparkle::before{content:"\2726"}
.s1{top:20%;left:46%;font-size:1rem}
.s2{top:68%;left:8%;font-size:.8rem;animation-delay:-1s}
.s3{top:30%;right:8%;font-size:1.2rem;animation-delay:-2s}
.s4{bottom:14%;left:52%;font-size:.9rem;animation-delay:-.5s}
@keyframes twinkle{
  0%,100%{opacity:.15;transform:scale(.8)}
  50%{opacity:.9;transform:scale(1.15)}
}

/* ===== 6. SECTIONS ===== */
.section{padding:5.5rem 0}
.section__header{margin-bottom:2.6rem;max-width:60ch}
.section__title{font-size:clamp(1.8rem,3.6vw,2.5rem);font-weight:600}
.section__title::after{
  content:"";display:block;width:56px;height:3px;
  border-radius:3px;background:var(--grad);margin-top:.8rem;
}
.section__subtitle{color:var(--muted);margin:.9rem 0 0}
.reveal{opacity:0;transform:translateY(26px);transition:opacity .8s ease,transform .8s ease}
.reveal.is-visible{opacity:1;transform:none}

/* ===== ABOUT ===== */
.about{display:grid;grid-template-columns:1.2fr 1fr;gap:1.5rem}
.about__intro{padding:2rem}
.about__intro .tags{margin-top:1.2rem}
.about__facts{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.info-card{padding:1.2rem 1.3rem}
.info-card h3{font-size:1rem;color:var(--pink);margin-bottom:.35rem}
.info-card p{margin:0;color:var(--muted);font-size:.93rem}

/* ===== PROJECTS ===== */
.projects{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:1.6rem}
.project-card{
  position:relative;display:flex;flex-direction:column;overflow:hidden;
  border-radius:var(--radius);background:var(--card);border:1px solid var(--border);
  box-shadow:var(--shadow);transform-style:preserve-3d;
  transition:transform .25s ease-out,box-shadow .3s,border-color .3s;will-change:transform;
}
.project-card:hover{border-color:rgba(185,161,255,.5);box-shadow:0 18px 50px rgba(185,161,255,.2)}
.project-card::before{
  content:"";position:absolute;inset:0;z-index:1;pointer-events:none;
  opacity:0;transition:opacity .3s;
  background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgba(243,166,200,.16),transparent 65%);
}
.project-card:hover::before{opacity:1}
.project-card__media{aspect-ratio:16/10;overflow:hidden;background:linear-gradient(135deg,rgba(243,166,200,.3),rgba(185,161,255,.25))}
.project-card__media img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.project-card:hover .project-card__media img{transform:scale(1.05)}
.project-card__body{position:relative;z-index:2;display:flex;flex-direction:column;gap:.8rem;padding:1.4rem;flex:1}
.project-card__body h3{font-size:1.2rem}
.project-card__body p{color:var(--muted);font-size:.95rem;margin:0}
.project-card__actions{display:flex;gap:.6rem;margin-top:auto;padding-top:.4rem}

/* =====================================================
   MODULES CARDS
===================================================== */
.modules-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:1.5rem;
}

.module-card{
  position:relative;
  padding:1.6rem;
  min-height:265px;
  border:1px solid var(--border);
  border-radius:var(--radius);
  background:var(--glass);
  backdrop-filter:blur(14px);
  -webkit-backdrop-filter:blur(14px);
  box-shadow:var(--shadow);
  cursor:pointer;
  overflow:hidden;
  transition:transform .3s,border-color .3s,box-shadow .3s;
}

.module-card::before{
  content:"";
  position:absolute;
  width:180px;
  height:180px;
  border-radius:50%;
  background:var(--pink);
  filter:blur(80px);
  opacity:.07;
  right:-60px;
  bottom:-60px;
  pointer-events:none;
}

.module-card:hover{
  transform:translateY(-6px);
  border-color:var(--pink);
  box-shadow:0 15px 40px rgba(243,166,200,.16);
}

.module-icon{
  font-size:2.2rem;
  margin-bottom:1rem;
}

.module-code{
  color:var(--pink);
  font-size:.85rem;
  letter-spacing:2px;
  margin-bottom:.4rem;
}

.module-card h3{
  font-size:1.2rem;
  margin-bottom:1rem;
}

.module-tabs-preview{
  display:flex;
  flex-wrap:wrap;
  gap:.5rem;
  margin-top:1rem;
}

.module-chip{
  padding:.3rem .7rem;
  border-radius:999px;
  font-size:.78rem;
  color:var(--blush);
  background:rgba(243,166,200,.09);
  border:1px solid var(--border);
}

.module-counts{
  color:var(--muted);
  font-size:.9rem;
  margin-top:1.3rem;
}

.module-open-label{
  margin-top:1.2rem;
  color:var(--lavender);
  font-size:.85rem;
}

/* ===== MODULE MODAL ===== */
.module-modal{
  position:fixed;
  inset:0;
  z-index:200;
  display:none;
  align-items:center;
  justify-content:center;
  padding:1rem;
}

.module-modal.is-open{display:flex}

.module-modal__overlay{
  position:absolute;
  inset:0;
  background:rgba(10,8,13,.78);
  backdrop-filter:blur(12px);
}

.module-modal__content{
  position:relative;
  width:min(900px,100%);
  max-height:85vh;
  overflow-y:auto;
  padding:2rem;
  border-radius:26px;
  background:rgba(33,26,36,.95);
  border:1px solid var(--border);
  box-shadow:0 25px 80px rgba(0,0,0,.45);
  animation:modalAppear .3s ease;
}

@keyframes modalAppear{
  from{opacity:0;transform:translateY(20px) scale(.97)}
  to{opacity:1;transform:none}
}

.module-modal__close{
  position:absolute;
  top:1rem;
  right:1.2rem;
  width:42px;
  height:42px;
  border-radius:50%;
  border:1px solid var(--border);
  background:transparent;
  color:var(--text);
  font-size:1.5rem;
  cursor:pointer;
  transition:background .25s,transform .25s;
}

.module-modal__close:hover{
  background:rgba(243,166,200,.15);
  transform:rotate(90deg);
}

.modal-code{
  color:var(--pink);
  font-size:.85rem;
  letter-spacing:2px;
  margin-bottom:.5rem;
}

.modal-title{
  font-size:clamp(1.6rem,4vw,2.4rem);
  margin-bottom:1.5rem;
  padding-right:3rem;
}

.modal-tabs,.modal-categories{
  display:flex;
  flex-wrap:wrap;
  gap:.6rem;
  margin-bottom:1rem;
}

.modal-tab,.modal-category{
  border:1px solid var(--border);
  border-radius:999px;
  padding:.65rem 1.2rem;
  background:transparent;
  color:var(--muted);
  font:500 .9rem var(--body);
  cursor:pointer;
  transition:all .25s;
}

.modal-tab:hover,.modal-category:hover{
  border-color:var(--pink);
  color:var(--text);
}

.modal-tab.is-active,.modal-category.is-active{
  background:var(--grad);
  color:#17131A;
  border-color:transparent;
}

.modal-resources{
  display:grid;
  gap:.8rem;
  margin-top:1.5rem;
}

.resource-row{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:1rem;
  flex-wrap:wrap;
  padding:1rem 1.2rem;
  border:1px solid var(--border);
  border-radius:15px;
  background:rgba(255,255,255,.025);
  transition:border-color .25s,transform .25s;
}

.resource-row:hover{
  border-color:rgba(185,161,255,.5);
  transform:translateX(4px);
}

.resource-name{
  color:var(--muted);
  display:flex;
  align-items:center;
  gap:.6rem;
}

.resource-actions{display:flex;gap:.6rem}

.resource-btn{
  display:inline-flex;
  justify-content:center;
  align-items:center;
  padding:.5rem 1rem;
  border-radius:999px;
  border:1px solid var(--border);
  color:var(--blush);
  font-size:.85rem;
  transition:all .25s;
}

.resource-btn--view{
  background:var(--grad);
  color:#17131A;
  border-color:transparent;
}

.resource-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 6px 20px rgba(243,166,200,.18);
}

.modal-empty{
  text-align:center;
  color:var(--muted);
  padding:2rem;
}

/* ===== FOOTER ===== */
.site-footer{
  border-top:1px solid var(--border);
  padding:2rem 0;
  background:rgba(23,19,26,.8);
}
.footer__inner{
  display:flex;align-items:center;justify-content:space-between;
  gap:1rem;flex-wrap:wrap;color:var(--muted);font-size:.9rem;
}
.footer__inner p{margin:0}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){
  .hero__inner,.about{grid-template-columns:1fr}
  .hero__visual{order:-1}
  .profile-frame{width:min(240px,60%)}
  .hero{min-height:auto}
  .modules-grid{grid-template-columns:repeat(2,1fr)}
}

@media(max-width:760px){
  .toggle{display:flex}
  .menu{
    position:absolute;top:var(--nav-h);left:0;right:0;
    flex-direction:column;padding:1rem 1.25rem 1.4rem;
    background:rgba(23,19,26,.96);
    -webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);
    border-bottom:1px solid var(--border);
    opacity:0;visibility:hidden;transform:translateY(-10px);
    transition:all .3s;
  }
  .menu.is-open{opacity:1;visibility:visible;transform:none}
  .nav-link{padding:.8rem 1rem}
}

@media(max-width:560px){
  .section{padding:4rem 0}
  .about__facts{grid-template-columns:1fr}
  .projects{grid-template-columns:1fr}
  .hero__actions .btn{flex:1 1 100%}
  .footer__inner{justify-content:center;text-align:center}
  .modules-grid{grid-template-columns:1fr}
  .module-modal__content{padding:1.4rem;max-height:90vh}
  .resource-row{align-items:flex-start}
  .resource-actions{width:100%}
  .resource-btn{flex:1}
}

@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}
  .reveal{opacity:1;transform:none}
}
</style>
</head>

<body>

<a class="skip-link" href="#main">Skip to content</a>

<!-- ===== HEADER ===== -->
<header class="site-header">
  <nav class="navbar" aria-label="Main navigation">

    <a class="brand" href="#home" aria-label="Safae El Ouahabi, back to home">
      <span class="brand__logo" aria-hidden="true">S</span>
      <span>Safae El Ouahabi</span>
    </a>

    <button class="toggle" id="navToggle" type="button"
      aria-expanded="false" aria-controls="navMenu" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>

    <ul class="menu" id="navMenu">
      <li><a class="nav-link is-active" href="#home">Home</a></li>
      <li><a class="nav-link" href="#about">About</a></li>
      <li><a class="nav-link" href="#projects">Projects</a></li>
      <li><a class="nav-link" href="#exercises">Modules</a></li>
    </ul>

  </nav>

  <div class="progress" role="progressbar" aria-label="Page scroll progress"
    aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
    <div class="progress__bar" id="progressBar"></div>
  </div>
</header>

<main id="main">

<!-- ===== HERO ===== -->
<section class="hero" id="home" aria-labelledby="heroTitle">

  <div aria-hidden="true">
    <span class="orb orb--pink"></span>
    <span class="orb orb--lavender"></span>
    <span class="sparkle s1"></span>
    <span class="sparkle s2"></span>
    <span class="sparkle s3"></span>
    <span class="sparkle s4"></span>
  </div>

  <div class="container hero__inner">

    <div>
      <p class="status-badge">
        <span class="status-badge__dot" aria-hidden="true"></span>
        Open to opportunities
      </p>

      <h1 class="hero__title" id="heroTitle">
        Hi, I'm <span class="text-gradient">Safae</span>.
        I design and build modern web experiences.
      </h1>

      <p class="hero__role">
        Web Developer · Computer Science Student
      </p>

      <p class="hero__bio">
        I create clean, responsive and accessible websites with HTML,
        CSS, JavaScript and PHP. I care about code that is easy to read
        and interfaces that are a pleasure to use.
      </p>

      <div class="hero__actions">
        <a class="btn btn--primary" href="#projects">View My Projects</a>
        <a class="btn btn--outline" href="#exercises">Browse Modules</a>
        <a class="btn btn--ghost" href="docs/cv.pdf" download>Download CV</a>
      </div>

      <ul class="socials" aria-label="Social links">
        <li>
          <a class="social-link" href="https://github.com/"
            target="_blank" rel="noopener noreferrer">GitHub</a>
        </li>
        <li>
          <a class="social-link" href="https://www.linkedin.com/"
            target="_blank" rel="noopener noreferrer">LinkedIn</a>
        </li>
        <li>
          <a class="social-link" href="https://www.instagram.com/"
            target="_blank" rel="noopener noreferrer">Instagram</a>
        </li>
      </ul>
    </div>

    <div class="hero__visual">
      <div class="profile-frame">
        <div class="profile-frame__inner">
          <img src="images/safae.jpg"
            alt="Portrait of Safae"
            width="400" height="500"
            onerror="this.style.display='none'">
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ===== ABOUT ===== -->
<section class="section reveal" id="about" aria-labelledby="aboutTitle">

  <div class="container">

    <header class="section__header">
      <h2 class="section__title" id="aboutTitle">About me</h2>
      <p class="section__subtitle">
        A little about who I am and what I care about.
      </p>
    </header>

    <div class="about">

      <article class="glass-card about__intro">
        <p>
          I'm a computer science student who loves turning ideas
          into useful, good-looking websites. I enjoy the whole journey,
          from sketching a layout in Figma to writing the code and
          testing it on real devices.
        </p>

        <p>
          I'm passionate about web development and about building
          digital experiences that feel modern, simple and helpful.
        </p>

        <ul class="tags" aria-label="Personal qualities">
          <li class="tag">Creative</li>
          <li class="tag">Curious</li>
        </ul>
      </article>

      <div class="about__facts">

        <article class="glass-card info-card">
          <h3>Education</h3>
          <p>Full Stack — 2nd Year, ISTA NTIC</p>
        </article>

        <article class="glass-card info-card">
          <h3>Location</h3>
          <p>Tangier, Morocco</p>
        </article>

        <article class="glass-card info-card">
          <h3>Current focus</h3>
          <p>Full-stack development with PHP and MySQL</p>
        </article>

        <article class="glass-card info-card">
          <h3>Career goal</h3>
          <p>Building creative digital projects and developing my skills</p>
        </article>

      </div>
    </div>
  </div>
</section>

<!-- ===== PROJECTS ===== -->
<section class="section reveal" id="projects" aria-labelledby="projectsTitle">

  <div class="container">

    <header class="section__header">
      <h2 class="section__title" id="projectsTitle">
        Academic and personal projects
      </h2>
      <p class="section__subtitle">
        Selected work from my studies and side projects.
      </p>
    </header>

    <div class="projects" id="projectsGrid"></div>

  </div>
</section>

<!-- ===== MODULES ===== -->
<section class="section reveal" id="exercises" aria-labelledby="modulesTitle">

  <div class="container">

    <header class="section__header">
      <h2 class="section__title" id="modulesTitle">
        Modules & Coursework
      </h2>
      <p class="section__subtitle">
        Explore my modules, TDs and practical workshops.
      </p>
    </header>

    <div class="modules-grid" id="modulesGrid"></div>

  </div>
</section>

</main>

<!-- ===== MODULE MODAL ===== -->
<div class="module-modal" id="moduleModal" aria-hidden="true">

  <div class="module-modal__overlay"></div>

  <div class="module-modal__content glass-card"
    role="dialog" aria-modal="true" aria-labelledby="modalTitle">

    <button class="module-modal__close" id="modalClose"
      aria-label="Close modal">&times;</button>

    <div id="modalBody"></div>

  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="site-footer">

  <div class="container footer__inner">

    <p>
      &copy; <span id="year">2026</span> Safae El Ouahabi.
      All rights reserved.
    </p>

    <ul class="socials" aria-label="Social links">
      <li>
        <a class="social-link" href="https://github.com/"
          target="_blank" rel="noopener noreferrer">GitHub</a>
      </li>
      <li>
        <a class="social-link" href="https://www.linkedin.com/"
          target="_blank" rel="noopener noreferrer">LinkedIn</a>
      </li>
      <li>
        <a class="social-link" href="https://www.instagram.com/"
          target="_blank" rel="noopener noreferrer">Instagram</a>
      </li>
    </ul>

  </div>
</footer>

<script>
/* =====================================================
   1. PROJECTS DATA
===================================================== */

const projects = [
  {
    title: 'Personal Developer Portfolio',
    text: 'A responsive portfolio with animated sections and a module library.',
    image: 'images/project1.jpg',
    tags: ['HTML5', 'CSS3', 'JavaScript'],
    github: 'https://github.com/',
    demo: 'https://your-portfolio.vercel.app/'
  },

  {
    title: 'Shiny Brand: Static E-commerce Website',
    text: 'A product catalogue with a responsive grid, product pages and a shopping-style layout.',
    image: 'images/project2.jpg',
    tags: ['HTML5', 'CSS3', 'Bootstrap'],
    github: 'https://github.com/',
    demo: 'https://shiny-brand.vercel.app/'
  },

  {
    title: 'HTML / CSS Projects',
    text: 'Layouts and components: flexbox and grid pages, forms, cards and responsive navigation.',
    image: 'images/project3.jpg',
    tags: ['HTML5', 'CSS3', 'Grid'],
    github: 'https://github.com/',
    demo: '#'
  }
];

/* =====================================================
   2. MODULES DATA
   Replace file paths with your real files.
===================================================== */

const modules = [

  {
    code: "M201",
    title: "Préparation d'un projet web",
    icon: "📋",
    tabs: [
      {
        name: "Figma",
        categories: {
          TD: [],
          Ateliers: [
            {title:"Atelier Figma 1",file:"docs/M201/figma-atelier-1.pdf"},
            {title:"Atelier Figma 2",file:"docs/M201/figma-atelier-2.pdf"},
            {title:"Atelier Figma 3",file:"docs/M201/figma-atelier-3.pdf"}
          ]
        }
      },
      {
        name: "UML",
        categories: {
          TD: [
            {title:"TD 1",file:"docs/M201/uml-td-1.pdf"},
            {title:"TD 2",file:"docs/M201/uml-td-2.pdf"},
            {title:"TD 3",file:"docs/M201/uml-td-3.pdf"},
            {title:"TD 4",file:"docs/M201/uml-td-4.pdf"},
            {title:"TD 5",file:"docs/M201/uml-td-5.pdf"}
          ],
          Ateliers: [
            {title:"Atelier UML 1",file:"docs/M201/uml-atelier-1.pdf"}
          ]
        }
      }
    ]
  },

  {
    code: "M202",
    title: "Approche Agile",
    icon: "🔄",
    tabs: [
      {
        name: "WaterFall",
        categories: {
          TD: [],
          Ateliers: [
            {title:"Atelier 1",file:"docs/M202/waterfall-atelier-1.pdf"}
          ]
        }
      },
      {
        name: "Scrum Agile",
        categories: {
          TD: [],
          Ateliers: [
            {title:"Atelier 2",file:"docs/M202/atelier-2.pdf"},
            {title:"Atelier 3",file:"docs/M202/atelier-3.pdf"},
            {title:"Atelier 4",file:"docs/M202/atelier-4.pdf"},
            {title:"Atelier 5",file:"docs/M202/atelier-5.pdf"},
            {title:"Atelier 6",file:"docs/M202/atelier-6.pdf"},
            {title:"Atelier 7",file:"docs/M202/atelier-7.pdf"}
          ]
        }
      }
    ]
  },

  {
    code: "M203",
    title: "Gestion des données",
    icon: "🗄️",
    tabs: [
      {
        name: "Ateliers",
        categories: {
          TD: [],
          Ateliers: [
            {title:"Atelier 1",file:"docs/M203/atelier-1.pdf"},
            {title:"Atelier 2",file:"docs/M203/atelier-2.pdf"},
            {title:"Atelier 3",file:"docs/M203/atelier-3.pdf"},
            {title:"Atelier 4",file:"docs/M203/atelier-4.pdf"},
            {title:"Atelier 5",file:"docs/M203/atelier-5.pdf"}
          ]
        }
      }
    ]
  },

  {
    code: "M204",
    title: "Développement front-end",
    icon: "🎨",
    tabs: [
      {
        name: "Ateliers",
        categories: {
          TD: [],
          Ateliers: []
        }
      }
    ]
  },

  {
    code: "M205",
    title: "Développement back-end",
    icon: "⚙️",
    tabs: [
      {
        name: "Ateliers",
        categories: {
          TD: [],
          Ateliers: []
        }
      }
    ]
  },

  {
    code: "M206",
    title: "Création d'une application cloud native",
    icon: "☁️",
    tabs: [
      {
        name: "Ateliers",
        categories: {
          TD: [],
          Ateliers: []
        }
      }
    ]
  }
];

/* =====================================================
   3. PROJECTS RENDERING
===================================================== */

const $ = selector => document.querySelector(selector);

function renderProjects(){

  $('#projectsGrid').innerHTML = projects.map(p => `
    <article class="project-card" data-tilt>

      <div class="project-card__media">
        <img src="${p.image}"
          alt="Preview of ${p.title}"
          loading="lazy"
          width="640"
          height="400"
          onerror="this.style.display='none'">
      </div>

      <div class="project-card__body">

        <h3>${p.title}</h3>
        <p>${p.text}</p>

        <ul class="tags" aria-label="Technologies used">
          ${p.tags.map(t => `<li class="tag">${t}</li>`).join('')}
        </ul>

        <div class="project-card__actions">
          <a class="btn btn--small btn--outline"
            href="${p.github}"
            target="_blank"
            rel="noopener noreferrer">
            GitHub
          </a>

          <a class="btn btn--small btn--primary"
            href="${p.demo}"
            target="_blank"
            rel="noopener noreferrer">
            Live Demo
          </a>
        </div>

      </div>
    </article>
  `).join('');
}

/* =====================================================
   4. MODULES RENDERING
===================================================== */

function getModuleCounts(module){

  let td = 0;
  let ateliers = 0;

  module.tabs.forEach(tab => {
    td += tab.categories.TD.length;
    ateliers += tab.categories.Ateliers.length;
  });

  return {td,ateliers};
}

function renderModules(){

  $('#modulesGrid').innerHTML = modules.map((module,index) => {

    const counts = getModuleCounts(module);

    return `
      <article class="module-card" data-module="${index}">

        <div class="module-icon">${module.icon}</div>

        <p class="module-code">${module.code}</p>

        <h3>${module.title}</h3>

        <div class="module-tabs-preview">
          ${module.tabs.map(tab => `
            <span class="module-chip">${tab.name}</span>
          `).join('')}
        </div>

        <div class="module-counts">
          ${counts.td} TD · ${counts.ateliers} ateliers
        </div>

        <p class="module-open-label">Explore module →</p>

      </article>
    `;
  }).join('');
}

/* =====================================================
   5. MODAL
===================================================== */

let currentModule = null;
let currentTab = 0;
let currentCategory = "Ateliers";

function openModule(index){

  currentModule = modules[index];
  currentTab = 0;
  currentCategory = "Ateliers";

  renderModuleModal();

  $('#moduleModal').classList.add('is-open');
  $('#moduleModal').setAttribute('aria-hidden','false');
  document.body.style.overflow = 'hidden';
}

function closeModule(){

  $('#moduleModal').classList.remove('is-open');
  $('#moduleModal').setAttribute('aria-hidden','true');
  document.body.style.overflow = '';
}

function renderModuleModal(){

  if(!currentModule) return;

  const tab = currentModule.tabs[currentTab];
  const items = tab.categories[currentCategory] || [];

  const tdCount = tab.categories.TD.length;
  const atelierCount = tab.categories.Ateliers.length;

  $('#modalBody').innerHTML = `

    <p class="modal-code">${currentModule.code}</p>

    <h2 class="modal-title" id="modalTitle">
      ${currentModule.title}
    </h2>

    <div class="modal-tabs">

      ${currentModule.tabs.map((tab,index) => `
        <button
          class="modal-tab ${index===currentTab?'is-active':''}"
          data-tab="${index}"
          type="button">
          ${tab.name}
        </button>
      `).join('')}

    </div>

    <div class="modal-categories">

      <button
        class="modal-category ${currentCategory==='TD'?'is-active':''}"
        data-category="TD"
        type="button">
        📘 TD (${tdCount})
      </button>

      <button
        class="modal-category ${currentCategory==='Ateliers'?'is-active':''}"
        data-category="Ateliers"
        type="button">
        🛠️ Ateliers (${atelierCount})
      </button>

    </div>

    <div class="modal-resources">

      ${
        items.length
        ? items.map(item => `
          <div class="resource-row">

            <span class="resource-name">
              📄 ${item.title}
            </span>

            <div class="resource-actions">

              <a class="resource-btn resource-btn--view"
                href="${item.file}"
                target="_blank"
                rel="noopener noreferrer">
                Voir
              </a>

              <a class="resource-btn"
                href="${item.file}"
                download>
                Télécharger
              </a>

            </div>
          </div>
        `).join('')
        : `<p class="modal-empty">Aucun fichier disponible pour le moment.</p>`
      }

    </div>
  `;
}

/* =====================================================
   6. MODULE INTERACTIONS
===================================================== */

function initModules(){

  // Open cards
  $('#modulesGrid').addEventListener('click',e => {

    const card = e.target.closest('.module-card');

    if(!card) return;

    openModule(Number(card.dataset.module));
  });

  // Close button
  $('#modalClose').addEventListener('click',closeModule);

  // Click outside
  $('#moduleModal').addEventListener('click',e => {

    if(e.target.classList.contains('module-modal__overlay')){
      closeModule();
    }
  });

  // Tabs and categories
  $('#modalBody').addEventListener('click',e => {

    const tabBtn = e.target.closest('[data-tab]');
    const categoryBtn = e.target.closest('[data-category]');

    if(tabBtn){

      currentTab = Number(tabBtn.dataset.tab);

      const categories = currentModule.tabs[currentTab].categories;

      // Preserve category when possible
      if(!categories[currentCategory]){
        currentCategory = "Ateliers";
      }

      renderModuleModal();
    }

    if(categoryBtn){

      currentCategory = categoryBtn.dataset.category;

      renderModuleModal();
    }
  });

  // Escape key
  document.addEventListener('keydown',e => {

    if(e.key === 'Escape'){
      closeModule();
    }
  });
}

/* =====================================================
   7. SCROLL PROGRESS
===================================================== */

function initProgress(){

  const bar = $('#progressBar');
  const wrap = bar.parentElement;

  const update = () => {

    const max = document.documentElement.scrollHeight - window.innerHeight;

    const pct = max > 0
      ? Math.min(100,(window.scrollY/max)*100)
      : 0;

    bar.style.width = pct + '%';
    wrap.setAttribute('aria-valuenow',Math.round(pct));
  };

  window.addEventListener('scroll',update,{passive:true});
  window.addEventListener('resize',update);

  update();
}

/* =====================================================
   8. MOBILE MENU
===================================================== */

function initMenu(){

  const toggle = $('#navToggle');
  const menu = $('#navMenu');

  const setOpen = open => {

    menu.classList.toggle('is-open',open);
    toggle.setAttribute('aria-expanded',open);
    toggle.setAttribute('aria-label',open?'Close menu':'Open menu');
  };

  toggle.addEventListener('click',() => {
    setOpen(!menu.classList.contains('is-open'));
  });

  menu.addEventListener('click',e => {

    if(e.target.closest('a')){
      setOpen(false);
    }
  });

  document.addEventListener('keydown',e => {

    if(e.key === 'Escape'){
      setOpen(false);
    }
  });
}

/* =====================================================
   9. ACTIVE NAV LINK
===================================================== */

function initActiveLink(){

  const links = document.querySelectorAll('.nav-link');

  const sections = [...links].map(link =>
    document.querySelector(link.getAttribute('href'))
  );

  const observer = new IntersectionObserver(entries => {

    entries.forEach(entry => {

      if(!entry.isIntersecting) return;

      links.forEach(link => {

        link.classList.toggle(
          'is-active',
          link.getAttribute('href') === '#' + entry.target.id
        );
      });
    });

  },{rootMargin:'-45% 0px -50% 0px'});

  sections.forEach(section => {
    if(section) observer.observe(section);
  });
}

/* =====================================================
   10. SCROLL REVEAL
===================================================== */

function initReveal(){

  const observer = new IntersectionObserver((entries,obs) => {

    entries.forEach(entry => {

      if(entry.isIntersecting){

        entry.target.classList.add('is-visible');
        obs.unobserve(entry.target);
      }
    });

  },{threshold:0.12});

  document.querySelectorAll('.reveal').forEach(el => {
    observer.observe(el);
  });
}

/* =====================================================
   11. PROJECT CARD EFFECTS
===================================================== */

function initCardEffects(){

  const canHover = window.matchMedia('(hover: hover)').matches;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if(!canHover || reduce) return;

  document.querySelectorAll('[data-tilt]').forEach(card => {

    card.addEventListener('mousemove',e => {

      const r = card.getBoundingClientRect();

      const x = e.clientX - r.left;
      const y = e.clientY - r.top;

      card.style.setProperty('--mx',x+'px');
      card.style.setProperty('--my',y+'px');

      const rotY = (x/r.width - 0.5)*8;
      const rotX = (0.5 - y/r.height)*8;

      card.style.transform =
        `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-6px)`;
    });

    card.addEventListener('mouseleave',() => {
      card.style.transform = '';
    });
  });
}

/* =====================================================
   12. START
===================================================== */

renderProjects();
renderModules();

initModules();
initProgress();
initMenu();
initActiveLink();
initReveal();
initCardEffects();

$('#year').textContent = new Date().getFullYear();

</script>

</body>
</html>