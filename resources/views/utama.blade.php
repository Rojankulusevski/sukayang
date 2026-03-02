<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>I Show Store — Automotive Parts</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@300;400;500;600;700;800&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
  --white:    #ffffff;
  --off:      #f4f6fb;
  --off2:     #eaf0fa;
  --blue:     #1a56db;
  --blue-mid: #2563eb;
  --blue-lt:  #3b82f6;
  --blue-xlt: #bfdbfe;
  --blue-bg:  #eff6ff;
  --steel:    #1e3a5f;
  --slate:    #334155;
  --gray:     #64748b;
  --gray-lt:  #94a3b8;
  --border:   #dbeafe;
  --border2:  #cbd5e1;
  --shadow:   0 4px 24px rgba(37,99,235,0.10);
  --shadow-h: 0 12px 40px rgba(37,99,235,0.18);
  --ff-d: 'Bebas Neue', sans-serif;
  --ff-h: 'Barlow Condensed', sans-serif;
  --ff-b: 'Barlow', sans-serif;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
  background: var(--white);
  color: var(--slate);
  font-family: var(--ff-b);
  font-size: 16px;
  line-height: 1.6;
  overflow-x: hidden;
}

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: var(--off); }
::-webkit-scrollbar-thumb { background: var(--blue-lt); border-radius: 2px; }

/* ─── DECORATIVE PATTERNS ─── */
.dot-pattern {
  background-image: radial-gradient(circle, var(--blue-xlt) 1.2px, transparent 1.2px);
  background-size: 22px 22px;
}
.line-pattern {
  background-image:
    linear-gradient(var(--border) 1px, transparent 1px),
    linear-gradient(90deg, var(--border) 1px, transparent 1px);
  background-size: 48px 48px;
}
.cross-pattern {
  background-image:
    linear-gradient(var(--blue-xlt) 1px, transparent 1px),
    linear-gradient(90deg, var(--blue-xlt) 1px, transparent 1px);
  background-size: 32px 32px;
  background-position: -0.5px -0.5px;
}

/* ─── HEADER ─── */
header {
  position: fixed; top: 0; left: 0; right: 0; z-index: 100;
  height: 68px;
  background: rgba(255,255,255,0.96);
  backdrop-filter: blur(12px);
  border-bottom: 2px solid var(--border);
  display: flex; align-items: center;
}
.header-inner {
  max-width: 1280px; margin: 0 auto; width: 100%;
  padding: 0 40px;
  display: flex; align-items: center; gap: 0;
}

/* Logo */
.logo {
  display: flex; align-items: center; gap: 10px;
  text-decoration: none; flex-shrink: 0;
  margin-right: 48px;
}
.logo-mark {
  width: 38px; height: 38px;
  background: var(--blue);
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  position: relative; overflow: hidden;
}
.logo-mark::before {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, var(--blue-mid), var(--steel));
}
.logo-mark i { position: relative; color: white; font-size: 1rem; }
.logo-name {
  font-family: var(--ff-d);
  font-size: 1.45rem;
  letter-spacing: 3px;
  color: var(--steel);
}
.logo-name span { color: var(--blue); }

/* Nav links */
.nav-links {
  display: flex; align-items: center; gap: 2px;
  list-style: none; flex: 1;
}
.nav-links a {
  font-family: var(--ff-h);
  font-size: 0.8rem;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gray);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  display: flex; align-items: center; gap: 6px;
  transition: all .2s;
}
.nav-links a:hover, .nav-links a.active {
  color: var(--blue);
  background: var(--blue-bg);
}
.nav-links a i { font-size: 0.7rem; }

/* Header right */
.header-right { display: flex; align-items: center; gap: 10px; }

.cart-btn {
  position: relative;
  background: var(--blue-bg);
  border: 1.5px solid var(--border);
  color: var(--blue);
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  font-family: var(--ff-h);
  font-size: 0.8rem;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  display: flex; align-items: center; gap: 8px;
  transition: all .2s;
}
.cart-btn:hover { background: var(--blue); color: white; border-color: var(--blue); }
.cart-badge {
  position: absolute; top: -7px; right: -7px;
  background: var(--blue); color: white;
  width: 20px; height: 20px; border-radius: 50%;
  font-size: 0.65rem;
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; border: 2px solid white;
  transition: transform .3s cubic-bezier(.34,1.56,.64,1);
}
.cart-badge.bump { transform: scale(1.5); }

.btn-auth {
  font-family: var(--ff-h);
  font-size: 0.8rem;
  letter-spacing: 2px;
  text-transform: uppercase;
  background: var(--blue);
  color: white;
  padding: 9px 20px;
  border: none; border-radius: 8px;
  text-decoration: none;
  cursor: pointer;
  transition: all .2s;
  display: flex; align-items: center; gap: 6px;
}
.btn-auth:hover { background: var(--steel); color: white; transform: translateY(-1px); }

.btn-register-nav {
  font-family: var(--ff-h);
  font-size: 0.8rem;
  letter-spacing: 2px;
  text-transform: uppercase;
  background: none;
  color: var(--blue);
  padding: 8px 18px;
  border: 1.5px solid var(--blue);
  border-radius: 8px;
  text-decoration: none;
  transition: all .2s;
  display: flex; align-items: center; gap: 6px;
}
.btn-register-nav:hover { background: var(--blue); color: white; }

/* User dropdown */
.user-menu { position: relative; }
.user-trigger {
  display: flex; align-items: center; gap: 8px;
  background: var(--blue-bg);
  border: 1.5px solid var(--border);
  color: var(--slate);
  padding: 8px 14px;
  border-radius: 8px; cursor: pointer;
  font-family: var(--ff-h);
  font-size: 0.8rem; letter-spacing: 1px;
  transition: all .2s; white-space: nowrap;
}
.user-trigger:hover { border-color: var(--blue); }
.user-trigger .u-email { color: var(--blue); max-width: 140px; overflow: hidden; text-overflow: ellipsis; }
.user-dd {
  position: absolute; top: calc(100% + 8px); right: 0;
  background: white;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  min-width: 210px;
  box-shadow: var(--shadow-h);
  opacity: 0; pointer-events: none;
  transform: translateY(-8px);
  transition: all .2s; z-index: 200;
  overflow: hidden;
}
.user-dd.show { opacity: 1; pointer-events: all; transform: translateY(0); }
.dd-badge {
  padding: 12px 16px;
  background: var(--blue-bg);
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; gap: 8px;
  font-family: var(--ff-h);
  font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
  color: var(--blue);
}
.dd-item a {
  display: flex; align-items: center; gap: 10px;
  padding: 11px 16px;
  color: var(--gray);
  text-decoration: none;
  font-family: var(--ff-h);
  font-size: 0.8rem; letter-spacing: 1px;
  transition: all .15s;
}
.dd-item a:hover { color: var(--blue); background: var(--blue-bg); }
.dd-item a i { color: var(--blue-lt); width: 14px; text-align: center; }
.dd-divider { border: none; border-top: 1px solid var(--border); margin: 4px 0; }
.dd-logout { padding: 10px 16px; }
.btn-logout {
  width: 100%;
  font-family: var(--ff-h);
  font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase;
  background: none; border: 1.5px solid #ef4444; color: #ef4444;
  padding: 8px; border-radius: 6px; cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: all .2s;
}
.btn-logout:hover { background: rgba(239,68,68,0.08); }

/* ─── HERO ─── */
#hero {
  min-height: 100vh;
  display: flex; align-items: center;
  padding: 100px 0 60px;
  position: relative; overflow: hidden;
  background: var(--white);
}

.hero-bg-dots {
  position: absolute; inset: 0; z-index: 0; opacity: 0.55;
}
.hero-bg-dots .dot-pattern {
  position: absolute; inset: 0;
}
.hero-blue-bar {
  position: absolute; top: 0; right: 0;
  width: 45%; height: 100%;
  background: linear-gradient(135deg, var(--blue-bg) 0%, var(--off2) 100%);
  z-index: 0;
  clip-path: polygon(12% 0, 100% 0, 100% 100%, 0% 100%);
}
.hero-blue-bar::before {
  content: '';
  position: absolute; inset: 0;
  opacity: 0.4;
}
.hero-blue-bar .cross-pattern {
  position: absolute; inset: 0; opacity: 0.5;
}

.orb {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
}
.orb-1 {
  width: 320px; height: 320px;
  background: radial-gradient(circle, rgba(59,130,246,0.12) 0%, transparent 70%);
  top: 10%; left: -80px;
  animation: floatOrb 8s ease-in-out infinite;
}
.orb-2 {
  width: 200px; height: 200px;
  background: radial-gradient(circle, rgba(37,99,235,0.1) 0%, transparent 70%);
  bottom: 15%; right: 10%;
  animation: floatOrb 6s ease-in-out infinite reverse;
}

.corner-ornament {
  position: absolute; top: 80px; right: 32px; z-index: 1;
  opacity: 0.18;
}
.corner-ornament svg { width: 160px; height: 160px; }

.lines-ornament {
  position: absolute; bottom: 60px; left: 40px; z-index: 1;
  opacity: 0.12;
}
.lines-ornament svg { width: 120px; height: 80px; }

@keyframes floatOrb {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-24px) scale(1.05); }
}

.hero-inner {
  max-width: 1280px; margin: 0 auto; width: 100%;
  padding: 0 40px;
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 60px; align-items: center;
  position: relative; z-index: 1;
}

.hero-eyebrow {
  font-family: var(--ff-h);
  font-size: 0.75rem; letter-spacing: 5px; text-transform: uppercase;
  color: var(--blue);
  display: flex; align-items: center; gap: 12px;
  margin-bottom: 20px;
}
.hero-eyebrow::before { content: ''; width: 36px; height: 2px; background: var(--blue); }

.hero-title {
  font-family: var(--ff-d);
  font-size: clamp(4rem, 6.5vw, 7rem);
  line-height: 0.92;
  letter-spacing: 2px;
  color: var(--steel);
  margin-bottom: 24px;
}
.hero-title .line-blue { color: var(--blue); display: block; }
.hero-title .line-outline {
  -webkit-text-stroke: 2px var(--blue-lt);
  color: transparent;
  display: block;
}

.hero-desc {
  font-size: 1rem;
  color: var(--gray);
  max-width: 420px;
  line-height: 1.75;
  margin-bottom: 36px;
}

.hero-cta { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; }

.btn-hero-primary {
  font-family: var(--ff-h);
  font-size: 0.85rem; letter-spacing: 2.5px; text-transform: uppercase;
  background: var(--blue);
  color: white; padding: 14px 32px;
  border: none; border-radius: 8px;
  text-decoration: none; cursor: pointer;
  display: inline-flex; align-items: center; gap: 8px;
  transition: all .25s;
  box-shadow: 0 4px 16px rgba(37,99,235,0.3);
}
.btn-hero-primary:hover {
  background: var(--steel);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 8px 28px rgba(37,99,235,0.35);
}

.btn-hero-outline {
  font-family: var(--ff-h);
  font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase;
  background: none; color: var(--slate);
  padding: 13px 28px;
  border: 1.5px solid var(--border2);
  border-radius: 8px; text-decoration: none;
  transition: all .2s;
}
.btn-hero-outline:hover { border-color: var(--blue); color: var(--blue); }

.hero-stats {
  display: flex; gap: 32px; flex-wrap: wrap;
  margin-top: 52px; padding-top: 40px;
  border-top: 1.5px solid var(--border);
}
.stat-num {
  font-family: var(--ff-d);
  font-size: 2.4rem; color: var(--blue); letter-spacing: 1px;
}
.stat-label {
  font-family: var(--ff-h);
  font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;
  color: var(--gray-lt); margin-top: 2px;
}

.hero-visual { position: relative; display: flex; justify-content: center; align-items: center; }
.hero-frame {
  width: 100%; max-width: 480px;
  aspect-ratio: 4/3;
  background: var(--white);
  border: 2px solid var(--border);
  border-radius: 16px;
  overflow: hidden; position: relative;
  box-shadow: var(--shadow-h);
}
.hero-frame img { width: 100%; height: 100%; object-fit: cover; }
.hero-frame-placeholder {
  width: 100%; height: 100%;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center; gap: 16px;
  background: var(--blue-bg);
}
.hero-frame-placeholder svg { width: 100px; height: 70px; opacity: 0.25; }
.hero-frame-placeholder span {
  font-family: var(--ff-d);
  font-size: 1.1rem; letter-spacing: 4px;
  color: var(--blue-lt);
}

.frame-badge {
  position: absolute; top: 16px; left: 16px;
  background: var(--blue); color: white;
  font-family: var(--ff-h);
  font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase;
  padding: 5px 12px; border-radius: 4px;
}
.frame-corner {
  position: absolute; bottom: 16px; right: 16px;
  width: 40px; height: 40px; border-radius: 50%;
  background: rgba(37,99,235,0.15);
  border: 1.5px solid rgba(37,99,235,0.3);
  display: flex; align-items: center; justify-content: center;
  color: var(--blue); font-size: 1rem;
}

.float-card {
  position: absolute; bottom: -16px; left: -24px;
  background: white; border: 1.5px solid var(--border);
  border-radius: 12px; padding: 14px 20px;
  box-shadow: var(--shadow-h);
  display: flex; align-items: center; gap: 12px;
  animation: floatOrb 5s ease-in-out infinite;
}
.fc-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--blue); }
.fc-text { font-family: var(--ff-h); font-size: 0.8rem; letter-spacing: 1px; color: var(--slate); }
.fc-num { font-family: var(--ff-d); font-size: 1.2rem; color: var(--blue); line-height: 1; }

/* ─── MARQUEE ─── */
.marquee-wrap {
  overflow: hidden;
  background: var(--blue);
  padding: 14px 0;
  border-top: 2px solid var(--steel);
  border-bottom: 2px solid var(--steel);
}
.marquee-track {
  display: flex; width: max-content;
  animation: marquee 22s linear infinite;
}
.marquee-track span {
  font-family: var(--ff-d);
  font-size: 0.9rem; letter-spacing: 4px;
  color: rgba(255,255,255,0.9);
  padding: 0 36px; white-space: nowrap;
}
.marquee-track span::after { content: '//'; margin-left: 36px; opacity: 0.4; }
@keyframes marquee {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}

/* ─── PRODUCTS SECTION ─── */
#produk {
  padding: 100px 0;
  background: var(--off);
  position: relative;
}
.prod-bg {
  position: absolute; inset: 0; z-index: 0; opacity: 0.4;
}
.prod-bg .line-pattern { position: absolute; inset: 0; }

.section-head {
  max-width: 1280px; margin: 0 auto;
  padding: 0 40px 56px;
  display: flex; align-items: flex-end; justify-content: space-between;
  position: relative; z-index: 1;
}
.sec-eyebrow {
  font-family: var(--ff-h);
  font-size: 0.7rem; letter-spacing: 5px; text-transform: uppercase;
  color: var(--blue);
  display: flex; align-items: center; gap: 10px;
  margin-bottom: 10px;
}
.sec-eyebrow::before { content: ''; width: 20px; height: 2px; background: var(--blue); }
.sec-title {
  font-family: var(--ff-d);
  font-size: clamp(2.5rem, 4vw, 4rem);
  line-height: 1; letter-spacing: 1px;
  color: var(--steel);
}

.filter-group {
  display: flex; gap: 8px;
}
.filter-pill {
  font-family: var(--ff-h);
  font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
  background: white;
  color: var(--gray);
  padding: 8px 18px;
  border: 1.5px solid var(--border2);
  border-radius: 100px; cursor: pointer;
  transition: all .2s;
}
.filter-pill:hover, .filter-pill.active {
  background: var(--blue); color: white;
  border-color: var(--blue);
}

/* ─── PRODUCT GRID ─── */
.prod-grid {
  max-width: 1280px; margin: 0 auto;
  padding: 0 40px;
  display: grid; grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  position: relative; z-index: 1;
}

.prod-card {
  background: white;
  border: 1.5px solid var(--border);
  border-radius: 16px;
  overflow: hidden;
  transition: all .3s cubic-bezier(.25,.46,.45,.94);
  position: relative;
}
.prod-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-h);
  border-color: var(--blue-xlt);
}

.prod-card::after {
  content: '';
  position: absolute; top: 0; right: 0;
  width: 60px; height: 60px;
  background: linear-gradient(225deg, var(--blue-bg) 50%, transparent 50%);
  pointer-events: none;
}

.prod-img-wrap {
  position: relative; aspect-ratio: 4/3; overflow: hidden;
  background: var(--blue-bg);
}
.prod-img-wrap img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .5s cubic-bezier(.25,.46,.45,.94);
}
.prod-card:hover .prod-img-wrap img { transform: scale(1.06); }

.prod-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(30,58,95,0.15) 0%, transparent 60%);
  pointer-events: none;
}

.prod-tag {
  position: absolute; top: 14px; left: 14px;
  font-family: var(--ff-h);
  font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase;
  background: var(--blue); color: white;
  padding: 4px 10px; border-radius: 4px;
}

.prod-num {
  position: absolute; bottom: 12px; right: 14px;
  font-family: var(--ff-d);
  font-size: 3.5rem;
  color: rgba(37,99,235,0.08);
  line-height: 1; pointer-events: none;
}

.prod-body { padding: 22px 22px 20px; }

.prod-type {
  font-family: var(--ff-h);
  font-size: 0.7rem; letter-spacing: 2.5px; text-transform: uppercase;
  color: var(--gray-lt); margin-bottom: 6px;
}
.prod-name {
  font-family: var(--ff-h);
  font-size: 1.3rem; font-weight: 700; letter-spacing: 0.3px;
  color: var(--steel); line-height: 1.2; margin-bottom: 10px;
}
.prod-price {
  font-family: var(--ff-d);
  font-size: 1.7rem; color: var(--blue);
  letter-spacing: 0.5px; margin-bottom: 16px;
}

.prod-footer {
  display: flex; align-items: center; justify-content: space-between;
  padding-top: 14px;
  border-top: 1.5px solid var(--border);
}

.prod-stock {
  font-family: var(--ff-h);
  font-size: 0.7rem; letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--gray-lt);
  display: flex; align-items: center; gap: 6px;
}
.stock-dot {
  width: 7px; height: 7px; border-radius: 50%;
  background: #22c55e;
  animation: pulse 2s infinite;
}
@keyframes pulse {
  0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
  50% { opacity: 0.7; box-shadow: 0 0 0 4px rgba(34,197,94,0); }
}

.btn-add {
  font-family: var(--ff-h);
  font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
  background: var(--blue-bg);
  color: var(--blue);
  border: 1.5px solid var(--blue-xlt);
  padding: 9px 16px; border-radius: 8px;
  cursor: pointer;
  display: flex; align-items: center; gap: 6px;
  transition: all .2s;
}
.btn-add:hover { background: var(--blue); color: white; border-color: var(--blue); }
.btn-add.added { background: #22c55e; color: white; border-color: #22c55e; }

.quick-view {
  display: block;
  padding: 0 22px 16px;
  font-family: var(--ff-h);
  font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;
  color: var(--blue-lt); text-decoration: none;
  transition: color .2s;
}
.quick-view:hover { color: var(--blue); }

/* ─── CART DRAWER ─── */
.cart-overlay {
  position: fixed; inset: 0; z-index: 200;
  background: rgba(30,58,95,0.35);
  opacity: 0; pointer-events: none;
  transition: opacity .3s;
  backdrop-filter: blur(3px);
}
.cart-overlay.open { opacity: 1; pointer-events: all; }

.cart-drawer {
  position: fixed; top: 0; right: 0; bottom: 0; z-index: 201;
  width: 420px; max-width: 100vw;
  background: white;
  border-left: 2px solid var(--border);
  display: flex; flex-direction: column;
  transform: translateX(100%);
  transition: transform .35s cubic-bezier(.4,0,.2,1);
  box-shadow: -8px 0 40px rgba(37,99,235,0.12);
}
.cart-drawer.open { transform: translateX(0); }

.cart-drawer::before {
  content: '';
  position: absolute; top: 0; right: 0;
  width: 200px; height: 200px;
  background-image: radial-gradient(circle, var(--blue-xlt) 1px, transparent 1px);
  background-size: 18px 18px;
  opacity: 0.5; pointer-events: none;
}

.cart-head {
  padding: 24px 28px;
  border-bottom: 1.5px solid var(--border);
  background: var(--blue-bg);
  display: flex; align-items: center; justify-content: space-between;
  position: relative;
}
.cart-title {
  font-family: var(--ff-d);
  font-size: 2rem; letter-spacing: 2px; color: var(--steel);
}
.cart-sub {
  font-family: var(--ff-h);
  font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;
  color: var(--blue); margin-top: 2px;
}
.cart-close {
  background: white; border: 1.5px solid var(--border);
  color: var(--slate); width: 36px; height: 36px;
  border-radius: 8px; cursor: pointer; font-size: 1rem;
  display: flex; align-items: center; justify-content: center;
  transition: all .2s;
}
.cart-close:hover { border-color: #ef4444; color: #ef4444; }

.cart-body {
  flex: 1; overflow-y: auto;
  padding: 20px 28px;
  display: flex; flex-direction: column; gap: 14px;
}

.cart-empty-state {
  flex: 1; display: flex; flex-direction: column;
  align-items: center; justify-content: center; gap: 16px;
  padding: 60px 0; color: var(--gray-lt);
}
.cart-empty-state svg { width: 72px; height: 72px; opacity: 0.3; }
.cart-empty-state p {
  font-family: var(--ff-h);
  font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase;
}

.cart-item {
  display: flex; gap: 14px; align-items: flex-start;
  padding: 14px;
  background: var(--blue-bg);
  border: 1.5px solid var(--border);
  border-radius: 10px;
  animation: slideIn .25s ease;
}
@keyframes slideIn {
  from { opacity: 0; transform: translateX(16px); }
  to   { opacity: 1; transform: translateX(0); }
}

.ci-img {
  width: 68px; height: 68px; border-radius: 8px;
  object-fit: cover;
  border: 1.5px solid var(--border); flex-shrink: 0;
}
.ci-img-ph {
  width: 68px; height: 68px; border-radius: 8px;
  background: white; border: 1.5px solid var(--border);
  flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  color: var(--blue-lt); font-size: 1.4rem;
}

.ci-info { flex: 1; min-width: 0; }
.ci-name {
  font-family: var(--ff-h);
  font-size: 0.95rem; font-weight: 700;
  color: var(--steel); margin-bottom: 3px;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.ci-type {
  font-size: 0.72rem; color: var(--gray-lt);
  letter-spacing: 1px; text-transform: uppercase;
  font-family: var(--ff-h);
  margin-bottom: 10px;
}
.ci-controls { display: flex; align-items: center; gap: 8px; }
.qty-btn {
  width: 26px; height: 26px;
  background: white; border: 1.5px solid var(--border2);
  color: var(--slate); border-radius: 6px; cursor: pointer;
  font-size: 0.9rem;
  display: flex; align-items: center; justify-content: center;
  transition: all .15s;
}
.qty-btn:hover { border-color: var(--blue); color: var(--blue); }
.qty-val {
  font-family: var(--ff-h);
  font-size: 1rem; font-weight: 700;
  color: var(--slate); min-width: 22px; text-align: center;
}

.ci-right {
  display: flex; flex-direction: column; align-items: flex-end; gap: 8px; flex-shrink: 0;
}
.ci-price {
  font-family: var(--ff-d);
  font-size: 1.2rem; color: var(--blue); white-space: nowrap;
}
.ci-remove {
  background: none; border: none; color: var(--gray-lt);
  cursor: pointer; font-size: 0.85rem; padding: 4px;
  transition: color .2s;
}
.ci-remove:hover { color: #ef4444; }

.cart-foot {
  padding: 22px 28px;
  border-top: 1.5px solid var(--border);
  background: var(--off);
}
.total-row {
  display: flex; justify-content: space-between; align-items: baseline;
  margin-bottom: 18px;
}
.total-label {
  font-family: var(--ff-h);
  font-size: 0.75rem; letter-spacing: 3px; text-transform: uppercase;
  color: var(--gray);
}
.total-val {
  font-family: var(--ff-d);
  font-size: 2rem; color: var(--steel); letter-spacing: 1px;
}
.btn-checkout {
  width: 100%;
  font-family: var(--ff-d);
  font-size: 1.1rem; letter-spacing: 3px;
  background: var(--blue); color: white;
  border: none; border-radius: 10px;
  padding: 16px;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: 10px;
  transition: all .2s;
}
.btn-checkout:hover {
  background: var(--steel);
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(37,99,235,0.3);
}
.cart-note {
  font-size: 0.72rem; color: var(--gray-lt);
  text-align: center; margin-top: 10px;
}
.cart-note.logged-in { color: #22c55e; }

/* ─── FOOTER ─── */
#footer {
  background: var(--steel);
  color: white;
  padding: 52px 40px 36px;
  position: relative; overflow: hidden;
}
#footer::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0; height: 3px;
  background: linear-gradient(90deg, var(--blue), var(--blue-lt));
}
#footer::after {
  content: '';
  position: absolute; inset: 0; opacity: 0.04;
  background-image: radial-gradient(circle, white 1px, transparent 1px);
  background-size: 24px 24px;
  pointer-events: none;
}
.footer-inner {
  max-width: 1280px; margin: 0 auto;
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 24px;
  position: relative; z-index: 1;
}
.footer-logo {
  font-family: var(--ff-d);
  font-size: 1.5rem; letter-spacing: 4px;
  color: white;
}
.footer-logo span { color: var(--blue-xlt); }
.footer-links { display: flex; gap: 28px; }
.footer-links a {
  font-family: var(--ff-h);
  font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
  color: rgba(255,255,255,0.5); text-decoration: none;
  transition: color .2s;
}
.footer-links a:hover { color: var(--blue-xlt); }
.footer-copy {
  font-size: 0.75rem; color: rgba(255,255,255,0.35);
  letter-spacing: 0.5px;
}

/* ─── BACK TO TOP ─── */
.back-top {
  position: fixed; bottom: 28px; right: 28px; z-index: 99;
  width: 46px; height: 46px; border-radius: 10px;
  background: var(--blue); color: white;
  display: flex; align-items: center; justify-content: center;
  text-decoration: none; font-size: 0.9rem;
  box-shadow: 0 4px 16px rgba(37,99,235,0.35);
  transition: all .2s;
}
.back-top:hover { background: var(--steel); color: white; transform: translateY(-4px); }

/* ─── TOAST ─── */
.toast-msg {
  position: fixed; bottom: 32px; left: 50%; z-index: 300;
  transform: translateX(-50%) translateY(80px);
  background: white;
  border: 1.5px solid var(--blue);
  color: var(--slate); padding: 13px 22px;
  border-radius: 10px;
  font-family: var(--ff-h);
  font-size: 0.85rem; letter-spacing: 1px;
  display: flex; align-items: center; gap: 10px;
  box-shadow: 0 8px 32px rgba(37,99,235,0.2);
  transition: transform .3s cubic-bezier(.34,1.56,.64,1);
  pointer-events: none;
}
.toast-msg.show { transform: translateX(-50%) translateY(0); }
.toast-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--blue); }

/* ─── RESPONSIVE ─── */
@media (max-width: 1024px) {
  .hero-inner { grid-template-columns: 1fr; }
  .hero-visual { display: none; }
  .hero-blue-bar { display: none; }
  .prod-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
  .header-inner { padding: 0 20px; }
  .nav-links, .filter-group { display: none; }
  .hero-inner { padding: 0 20px; }
  .prod-grid { grid-template-columns: 1fr; padding: 0 20px; }
  .section-head { padding: 0 20px 36px; flex-direction: column; align-items: flex-start; gap: 20px; }
  .cart-drawer { width: 100vw; }
  #footer { padding: 40px 20px 28px; }
  .footer-inner { flex-direction: column; gap: 16px; }
}
</style>
</head>
<body>

<!-- ─── DECORATIVE ORNAMENTS (Global) ─── -->
<div class="orb orb-1" style="position:fixed;z-index:0;pointer-events:none;"></div>

<!-- ─── HEADER ─── -->
<header>
  <div class="header-inner">
    <a href="/" class="logo">
      <div class="logo-mark"><i class="fas fa-store"></i></div>
      <span class="logo-name">I SHOW <span>STORE</span></span>
    </a>

    <ul class="nav-links">
      <li><a href="/" class="active"><i class="fas fa-home"></i> Home</a></li>
      <li><a href="#produk"><i class="fas fa-box"></i> Produk</a></li>
    </ul>

    <div class="header-right">
      <!-- Cart button -->
      <button class="cart-btn" onclick="toggleCart()">
        <i class="fas fa-shopping-bag"></i> Keranjang
        <span class="cart-badge" id="cartBadge">0</span>
      </button>

      @if (!Auth::check())
        <a href="/admin" class="btn-auth"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="/register" class="btn-register-nav"><i class="fas fa-user-plus"></i> Register</a>
      @else
        <div class="user-menu">
          <button class="user-trigger" onclick="toggleDd()" id="userTrigger">
            <i class="fas fa-user-circle" style="color:var(--blue)"></i>
            <span class="u-email">{{ Auth::user()->email }}</span>
            <i class="fas fa-chevron-down" style="font-size:.6rem;color:var(--gray-lt)" id="ddChevron"></i>
          </button>
          <div class="user-dd" id="userDd">
            <div class="dd-badge">
              <i class="fas fa-id-badge"></i> Level: {{ Auth::user()->role }}
            </div>
            <div class="dd-item">
              <a href="/admin"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </div>
            <hr class="dd-divider">
            <div class="dd-logout">
              <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                  <i class="fas fa-sign-out-alt"></i> Log Out
                </button>
              </form>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</header>

<!-- ─── HERO ─── -->
<section id="hero">
  <div class="hero-bg-dots"><div class="dot-pattern" style="position:absolute;inset:0;"></div></div>
  <div class="hero-blue-bar"><div class="cross-pattern" style="position:absolute;inset:0;"></div></div>

  <div class="corner-ornament">
    <svg viewBox="0 0 160 160" fill="none" stroke="#1a56db" stroke-width="1.5">
      <rect x="10" y="10" width="140" height="140" rx="4"/>
      <line x1="10" y1="40" x2="150" y2="40"/>
      <line x1="10" y1="70" x2="150" y2="70"/>
      <line x1="40" y1="10" x2="40" y2="150"/>
      <circle cx="80" cy="100" r="28"/>
      <circle cx="80" cy="100" r="12"/>
      <line x1="80" y1="72" x2="80" y2="60"/>
      <line x1="80" y1="128" x2="80" y2="140"/>
    </svg>
  </div>

  <div class="lines-ornament">
    <svg viewBox="0 0 120 80" fill="none" stroke="#1a56db" stroke-width="1.5">
      <line x1="0" y1="8"  x2="120" y2="8"/>
      <line x1="0" y1="24" x2="120" y2="24"/>
      <line x1="0" y1="40" x2="80"  y2="40"/>
      <line x1="0" y1="56" x2="60"  y2="56"/>
      <line x1="0" y1="72" x2="40"  y2="72"/>
      <circle cx="10" cy="8" r="3" fill="#1a56db"/>
      <circle cx="10" cy="24" r="3" fill="#1a56db"/>
    </svg>
  </div>

  <div class="hero-inner">
    <div>
      <div class="hero-eyebrow">Automotive Parts Store</div>
      <h1 class="hero-title">
        WHERE
        <span class="line-blue">QUALITY</span>
        <span class="line-outline">PERFORMS</span>
      </h1>
      <p class="hero-desc">
        Sparepart dan aksesori otomotif premium. Dipilih untuk ketepatan, diuji untuk performa — cocok untuk setiap kendaraan Anda.
      </p>
      <div class="hero-cta">
        <a href="#produk" class="btn-hero-primary">
          <i class="fas fa-bolt"></i> Lihat Produk
        </a>
        <a href="/admin" class="btn-hero-outline">Dashboard →</a>
      </div>
      <div class="hero-stats">
        <div>
          <div class="stat-num">500+</div>
          <div class="stat-label">Produk</div>
        </div>
        <div>
          <div class="stat-num">24H</div>
          <div class="stat-label">Pengiriman</div>
        </div>
        <div>
          <div class="stat-num">98%</div>
          <div class="stat-label">Kepuasan</div>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-frame">
        <img src="assets/img/hero-img.png" alt="Hero" onerror="this.style.display='none'">
        <div class="hero-frame-placeholder">
          <svg viewBox="0 0 100 60" fill="none" stroke="#3b82f6" stroke-width="1.5">
            <rect x="8" y="18" width="84" height="32" rx="4"/>
            <circle cx="24" cy="50" r="8"/>
            <circle cx="76" cy="50" r="8"/>
            <path d="M32 18 L42 8 L58 8 L68 18"/>
            <line x1="45" y1="18" x2="55" y2="18"/>
          </svg>
          <span>CAR SPEED STORE</span>
        </div>
        <div class="frame-badge"><i class="fas fa-check me-1"></i> Premium Parts</div>
        <div class="frame-corner"><i class="fas fa-bolt"></i></div>
      </div>
      <div class="float-card">
        <div class="fc-dot"></div>
        <div>
          <div class="fc-num">500+</div>
          <div class="fc-text">Produk Tersedia</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ─── MARQUEE ─── -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <span>Premium Spare Parts</span>
    <span>Fast Delivery</span>
    <span>Guaranteed Quality</span>
    <span>Automotive Excellence</span>
    <span>Trusted Since 2023</span>
    <span>Premium Spare Parts</span>
    <span>Fast Delivery</span>
    <span>Guaranteed Quality</span>
    <span>Automotive Excellence</span>
    <span>Trusted Since 2023</span>
  </div>
</div>

<!-- ─── PRODUCTS ─── -->
<section id="produk">
  <div class="prod-bg"><div class="line-pattern" style="position:absolute;inset:0;"></div></div>

  <div class="section-head">
    <div>
      <div class="sec-eyebrow">Katalog</div>
      <h2 class="sec-title">OUR PRODUCTS</h2>
    </div>
    <div class="filter-group">
      <button class="filter-pill active">All</button>
      <button class="filter-pill">Engine</button>
      <button class="filter-pill">Exterior</button>
      <button class="filter-pill">Interior</button>
    </div>
  </div>

  <div class="prod-grid" id="prodGrid">

    @foreach ($produk as $p)
    <div class="prod-card">
      <div class="prod-img-wrap">
        <img src="storage/{{ $p->image }}" alt="{{ $p->nama }}"
             onerror="this.src='';this.style.display='none'">
        <div class="prod-overlay"></div>
        <div class="prod-tag">In Stock</div>
        <div class="prod-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
      </div>
      <div class="prod-body">
        <div class="prod-type">{{ $p->tipe }}</div>
        <div class="prod-name">{{ $p->nama }}</div>
        <div class="prod-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
        <div class="prod-footer">
          <div class="prod-stock">
            <div class="stock-dot"></div> {{ $p->stok }} unit
          </div>

          {{-- ── REVISI: Tombol Cart / Login berdasarkan status login ── --}}
          @if (Auth::check())
            @if (Auth::user()->role == 'Guest')
              {{-- Guest yang sudah login: bisa tambah ke cart --}}
              <button class="btn-add"
                onclick="addToCart(this, '{{ addslashes($p->nama) }}', {{ $p->harga }}, '{{ $p->tipe }}', '{{ Storage::url($p->image) }}')">
                <i class="fas fa-plus"></i> Cart
              </button>
            @else
              {{-- Admin/role lain: tidak perlu tombol cart --}}
              <span style="font-family:var(--ff-h);font-size:0.7rem;color:var(--gray-lt);letter-spacing:1px;">
                <i class="fas fa-shield-alt"></i> Admin
              </span>
            @endif
          @else
            {{-- Belum login: arahkan ke halaman login --}}
            <a href="/login" class="btn-add" style="text-decoration:none;">
              <i class="fas fa-sign-in-alt"></i> Login
            </a>
          @endif

        </div>
      </div>
      <a href="storage/{{ $p->image }}" class="quick-view" target="_blank">
        <i class="fas fa-eye me-1"></i> Quick View
      </a>
    </div>
    @endforeach

    {{-- ─── DEMO CARDS ─── --}}
    <div class="prod-card">
      <div class="prod-img-wrap">
        <div style="width:100%;height:100%;background:var(--blue-bg);display:flex;align-items:center;justify-content:center;color:var(--blue-lt);font-size:3rem;"><i class="fas fa-circle-notch"></i></div>
        <div class="prod-overlay"></div>
        <div class="prod-tag">In Stock</div>
        <div class="prod-num">01</div>
      </div>
      <div class="prod-body">
        <div class="prod-type">Brake System</div>
        <div class="prod-name">High-Performance Brake Disc</div>
        <div class="prod-price">Rp 450.000</div>
        <div class="prod-footer">
          <div class="prod-stock"><div class="stock-dot"></div> 24 unit</div>
          <button class="btn-add" onclick="addToCart(this,'Brake Disc',450000,'Brake System','')">
            <i class="fas fa-plus"></i> Cart
          </button>
        </div>
      </div>
      <a href="#" class="quick-view"><i class="fas fa-eye me-1"></i> Quick View</a>
    </div>

    <div class="prod-card">
      <div class="prod-img-wrap">
        <div style="width:100%;height:100%;background:var(--blue-bg);display:flex;align-items:center;justify-content:center;color:var(--blue-lt);font-size:3rem;"><i class="fas fa-wind"></i></div>
        <div class="prod-overlay"></div>
        <div class="prod-tag">In Stock</div>
        <div class="prod-num">02</div>
      </div>
      <div class="prod-body">
        <div class="prod-type">Engine</div>
        <div class="prod-name">Sport Air Filter K&N</div>
        <div class="prod-price">Rp 280.000</div>
        <div class="prod-footer">
          <div class="prod-stock"><div class="stock-dot"></div> 12 unit</div>
          <button class="btn-add" onclick="addToCart(this,'Sport Air Filter',280000,'Engine','')">
            <i class="fas fa-plus"></i> Cart
          </button>
        </div>
      </div>
      <a href="#" class="quick-view"><i class="fas fa-eye me-1"></i> Quick View</a>
    </div>

    <div class="prod-card">
      <div class="prod-img-wrap">
        <div style="width:100%;height:100%;background:var(--blue-bg);display:flex;align-items:center;justify-content:center;color:var(--blue-lt);font-size:3rem;"><i class="fas fa-car-side"></i></div>
        <div class="prod-overlay"></div>
        <div class="prod-tag">In Stock</div>
        <div class="prod-num">03</div>
      </div>
      <div class="prod-body">
        <div class="prod-type">Suspension</div>
        <div class="prod-name">Coilover Suspension Kit</div>
        <div class="prod-price">Rp 3.500.000</div>
        <div class="prod-footer">
          <div class="prod-stock"><div class="stock-dot"></div> 5 unit</div>
          <button class="btn-add" onclick="addToCart(this,'Coilover Suspension',3500000,'Suspension','')">
            <i class="fas fa-plus"></i> Cart
          </button>
        </div>
      </div>
      <a href="#" class="quick-view"><i class="fas fa-eye me-1"></i> Quick View</a>
    </div>

  </div>
</section>

<!-- ─── FOOTER ─── -->
<footer id="footer">
  <div class="footer-inner">
    <div class="footer-logo">I SHOW <span>STORE</span></div>
    <div class="footer-links">
      <a href="/">Home</a>
      <a href="#produk">Products</a>
      <a href="#">Privacy</a>
      <a href="#">Terms</a>
    </div>
    <div class="footer-copy">
      © 2025 I Show Store · RPL Tamsis 2
    </div>
  </div>
</footer>

<a href="#" class="back-top"><i class="fas fa-arrow-up"></i></a>

<!-- ─── CART DRAWER ─── -->
<div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-head">
    <div>
      <div class="cart-title">KERANJANG</div>
      <div class="cart-sub" id="drawerSub">0 item dipilih</div>
    </div>
    <button class="cart-close" onclick="toggleCart()">✕</button>
  </div>
  <div class="cart-body" id="cartBody">
    <div class="cart-empty-state" id="cartEmpty">
      <svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="35" cy="75" r="8"/><circle cx="70" cy="75" r="8"/>
        <path d="M10 20 L20 20 L35 60 L70 60 L85 30 L25 30"/>
      </svg>
      <p>Keranjang masih kosong</p>
    </div>
  </div>
  <div class="cart-foot" id="cartFoot" style="display:none;">
    <div class="total-row">
      <div class="total-label">Total Belanja</div>
      <div class="total-val" id="totalVal">Rp 0</div>
    </div>
    <button class="btn-checkout" onclick="checkout()">
      <i class="fas fa-credit-card"></i> CHECKOUT
    </button>

    {{-- ── REVISI: Pesan bawah tombol checkout sesuai status login ── --}}
    @if (Auth::check())
      <p class="cart-note logged-in">
        <i class="fas fa-check-circle"></i> Login sebagai {{ Auth::user()->email }}
      </p>
    @else
      <p class="cart-note">
        <i class="fas fa-info-circle"></i> Login diperlukan untuk melanjutkan pembayaran
      </p>
    @endif

  </div>
</div>

<!-- ─── TOAST ─── -->
<div class="toast-msg" id="toastEl">
  <div class="toast-dot"></div>
  <span id="toastTxt">Produk ditambahkan</span>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── CART ── */
let cart = [], cartOpen = false;

function toggleCart() {
  cartOpen = !cartOpen;
  document.getElementById('cartDrawer').classList.toggle('open', cartOpen);
  document.getElementById('cartOverlay').classList.toggle('open', cartOpen);
}

function addToCart(btn, name, price, type, img) {
  const ex = cart.find(i => i.name === name);
  ex ? ex.qty++ : cart.push({ name, price, type, img, qty: 1 });
  renderCart();
  toast(`${name.split(' ').slice(0,3).join(' ')} ditambahkan`);
  btn.classList.add('added');
  btn.innerHTML = '<i class="fas fa-check"></i> Added';
  setTimeout(() => { btn.classList.remove('added'); btn.innerHTML = '<i class="fas fa-plus"></i> Cart'; }, 1600);
}

function removeItem(i) { cart.splice(i, 1); renderCart(); }
function changeQty(i, d) { cart[i].qty += d; if (cart[i].qty <= 0) cart.splice(i, 1); renderCart(); }

function renderCart() {
  const total  = cart.reduce((s,i) => s + i.price*i.qty, 0);
  const count  = cart.reduce((s,i) => s + i.qty, 0);
  const badge  = document.getElementById('cartBadge');
  badge.textContent = count;
  badge.classList.add('bump');
  setTimeout(() => badge.classList.remove('bump'), 400);

  document.getElementById('drawerSub').textContent = `${count} item dipilih`;
  document.getElementById('totalVal').textContent = 'Rp ' + total.toLocaleString('id-ID');

  const body  = document.getElementById('cartBody');
  const empty = document.getElementById('cartEmpty');
  const foot  = document.getElementById('cartFoot');

  if (!cart.length) {
    body.innerHTML = '';
    body.appendChild(empty);
    empty.style.display = 'flex';
    foot.style.display = 'none';
    return;
  }
  empty.style.display = 'none';
  foot.style.display  = 'block';

  body.innerHTML = '';
  cart.forEach((item, idx) => {
    const el = document.createElement('div');
    el.className = 'cart-item';
    el.innerHTML = `
      ${item.img ? `<img class="ci-img" src="${item.img}" alt="${item.name}">` : `<div class="ci-img-ph"><i class="fas fa-wrench"></i></div>`}
      <div class="ci-info">
        <div class="ci-name" title="${item.name}">${item.name}</div>
        <div class="ci-type">${item.type}</div>
        <div class="ci-controls">
          <button class="qty-btn" onclick="changeQty(${idx},-1)">−</button>
          <span class="qty-val">${item.qty}</span>
          <button class="qty-btn" onclick="changeQty(${idx},+1)">+</button>
        </div>
      </div>
      <div class="ci-right">
        <div class="ci-price">Rp ${(item.price*item.qty).toLocaleString('id-ID')}</div>
        <button class="ci-remove" onclick="removeItem(${idx})" title="Hapus">✕</button>
      </div>`;
    body.appendChild(el);
  });
}

/* ── REVISI: Fungsi checkout cek status login dari server-side ── */
function checkout() {
  const total = cart.reduce((s,i) => s + i.price*i.qty, 0);
  @if (Auth::check())
    {{-- Sudah login: lanjutkan proses checkout --}}
    toast('Memproses checkout...');
    // Arahkan ke halaman checkout sesuai route Laravel Anda:
    window.location.href = '/checkout';
  @else
    {{-- Belum login: arahkan ke halaman login --}}
    if (confirm('Anda perlu login terlebih dahulu.\nMau login sekarang?')) {
      window.location.href = '/login';
    }
  @endif
}

function toast(msg) {
  document.getElementById('toastTxt').textContent = msg;
  const t = document.getElementById('toastEl');
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2600);
}

/* ── USER DROPDOWN ── */
function toggleDd() {
  const dd = document.getElementById('userDd');
  const ch = document.getElementById('ddChevron');
  if (dd) {
    dd.classList.toggle('show');
    if (ch) ch.style.transform = dd.classList.contains('show') ? 'rotate(180deg)' : '';
  }
}
document.addEventListener('click', e => {
  const m = document.querySelector('.user-menu');
  if (m && !m.contains(e.target)) {
    document.getElementById('userDd')?.classList.remove('show');
    const ch = document.getElementById('ddChevron');
    if (ch) ch.style.transform = '';
  }
});

/* ── FILTER PILLS ── */
document.querySelectorAll('.filter-pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

/* ── ESC KEY ── */
document.addEventListener('keydown', e => { if (e.key === 'Escape' && cartOpen) toggleCart(); });

renderCart();
</script>
</body>
</html>
