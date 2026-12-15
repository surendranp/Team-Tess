/*! TeamTees sections runtime. Each Elementor widget has a data-tt="type" root; TT.run() initialises it once,
 * on the front end and inside the Elementor editor preview. Motion uses GSAP + ScrollTrigger + Lenis when present. */
(function () {
"use strict";
var TT = window.TT = window.TT || {};
TT.inits = TT.inits || {};
TT.SW = ["#1237b5", "#181818", "#014157", "#77a81d", "#f7c311", "#c6afd6", "#074431", "#90c6dd", "#073e2d", "#039dd4", "#efefef", "#f4b8c6", "#3d3c3d", "#cd111a", "#601622", "#15233e", "#5d3582", "#047b8c", "#b8b8b8", "#b59c7a", "#53becb", "#e8dc59", "#f16420", "#ee6b99", "#4c2f1d", "#d7c4ac"];
TT.NAMES = ["Electric Blue", "Black", "Dark Teal", "Parrot Green", "Golden Yellow", "Lilac", "Emerald Green", "Light Blue", "Bottle Green", "Bright Blue", "White", "Dusty Pink", "Dark Grey", "Red", "Maroon", "Navy Blue", "Purple", "Teal", "Light Grey", "Khaki Tan", "Aqua", "Lemon Yellow", "Orange", "Bright Pink", "Brown", "Sandal"];
TT.picks = TT.picks || [];
TT.cfg = window.TT_CFG || {};
TT.num = function (v, d) { v = parseFloat(v); return isNaN(v) ? d : v; };
TT.reduce = matchMedia("(prefers-reduced-motion:reduce)").matches;
TT.editor = function () {
  return document.body.classList.contains("elementor-editor-active") ||
    !!(window.elementorFrontend && elementorFrontend.isEditMode && elementorFrontend.isEditMode());
};
TT.anim = function () { return !!(window.gsap && window.ScrollTrigger && !TT.reduce && !TT.editor()); };
TT.$ = function (r, s) { return r.querySelector(s); };
TT.$$ = function (r, s) { return [].slice.call(r.querySelectorAll(s)); };
TT.json = function (el, attr, def) { try { return JSON.parse(el.getAttribute(attr)) || def; } catch (e) { return def; } };
TT.pad = function (x) { return String(x).padStart(2, "0"); };
TT.mob = function () { return innerWidth < 900 && innerWidth <= innerHeight * 1.1; };
TT.sm = function (a, b, x) { x = Math.min(1, Math.max(0, (x - a) / (b - a))); return x * x * (3 - 2 * x); };
TT.cl = function (x) { return Math.min(1, Math.max(0, x)); };
TT.play = function (v) { var p = v.play(); if (p && p.catch) p.catch(function () {}); };
TT.lum = function (h) { var c = parseInt(h.slice(1), 16); return (c >> 16) * .299 + ((c >> 8) & 255) * .587 + (c & 255) * .114; };
TT.wa = function () { return String(TT.cfg.wa || document.body.getAttribute("data-tt-wa") || "918072539240").replace(/\D/g, ""); };

TT.run = function (scope) {
  scope = scope || document;
  var els = scope.matches && scope.matches("[data-tt]") ? [scope] : [];
  els = els.concat(TT.$$(scope, "[data-tt]"));
  els.forEach(function (el) {
    var t = el.getAttribute("data-tt");
    if (el._ttDone || !TT.inits[t]) return;
    el._ttDone = true;
    try { TT.inits[t](el); } catch (e) { if (window.console) console.error("TeamTees " + t, e); }
  });
};

// smooth scroll + in-page anchor links (front end only)
TT.boot = function () {
  if (TT.booted) return; TT.booted = true;
  if (TT.anim()) {
    gsap.registerPlugin(ScrollTrigger); ScrollTrigger.config({ ignoreMobileResize: true });
    if (window.Lenis && TT.cfg.lenis !== 0) {
      TT.lenis = new Lenis({ lerp: +TT.cfg.lenisLerp || .09, smoothWheel: true });
      TT.lenis.on("scroll", ScrollTrigger.update);
      gsap.ticker.add(function (t) { TT.lenis.raf(t * 1000); }); gsap.ticker.lagSmoothing(0);
    }
  }
  if (TT.editor()) return;
  document.addEventListener("click", function (e) {
    var a = e.target.closest && e.target.closest('a[href^="#"]'); if (!a) return;
    var id = a.getAttribute("href"); if (id.length < 2) return;
    if (id === "#top" && !document.getElementById("top")) { e.preventDefault(); if (TT.lenis) TT.lenis.scrollTo(0, { duration: 1.6 }); else scrollTo({ top: 0, behavior: TT.reduce ? "auto" : "smooth" }); return; }
    var t = document.getElementById(id.slice(1));
    if (!t) { if (id === "#quote" && TT.cfg.quote && TT.cfg.quote.indexOf("#quote") > 0) { e.preventDefault(); location.href = TT.cfg.quote; } return; }
    e.preventDefault();
    if (TT.lenis) TT.lenis.scrollTo(t, { duration: 1.6 }); else t.scrollIntoView({ behavior: TT.reduce ? "auto" : "smooth" });
  });
};

// shared reveal: headings slide up, section labels wipe in
TT.reveal = function (root) {
  if (!TT.anim()) return;
  TT.$$(root, ".rv").forEach(function (h) { gsap.from(h, { yPercent: 22, opacity: 0, duration: 1.1, ease: "power4.out", scrollTrigger: { trigger: h, start: "top 88%", once: true } }); });
  TT.$$(root, ".shd").forEach(function (h) { gsap.from(h, { clipPath: "inset(0 100% 0 0)", duration: 1.2, ease: "power3.inOut", scrollTrigger: { trigger: h, start: "top 90%", once: true } }); });
};

// ---------------- header ----------------
TT.inits.header = function (hd) {
  var hero = document.getElementById("hero");
  var burger = TT.$(hd, ".tt-burger"), mnav = document.getElementById("tt-mnav");
  if (burger && mnav) {
    var setOpen = function (o) {
      burger.setAttribute("aria-expanded", o ? "true" : "false"); mnav.hidden = !o;
      document.documentElement.classList.toggle("tt-menu-open", o); hd.classList.toggle("open", o);
      if (TT.lenis) { if (o) TT.lenis.stop(); else TT.lenis.start(); }
    };
    burger.addEventListener("click", function () { setOpen(burger.getAttribute("aria-expanded") !== "true"); });
    mnav.addEventListener("click", function (e) { if (e.target.closest("a")) setOpen(false); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") setOpen(false); });
  }
  if (!hero) { hd.classList.add("solid"); if (TT.anim()) gsap.from(hd, { opacity: 0, y: -10, duration: .6 }); return; }
  if (TT.anim()) {
    gsap.from(hd, { opacity: 0, y: 20, duration: 1, delay: .5 });
    if (hero) {
      // created after every other section so the hero's pin spacing is already counted
      setTimeout(function () { ScrollTrigger.create({ trigger: hero, start: "bottom top+=80", onEnter: function () { hd.classList.add("solid"); }, onLeaveBack: function () { hd.classList.remove("solid"); } }); }, 0);
      return;
    }
  }
  if (TT.editor()) return;
  var f = function () { hd.classList.toggle("solid", scrollY > (hero ? hero.offsetHeight - 80 : 40)); };
  addEventListener("scroll", f, { passive: true }); f();
};


// ---------------- image-sequence player (smooth scroll scrubbing) ----------------
// Frames are drawn on a canvas and cross-faded, so scrubbing never waits for video seeking.
TT.frames = function (hero, wrap) {
  var base = hero.dataset.seq.replace(/\/$/, ""), count = +hero.dataset.seqCount || 190, fps = +hero.dataset.seqFps || 24, ext = hero.dataset.seqExt || "webp";
  var dpr = Math.min(devicePixelRatio || 1, 2);
  function need() { var W = wrap.clientWidth, H = wrap.clientHeight; return Math.max(H, W * 9 / 16) * dpr; }
  var dir = (hero.dataset.seqSmall && need() <= 620) ? hero.dataset.seqSmall : "d";
  var cv = document.createElement("canvas"); cv.id = "hvc"; cv.setAttribute("aria-hidden", "true");
  wrap.insertBefore(cv, wrap.querySelector(".gl"));
  var ctx = cv.getContext("2d", { alpha: false }), imgs = new Array(count), ok = new Uint8Array(count), cw = 0, ch = 0, last = "";
  function url(i) { return base + "/" + dir + "/" + String(i + 1).padStart(3, "0") + "." + ext; }
  // load order: first frame, then coarse-to-fine so any scroll position has a near frame early
  var order = [0], seen = { 0: 1 };
  [32, 16, 8, 4, 2, 1].forEach(function (st) { for (var i = 0; i < count; i += st) if (!seen[i]) { seen[i] = 1; order.push(i); } });
  if (!seen[count - 1]) order.push(count - 1);
  var next = 0, active = 0;
  function pump() {
    while (active < 6 && next < order.length) {
      (function (i) {
        active++; var im = new Image(); im.decoding = "async";
        im.onload = function () { var d = im.decode ? im.decode() : Promise.resolve(); d.catch(function () {}).then(function () { imgs[i] = im; ok[i] = 1; active--; last = ""; pump(); }); };
        im.onerror = function () { active--; pump(); };
        im.src = url(i);
      })(order[next++]);
    }
  }
  pump();
  function near(i) { for (var d = 0; d < count; d++) { if (i - d >= 0 && ok[i - d]) return i - d; if (i + d < count && ok[i + d]) return i + d; } return -1; }
  function size() { var W = Math.round(wrap.clientWidth * dpr), H = Math.round(wrap.clientHeight * dpr); if (W !== cw || H !== ch) { cw = cv.width = W; ch = cv.height = H; last = ""; } }
  function blit(im, px, a) {
    var iw = im.naturalWidth, ih = im.naturalHeight, sc = Math.max(cw / iw, ch / ih), dw = iw * sc, dh = ih * sc;
    ctx.globalAlpha = a; ctx.drawImage(im, (cw - dw) * px, (ch - dh) * .5, dw, dh);
  }
  return {
    count: count, fps: fps,
    draw: function (f, px) {
      size(); if (!cw || !ch) return;
      f = Math.max(0, Math.min(count - 1, f));
      var i = Math.floor(f), a = f - i, A = near(i), B = near(Math.min(count - 1, i + 1));
      var key = f.toFixed(3) + "|" + px.toFixed(4) + "|" + A + "|" + B; if (key === last || A < 0) return; last = key;
      blit(imgs[A], px, 1);
      if (B !== A && a > .02 && hero.dataset.blend !== "0") blit(imgs[B], px, a);
      ctx.globalAlpha = 1;
      if (!cv.classList.contains("on")) cv.classList.add("on");
    }
  };
};

// ---------------- hero: scroll drives the video ----------------
TT.inits.hero = function (hero) {
  var $ = function (s) { return TT.$(hero, s); }, $$ = function (s) { return TT.$$(hero, s); };
  var sm = TT.sm, cl = TT.cl;
  var hv = $("#hv"), VID = hero.getAttribute("data-video"), END = hero.getAttribute("data-end-poster");
  var SEQ = (hero.dataset.seq && TT.anim()) ? TT.frames(hero, $("#vwrap")) : null;
  if (VID && !SEQ) {
    try { fetch(VID).then(function (r) { if (!r.ok) throw 0; return r.blob(); }).then(function (b) { hv.src = URL.createObjectURL(b); }).catch(function () { hv.src = VID; }); }
    catch (e) { hv.src = VID; }
  }
  var CH = TT.json(hero, "data-ch", []);
  if (!CH.length) CH = [{ t: 0, n: "01", k: "", h: "", d: "" }];
  var chap = $("#chap");
  function fillCh(k) {
    var c = CH[k]; $("#cn").textContent = c.n; $("#ck").textContent = c.k; $("#ct").innerHTML = c.h; $("#cd").textContent = c.d;
    $("#cl").innerHTML = (c.l || []).map(function (x) { var li = document.createElement("li"); li.textContent = x; return li.outerHTML; }).join("");
    $("#cl").style.display = (c.l && c.l.length) ? "" : "none"; $("#cb").hidden = !c.b;
  }
  if (!TT.anim()) {
    $("#hl").style.opacity = 1; var sc = $("#scrl"); if (sc) sc.style.display = "none";
    if (END) hv.poster = END;
    hv.addEventListener("loadeddata", function () { try { hv.currentTime = Math.max(0, (hv.duration || 8) * cl(TT.num(hero.dataset.stop, 75) / 100) - .1); } catch (e) {} });
    if (TT.editor()) { fillCh(CH.length - 1); }
    return;
  }
  hv.addEventListener("loadeddata", function () { try { hv.currentTime = Math.max(.001, (hv.duration || DUR) * cl(TT.num(hero.dataset.start, 0) / 100)); } catch (e) {} });
  var vwrap = $("#vwrap"), hl = $("#hl"), hb = $("#hb"), scrl = $("#scrl"), rail = $("#rail"), pct = $("#pct"), pv = $("#pv"), gl = $("#gl"), meta = $("#meta"),
    railEls = $$("#rail > div"), railBars = $$("#rail b"), P = 0, sp = 0, ch = -1, DUR = 7.93, VW = 1920, VH = 1080;
  var LERP = TT.num(hero.dataset.smooth, .1), VSTOP = cl(TT.num(hero.dataset.stop, 75) / 100), VSTART = Math.min(cl(TT.num(hero.dataset.start, 0) / 100), VSTOP - .05);
  var CO = $$(".co").map(function (el) { return { el: el, x: +el.dataset.x, y: +el.dataset.y, a: +el.dataset.a, z: +el.dataset.z, l: el.classList.contains("l") }; });
  var RUN = [[0, .48], [8, .5]];
  function runX(t) { for (var i = 1; i < RUN.length; i++) if (t <= RUN[i][0]) { var a = RUN[i - 1], b = RUN[i], k = (t - a[0]) / (b[0] - a[0]); return a[1] + (b[1] - a[1]) * k; } return .5; }
  if (SEQ) { DUR = SEQ.count / SEQ.fps; } else hv.addEventListener("loadedmetadata", function () { DUR = hv.duration || DUR; VW = hv.videoWidth || VW; VH = hv.videoHeight || VH; });
  ScrollTrigger.create({ trigger: hero, start: "top top", end: "+=" + Math.round(TT.num(hero.dataset.len, 360) * Math.max(.2, Math.min(1, (VSTOP - VSTART) / .96))) + "%", pin: true, anticipatePin: 1, scrub: true, onUpdate: function (s) { P = s.progress; } });
  $$("#h1 .l span").forEach(function (s, i) { gsap.from(s, { yPercent: 110, duration: 1.2, ease: "power4.out", delay: .15 + i * .08 }); });
  gsap.from($$(".hb > *").concat([meta, scrl]).filter(Boolean), { opacity: 0, y: 20, duration: 1, delay: .5, stagger: .08 });
  gsap.from($$(".cm"), { opacity: 0, scale: .4, duration: .8, delay: .3, stagger: .06, ease: "power3.out" });
  function setCh(k) {
    ch = k; fillCh(k);
    railEls.forEach(function (r, i) { r.classList.toggle("on", i === k); });
    gsap.fromTo([$("#cn"), $("#ck"), $("#ct"), $("#cd"), $("#cl"), $("#cb")], { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: .55, ease: "power3.out", stagger: .05, overwrite: true });
  }
  var mob = TT.mob;
  gsap.ticker.add(function () {
    sp += (P - sp) * LERP;
    var m = mob(), W = vwrap.clientWidth, H = vwrap.clientHeight;
    var s0 = m ? cl((sp - .12) / .88) : sp, STOP = .96, tp = cl(s0 / .98), vt = DUR * (VSTART + tp * (VSTOP - VSTART)), ft = vt, end = 0;
    var intro = m ? 1 - sm(.015, .05, sp) : 1 - sm(0, .06, sp), hi = m ? 1 - sm(.02, .1, sp) : intro;
    hl.style.opacity = hi; hl.style.transform = "translateY(" + (-(1 - hi) * 6) + "vh)";
    if (m) vwrap.style.top = (.30 * hero.clientHeight * hi + 78 * (1 - hi)) + "px"; else vwrap.style.top = "";
    hb.style.opacity = intro; hb.style.pointerEvents = intro < .9 ? "none" : ""; if (scrl) scrl.style.opacity = 1 - sm(0, .03, sp);
    var ui = m ? sm(.12, .17, sp) : sm(.04, .09, sp); chap.style.opacity = ui; chap.style.pointerEvents = ui > .5 ? "auto" : "none"; rail.style.opacity = ui; pct.style.opacity = ui;
    chap.style.transform = "translateY(" + ((1 - ui) * 30) + "px)";
    if (m) { var tH = hero.clientHeight, tg2 = (1 - ui) * (hb.offsetHeight + 34) + ui * (tH - chap.offsetTop + 2); vwrap._b = vwrap._b == null ? tg2 : vwrap._b + (tg2 - vwrap._b) * .2; vwrap.style.bottom = vwrap._b + "px"; rail.style.top = (chap.offsetTop + chap.offsetHeight + 12) + "px"; }
    else { vwrap.style.bottom = ""; vwrap._b = null; rail.style.top = ""; }
    gl.style.opacity = 1 - sm(.4, .7, sp) * .6;
    pv.textContent = Math.round(tp * 100) + "%";
    var k = 0; for (var i = CH.length - 1; i > 0; i--) { if (vt >= CH[i].t) { k = i; break; } }
    if (k !== ch && ui > .01) setCh(k);
    railBars.forEach(function (b, i) { if (!CH[i]) return; var a = CH[i].t, z = i < CH.length - 1 ? CH[i + 1].t : DUR * VSTOP; b.style.transform = "scaleX(" + cl((vt - a) / Math.max(.01, z - a)) + ")"; });
    var sc = Math.max(W / VW, H / VH), rw = VW * sc, rh = VH * sc, f = W / rw, px = f >= .999 ? .5 : cl((runX(ft) - f / 2) / (1 - f));
    hv.style.objectPosition = (px * 100) + "% 50%";
    var ox = (W - rw) * px, oy = (H - rh) * .5 + vwrap.offsetTop;
    CO.forEach(function (c) {
      var o = sm(c.a, c.a + .2, ft) * (1 - sm(c.z - .2, c.z, ft)) * (1 - end), x = ox + c.x * rw, y = oy + c.y * rh;
      if (x < 16 || x > W - 16) o = 0;
      var shift = c.l ? -(c.el.offsetWidth - 6) : -6;
      c.el.style.opacity = o; c.el.style.transform = "translate(" + (x + shift) + "px," + (y - 6) + "px) scale(" + (.9 + .1 * o) + ")";
    });
    var e = end; vwrap.style.clipPath = "inset(" + (e * 3) + "vh " + (e * (m ? 4 : 3)) + "vw " + (e * 3) + "vh " + (e * (m ? 4 : 3)) + "vw round " + (e * 28) + "px)";
    if (meta) meta.style.opacity = 1 - e;
    if (SEQ) { var fr = ft * SEQ.fps; if (Math.abs(P - sp) < .0004) fr = Math.round(fr); SEQ.draw(fr, px); return; }
    if (!hv.paused) hv.pause();
    var target = Math.max(.001, ft), cur = hv.currentTime;
    if (Math.abs(target - cur) > .02 && !hv.seeking) { hv.currentTime = Math.max(.001, cur + (target - cur) * (Math.abs(target - cur) > .6 ? 1 : .4)); }
  });
  setCh(0);
};

// ---------------- ticker ----------------
TT.inits.marquee = function (el) {
  if (!TT.anim()) return;
  var row = TT.$(el, ".mq-row"); var mq = gsap.to(row, { xPercent: -50, repeat: -1, duration: +el.dataset.speed || 40, ease: "none" });
  var dir = 1, ts = 1, vel = 0;
  if (TT.lenis) TT.lenis.on("scroll", function (e) { vel = e.velocity; if (Math.abs(vel) > .2) dir = vel > 0 ? 1 : -1; });
  gsap.ticker.add(function () { var tg = dir * (1 + Math.min(Math.abs(vel), 24) * .3); ts += (tg - ts) * .08; mq.timeScale(ts); vel *= .94; });
};

// ---------------- why: counters ----------------
TT.inits.stats = function (el) {
  TT.reveal(el);
  if (!TT.anim()) return;
  TT.$$(el, ".num").forEach(function (n) { var to = +n.dataset.to, o = { v: 0 }; n.textContent = "0"; gsap.to(o, { v: to, duration: 1.6, ease: "power3.out", scrollTrigger: { trigger: n, start: "top 90%", once: true }, onUpdate: function () { n.textContent = Math.round(o.v); } }); });
};

// ---------------- supply: sideways gallery ----------------
TT.inits.supply = function (sec) {
  TT.reveal(sec);
  var trk = TT.$(sec, "#trk"), fcn = TT.$(sec, "#fcn"), fbar = TT.$(sec, "#fbar"), cards = TT.$$(sec, ".card"), N = cards.length || 1;
  if (TT.anim()) {
    ScrollTrigger.matchMedia({ "(min-width:900px)": function () {
      trk.style.overflow = "visible"; trk.style.scrollSnapType = "none";
      var dist = function () { return Math.max(0, trk.scrollWidth - innerWidth); };
      var tw = gsap.to(trk, { x: function () { return -dist(); }, ease: "none", scrollTrigger: { trigger: sec, start: "top top", end: function () { return "+=" + dist(); }, pin: true, scrub: TT.num(sec.dataset.scrub, .8) || true, anticipatePin: 1, invalidateOnRefresh: true,
        onUpdate: function (s) { fbar.style.transform = "scaleX(" + s.progress + ")"; fcn.textContent = TT.pad(Math.min(N, 1 + Math.floor(s.progress * (N - .001)))); } } });
      cards.forEach(function (c) { var im = c.querySelector("img"); if (im) gsap.fromTo(im, { scale: 1.18 }, { scale: 1, ease: "none", scrollTrigger: { trigger: c, containerAnimation: tw, start: "left right", end: "right left", scrub: true } }); });
      return function () { trk.style.overflow = ""; trk.style.scrollSnapType = ""; gsap.set(trk, { x: 0 }); };
    } });
  }
  var down = false, sx = 0, sl = 0, mv = 0, t = trk;
  t.addEventListener("pointerdown", function (e) { if (e.pointerType !== "mouse" || (innerWidth >= 900 && TT.anim())) return; down = true; sx = e.clientX; sl = t.scrollLeft; mv = 0; t.style.scrollSnapType = "none"; t.style.cursor = "grabbing"; });
  addEventListener("pointermove", function (e) { if (!down) return; var d = e.clientX - sx; mv = Math.abs(d); t.scrollLeft = sl - d; });
  function up() { if (!down) return; down = false; t.style.scrollSnapType = ""; t.style.cursor = ""; }
  addEventListener("pointerup", up); addEventListener("pointercancel", up);
  t.addEventListener("click", function (e) { if (mv > 6) { e.preventDefault(); e.stopPropagation(); mv = 0; } }, true);
  t.addEventListener("scroll", function () { if (innerWidth >= 900 && TT.anim()) return; var m = t.scrollWidth - t.clientWidth, p = m > 0 ? t.scrollLeft / m : 0; fbar.style.transform = "scaleX(" + p + ")"; fcn.textContent = TT.pad(Math.min(N, 1 + Math.round(p * (N - 1)))); }, { passive: true });
  function step(d) { var c = t.querySelector(".card"); t.scrollBy({ left: d * (c.offsetWidth + 22), behavior: "smooth" }); }
  var pv = TT.$(sec, "#fprev"), nx = TT.$(sec, "#fnext");
  if (pv) pv.addEventListener("click", function () { step(-1); }); if (nx) nx.addEventListener("click", function () { step(1); });
  t.addEventListener("dragstart", function (e) { e.preventDefault(); }); t.style.userSelect = "none"; t.setAttribute("data-lenis-prevent", "");
};

// ---------------- fabric + order ----------------
TT.inits.fabric = function (sec) {
  TT.reveal(sec);
  if (!TT.anim()) return;
  var ord = TT.$(sec, ".ord"); if (!ord) return;
  var qb = TT.$(sec, "#qb"); if (qb) gsap.from(qb, { scaleX: .02, duration: 1.8, ease: "power2.inOut", scrollTrigger: { trigger: ord, start: "top 75%", once: true } });
  gsap.from(TT.$$(sec, ".szr span"), { scale: 0, opacity: 0, stagger: .07, duration: .5, ease: "back.out(2.5)", scrollTrigger: { trigger: ord, start: "top 75%", once: true } });
};

// ---------------- shade card (colour chart) ----------------
TT.inits.shades = function (sec) {
  TT.reveal(sec);
  var cards = TT.$$(sec, ".sc-card"), pk = TT.$(sec, "#pk"), pkl = TT.$(sec, "#pkl"), sel = [];
  function render() {
    pk.innerHTML = "";
    sel.slice().sort(function (a, b) { return a - b; }).forEach(function (i) {
      var c = cards[i], sp = document.createElement("span"); sp.style.setProperty("--c", c.style.getPropertyValue("--c"));
      sp.appendChild(document.createElement("i")); sp.appendChild(document.createTextNode(c.dataset.n + " " + c.dataset.name));
      var x = document.createElement("button"); x.type = "button"; x.setAttribute("aria-label", "Remove " + c.dataset.name); x.textContent = "×";
      x.addEventListener("click", function () { toggle(i); }); sp.appendChild(x); pk.appendChild(sp);
    });
    pkl.textContent = sel.length ? sel.length + " shade" + (sel.length > 1 ? "s" : "") + " shortlisted" : (pkl.dataset.empty || "Tap shades to shortlist");
    sec.classList.toggle("has-picks", sel.length > 0);
    TT.picks = sel.slice().sort(function (a, b) { return a - b; }).map(function (i) { return cards[i].dataset.n + " " + cards[i].dataset.name; });
    document.dispatchEvent(new CustomEvent("tt:picks", { detail: TT.picks }));
  }
  function toggle(i) { var k = sel.indexOf(i); if (k < 0) sel.push(i); else sel.splice(k, 1); cards[i].setAttribute("aria-pressed", k < 0 ? "true" : "false"); render(); }
  cards.forEach(function (c, i) { c.addEventListener("click", function () { toggle(i); }); });
  render();
  if (!TT.anim()) return;
  gsap.from(cards, { y: 40, opacity: 0, duration: .7, ease: "power3.out", stagger: { each: .03 }, scrollTrigger: { trigger: TT.$(sec, ".sc-grid"), start: "top 85%", once: true } });
};

// ---------------- industries: expanding panels ----------------
TT.inits.industries = function (sec) {
  TT.reveal(sec);
  var ul = TT.$(sec, "#ig"); if (!ul || !ul.children.length) return;
  var li = [].slice.call(ul.children), cur = 0, paused = false;
  function on(i) { cur = i; li.forEach(function (e, k) { e.classList.toggle("on", k === i); }); }
  li.forEach(function (e, k) { e.tabIndex = 0; e.addEventListener("mouseenter", function () { paused = true; on(k); }); e.addEventListener("focus", function () { paused = true; on(k); }); e.addEventListener("click", function () { paused = true; on(k); }); e.addEventListener("mouseleave", function () { paused = false; }); });
  on(0);
  if (!TT.reduce && !TT.editor()) setInterval(function () { if (!paused && document.visibilityState === "visible") on((cur + 1) % li.length); }, +sec.dataset.interval || 3200);
  if (TT.anim()) gsap.from(li, { opacity: 0, y: 24, duration: .6, stagger: .04, ease: "power2.out", scrollTrigger: { trigger: ul, start: "top 85%", once: true } });
};

// ---------------- process ----------------
TT.inits.process = function (sec) {
  TT.reveal(sec);
  var steps = TT.$$(sec, ".sp"), tl = TT.$(sec, "#tl"), n = Math.max(1, steps.length - 1);
  if (!TT.anim()) { steps.forEach(function (s) { s.classList.add("on"); }); var ln = TT.$(sec, "#ln"); if (ln) ln.style.transform = "none"; return; }
  gsap.to(TT.$(sec, "#ln"), { scaleX: 1, scaleY: 1, ease: "none", scrollTrigger: { trigger: tl, start: "top 70%", end: TT.mob() ? "bottom 60%" : "top 25%", scrub: true,
    onUpdate: function (s) { steps.forEach(function (st, i) { st.classList.toggle("on", s.progress >= i / (n + .2)); }); } } });
  gsap.from(steps, { y: 40, opacity: 0, stagger: .1, duration: .9, ease: "power3.out", scrollTrigger: { trigger: tl, start: "top 85%", once: true } });
};

// ---------------- FAQ: question list + answer panel ----------------
TT.inits.faq = function (sec) {
  TT.reveal(sec);
  var fq = TT.$(sec, ".fq"), qa = TT.$(sec, ".qa"); if (!fq || !qa) return;
  var ds = TT.$$(qa, "details"), left = fq.children[0], n = ds.length, cur = 0, pad = TT.pad; if (!n) return;
  var btnTxt = sec.dataset.btn || "Ask on WhatsApp", btnUrl = sec.dataset.url || ("https://wa.me/" + TT.wa());
  var list = document.createElement("div"); list.className = "fe-l"; list.setAttribute("role", "tablist"); list.setAttribute("aria-orientation", "vertical"); list.setAttribute("aria-label", "Frequently asked questions");
  var panel = document.createElement("div"); panel.className = "fe-p"; panel.id = "fe-p"; panel.setAttribute("role", "tabpanel");
  var data = ds.map(function (d) { var a = d.querySelector(".ans") || d.querySelector("p"); return { q: d.querySelector("summary").textContent, a: a ? a.innerHTML : "" }; });
  var btns = data.map(function (x, i) {
    var b = document.createElement("button"); b.type = "button"; b.setAttribute("role", "tab"); b.id = "fe-t" + i; b.setAttribute("aria-controls", "fe-p");
    var bb = document.createElement("b"); bb.textContent = pad(i + 1); var s = document.createElement("span"); s.textContent = x.q; b.appendChild(bb); b.appendChild(s);
    b.addEventListener("click", function () { sel(i, false); });
    b.addEventListener("keydown", function (e) { var k = e.key, j = -1; if (k === "ArrowDown" || k === "ArrowRight") j = (i + 1) % n; else if (k === "ArrowUp" || k === "ArrowLeft") j = (i + n - 1) % n; if (j >= 0) { e.preventDefault(); sel(j, true); } });
    list.appendChild(b); return b;
  });
  function sel(i, focus) {
    cur = i; btns.forEach(function (b, k) { b.setAttribute("aria-selected", k === i ? "true" : "false"); b.tabIndex = k === i ? 0 : -1; });
    panel.setAttribute("aria-labelledby", "fe-t" + i); panel.classList.remove("in");
    panel.innerHTML = '<div class="fe-n"><span></span></div><div class="fe-b"><h3></h3><div class="fe-a-txt"></div></div><div class="fe-f"><span class="fe-a"><button type="button" class="pv" aria-label="Previous question">&#8592;</button><button type="button" class="nx" aria-label="Next question">&#8594;</button></span><a class="btn y" target="_blank" rel="noopener"></a></div>';
    panel.querySelector(".fe-n span").textContent = pad(i + 1) + " / " + pad(n); panel.querySelector("h3").textContent = data[i].q;
    panel.querySelector(".fe-a-txt").innerHTML = data[i].a;
    var a = panel.querySelector(".fe-f a"); a.href = btnUrl; a.textContent = btnTxt;
    panel.querySelector(".pv").onclick = function () { sel((cur + n - 1) % n, false); }; panel.querySelector(".nx").onclick = function () { sel((cur + 1) % n, false); };
    void panel.offsetWidth; panel.classList.add("in"); if (focus) btns[i].focus();
  }
  left.appendChild(list); fq.insertBefore(panel, qa); qa.hidden = true; fq.classList.add("fe-on"); sel(0, false);
};

// ---------------- closing video banner ----------------
TT.inits.cta = function (sec) {
  var hv2 = TT.$(sec, "#hv2"), vb = TT.$(sec, "#vb"), a = +sec.dataset.loopA || 0, b = +sec.dataset.loopB || 0;
  var isV = hv2 && hv2.tagName === "VIDEO";
  if (isV && sec.dataset.video) hv2.src = sec.dataset.video;
  if (isV && b > a) hv2.addEventListener("timeupdate", function () { if (hv2.currentTime > b || hv2.currentTime < a - .2) hv2.currentTime = a; });
  if (isV && "IntersectionObserver" in window) new IntersectionObserver(function (en) { en.forEach(function (e) { if (e.isIntersecting) TT.play(hv2); else hv2.pause(); }); }, { threshold: .1 }).observe(hv2);
  var g = Math.max(50, Math.min(100, +sec.dataset.grow || 100)), cg = (100 - g) / 2, mo = TT.mob();
  var ce = g >= 100 ? "inset(0% 0% 0% 0% round 0px)" : "inset(" + cg + "% " + (mo ? Math.min(cg, 4) : cg) + "% " + cg + "% " + (mo ? Math.min(cg, 4) : cg) + "% round " + (mo ? 22 : 28) + "px)";
  if (!TT.anim()) { vb.style.clipPath = g >= 100 ? "none" : ce; return; }
  gsap.fromTo(vb, { clipPath: TT.mob() ? "inset(18% 6% 18% 6% round 22px)" : "inset(16% 22% 16% 22% round 28px)" }, { clipPath: ce, ease: "none", scrollTrigger: { trigger: sec, start: "top 85%", end: "top top", scrub: true } });
  if (!isV) gsap.fromTo(hv2, { scale: 1.18 }, { scale: 1, ease: "none", scrollTrigger: { trigger: sec, start: "top bottom", end: "bottom bottom", scrub: true } });
  gsap.from(TT.$$(sec, ".vt > *"), { y: 40, opacity: 0, stagger: .1, duration: 1, ease: "power3.out", scrollTrigger: { trigger: sec, start: "top 20%", once: true } });
};

// ---------------- quote: order sheet -> WhatsApp / email ----------------
TT.inits.quote = function (sec) {
  TT.reveal(sec);
  var $ = function (s) { return TT.$(sec, s); };
  var cf = $(".wpcf7 form") || $(".tt-cf7");
  if (cf && !$("#sz")) { TT.cf7(sec, cf); if (TT.anim() && $(".sheet")) gsap.from($(".sheet"), { y: 80, opacity: 0, rotate: 1.5, duration: 1.2, ease: "power3.out", scrollTrigger: { trigger: $(".sheet"), start: "top 88%", once: true } }); return; }
  var sz = $("#sz"), wa = (sec.dataset.wa || TT.wa()).replace(/\D/g, ""), email = sec.dataset.email || "";
  sz.innerHTML = "";
  (sec.dataset.sizes || "S,M,L,XL,XXL,XXXL").split(",").forEach(function (s) { s = s.trim(); if (!s) return; var l = document.createElement("label"); l.appendChild(document.createTextNode(s)); var i = document.createElement("input"); i.type = "number"; i.min = "0"; i.inputMode = "numeric"; i.dataset.s = s; l.appendChild(i); sz.appendChild(l); });
  function sum() { var t = 0; sz.querySelectorAll("input").forEach(function (i) { t += +i.value || 0; }); return t; }
  sz.addEventListener("input", function () { var t = sum(), q = +$("#qty").value || 0; $("#tot").textContent = "Sizes total: " + t + (q ? (t === q ? " – matches quantity" : " of " + q + " pieces") : ""); });
  function setPicks(p) { var f = $("#shd"); if (f) f.value = (p || []).join(", "); }
  setPicks(TT.picks); document.addEventListener("tt:picks", function (e) { setPicks(e.detail); });
  function v(id) { var e = $(id); return e ? e.value : ""; }
  function msg() {
    var p = []; sz.querySelectorAll("input").forEach(function (i) { if (+i.value) p.push(i.dataset.s + ": " + i.value); });
    return (sec.dataset.greet || "Hello TeamTees, I’d like a quotation.") + "\nName: " + v("#fn") + "\nPhone: " + v("#fp") + "\nCompany: " + v("#co") + "\nQuantity: " + v("#qty") + "\nFabric: " + v("#fab") + "\nShades: " + (v("#shd") || "to be discussed") + "\nSize breakdown: " + (p.join(", ") || "to be shared") + "\nDelivery: " + v("#loc") + " by " + v("#dt") + "\n(Logo attached separately)";
  }
  $("#wa2").onclick = function () { window.open("https://wa.me/" + wa + "?text=" + encodeURIComponent(msg()), "_blank"); };
  var em = $("#em"); if (em) em.onclick = function () { location.href = "mailto:" + email + "?subject=" + encodeURIComponent("Quotation request") + "&body=" + encodeURIComponent(msg()); };
  if (!TT.anim()) return;
  gsap.from($(".sheet"), { y: 80, opacity: 0, rotate: 1.5, duration: 1.2, ease: "power3.out", scrollTrigger: { trigger: $(".sheet"), start: "top 88%", once: true } });
  gsap.from(TT.$$(sec, ".ct > *"), { x: -30, opacity: 0, stagger: .08, duration: .7, ease: "power3.out", scrollTrigger: { trigger: $(".ct"), start: "top 88%", once: true } });
};

// Contact Form 7 enquiry form: shade picks fill "shades", running size total
TT.cf7 = function (sec, form) {
  var sh = form.querySelector('[name="shades"]');
  function setPicks(p) { if (sh && p && p.length) sh.value = p.join(", "); }
  setPicks(TT.picks); document.addEventListener("tt:picks", function (e) { setPicks(e.detail); });
  var sizes = [].slice.call(form.querySelectorAll('[name^="size-"]')), tot = form.querySelector(".tt-tot"), qty = form.querySelector('[name="quantity"]');
  function sum() {
    var t = 0; sizes.forEach(function (i) { t += +i.value || 0; });
    var q = qty ? +qty.value || 0 : 0;
    if (tot) tot.textContent = t ? "Sizes total: " + t + (q ? (t === q ? " – matches quantity" : " of " + q + " pieces") : "") : "";
  }
  sizes.concat(qty ? [qty] : []).forEach(function (i) { i.addEventListener("input", sum); });
  form.addEventListener("wpcf7mailsent", function () { if (tot) tot.textContent = ""; });
  sum();
};

// ---------------- footer ----------------
TT.inits.footer = function (ft) {
  if (!TT.anim()) return;
  gsap.from(TT.$(ft, "#wm"), { yPercent: 60, opacity: 0, duration: 1.4, ease: "power4.out", scrollTrigger: { trigger: ft, start: "top 92%", once: true } });
};

// ---------------- 3D polo rail (three.js) ----------------
TT.inits.rail = function (TF) {
var FILM=TF.querySelector("#tffilm"),STAGE=TF.querySelector("#tfstick");
var $=function(s){return TF.querySelector(s)},$$=function(s){return [].slice.call(TF.querySelectorAll(s))};
var PM=.625,vis=false;
if("IntersectionObserver" in window){new IntersectionObserver(function(e){vis=e[0].isIntersecting},{rootMargin:"120px 0px"}).observe(FILM)}else vis=true;
var rail_=$$(".tfrail span");
var SW=TT.SW, VID=TF.getAttribute("data-video")||"", SHIRT_IMG=TF.getAttribute("data-shirt")||"";
var NAMES=TT.NAMES;
var reduce=matchMedia("(prefers-reduced-motion:reduce)").matches,small=innerWidth<800||/lite/.test(location.search);
function sm(a,b,x){x=Math.min(1,Math.max(0,(x-a)/(b-a)));return x*x*(3-2*x)}
function cl(x){return Math.min(1,Math.max(0,x))}


// ---------- the film ----------
function nogl(){TF.classList.add('nogl')}
if(!window.THREE||TT.editor()){return nogl()}
var R;try{R=new THREE.WebGLRenderer({canvas:$("#tfgl"),antialias:!small,powerPreference:"high-performance"})}catch(e){return nogl()}
R.setPixelRatio(Math.min(devicePixelRatio,small?1.5:2));R.outputEncoding=THREE.sRGBEncoding;R.toneMapping=THREE.ACESFilmicToneMapping;R.toneMappingExposure=.92;
R.shadowMap.enabled=true;R.shadowMap.type=THREE.PCFSoftShadowMap;
var CREAM=0xe7dccb,CRGB=[231/255,220/255,203/255];
var scene=new THREE.Scene();scene.background=new THREE.Color(CREAM);scene.fog=new THREE.FogExp2(new THREE.Color(CREAM).convertSRGBToLinear(),.0105);
var cam=new THREE.PerspectiveCamera(36,1,.1,260);
function lin(h){return new THREE.Color(h).convertSRGBToLinear()}
function mix(a,b,k){return a+(b-a)*k}
var SWV=SW.map(function(h){var c=parseInt(h.slice(1),16);return new THREE.Vector3((c>>16)/255,((c>>8)&255)/255,(c&255)/255)});
SWV[11].set(29/255,50/255,99/255);
var SEQ=[11,12,13,14,15,16,17,18,19,20,21,22,23,0,1,2,3,4,5,6,7,8,9,10];
var ORD=SWV.map(function(c,i){var mx=Math.max(c.x,c.y,c.z),mn=Math.min(c.x,c.y,c.z),s=mx-mn,hh=0;if(s>1e-4){if(mx===c.x)hh=((c.y-c.z)/s+6)%6;else if(mx===c.y)hh=(c.z-c.x)/s+2;else hh=(c.x-c.y)/s+4}return {i:i,n:s<.12,l:c.x*.299+c.y*.587+c.z*.114,h:hh}}).sort(function(a,b){return a.n!==b.n?(a.n?-1:1):(a.n?a.l-b.l:a.h-b.h)}).map(function(o){return o.i});
function hexOf(v){return "#"+[v.x,v.y,v.z].map(function(q){return ("0"+Math.round(q*255).toString(16)).slice(-2)}).join("")}

// world
var GX=2.8,XH=14,HI=5,CC=new THREE.Vector3(80,0,0),RY=2.45,FLOOR=-2.6,WALLZ=-16;
scene.add(new THREE.HemisphereLight(0xfff6e6,0xbfae90,.8));
var key=new THREE.DirectionalLight(0xfff1dc,1.55);key.castShadow=true;key.shadow.mapSize.set(small?1024:2048,small?1024:2048);
var sc=key.shadow.camera;sc.left=-22;sc.right=22;sc.top=15;sc.bottom=-15;sc.near=1;sc.far=60;key.shadow.bias=-.0004;scene.add(key,key.target);
var wallM=new THREE.MeshStandardMaterial({color:0xd9ccb3,roughness:1}),wall=new THREE.Mesh(new THREE.PlaneGeometry(500,70),wallM);wall.position.set(110,10,WALLZ);wall.receiveShadow=true;scene.add(wall);
var floor=new THREE.Mesh(new THREE.PlaneGeometry(500,90),wallM);floor.rotation.x=-Math.PI/2;floor.position.set(110,FLOOR,-30);floor.receiveShadow=true;scene.add(floor);
var steel=new THREE.MeshStandardMaterial({color:0x8b93a3,roughness:.4,metalness:.3});
var rail=new THREE.Mesh(new THREE.CylinderGeometry(.05,.05,500,10),steel);rail.rotation.z=Math.PI/2;rail.position.set(110,RY,0);rail.castShadow=true;scene.add(rail);
for(var x=0;x<=170;x+=14){var rod=new THREE.Mesh(new THREE.CylinderGeometry(.025,.025,30,6),steel);rod.position.set(x-3,RY+15,0);scene.add(rod)}
var ring1=new THREE.Mesh(new THREE.TorusGeometry(6,.05,8,128),steel),ring2=new THREE.Mesh(new THREE.TorusGeometry(10.5,.05,8,160),steel);
[ring1,ring2].forEach(function(r){r.rotation.x=Math.PI/2;r.position.set(CC.x,RY,CC.z);r.scale.setScalar(.001);scene.add(r)});

// hangers (merged tubes) + shirts (instanced) + tags
function mergeG(gs){var P=[],N=[],I=[],off=0;gs.forEach(function(g){Array.prototype.forEach.call(g.attributes.position.array,function(v){P.push(v)});Array.prototype.forEach.call(g.attributes.normal.array,function(v){N.push(v)});Array.prototype.forEach.call(g.index.array,function(v){I.push(v+off)});off+=g.attributes.position.count});
 var o=new THREE.BufferGeometry();o.setAttribute("position",new THREE.Float32BufferAttribute(P,3));o.setAttribute("normal",new THREE.Float32BufferAttribute(N,3));o.setIndex(I);return o}
var V3=function(x,y,z){return new THREE.Vector3(x,y,z)};
var hangG=mergeG([new THREE.TubeGeometry(new THREE.CatmullRomCurve3([V3(-1.05,-.62,0),V3(-.45,-.2,0),V3(0,0,0),V3(.45,-.2,0),V3(1.05,-.62,0)]),20,.024,6),new THREE.TubeGeometry(new THREE.CatmullRomCurve3([V3(0,0,0),V3(0,.22,0),V3(.1,.36,0),V3(0,.5,0),V3(-.08,.42,0)]),14,.02,6)]);
var hangers=new THREE.InstancedMesh(hangG,new THREE.MeshStandardMaterial({color:0x2a3552,roughness:.5}),24);hangers.castShadow=true;hangers.frustumCulled=false;scene.add(hangers);
var bump,fabMat;
(function(){var bc=document.createElement("canvas");bc.width=bc.height=64;var bx=bc.getContext("2d");bx.fillStyle="#7a7a7a";bx.fillRect(0,0,64,64);bx.fillStyle="#fff";for(var y=0;y<8;y++)for(var x=0;x<8;x++){bx.beginPath();bx.arc(x*8+4+(y%2)*4,y*8+4,2.4,0,6.3);bx.fill()}
 bump=new THREE.CanvasTexture(bc);bump.wrapS=bump.wrapT=THREE.RepeatWrapping;bump.repeat.set(45,45);fabMat=new THREE.MeshStandardMaterial({color:0x1d3263,roughness:.88,metalness:0,bumpMap:bump,bumpScale:1.1})})();
var shirtLoaded=function(){done()};
function makeShirt(fab, step) {
 let patchInfo;
// ----- shirt generated from the client's photo: silhouette -> inflated closed surface -----
    const smo = (a, b, x) => { x = Math.min(1, Math.max(0, (x - a) / (b - a))); return x * x * (3 - 2 * x); };
    const K = 72.0, CXI = 317.25, CYI = 236.25, IW = 650, IH = 488, BW = 1.4;
    const poly = [[-0.5, 2.611], [-0.549, 2.576], [-0.583, 2.536], [-0.604, 2.491], [-0.618, 2.446], [-0.625, 2.401], [-0.642, 2.358], [-0.67, 2.316], [-0.71, 2.285], [-0.762, 2.264], [-0.839, 2.243], [-0.939, 2.222], [-1.068, 2.182], [-1.224, 2.123], [-1.347, 2.066], [-1.438, 2.01], [-1.514, 1.95], [-1.576, 1.884], [-1.635, 1.804], [-1.691, 1.71], [-1.806, 1.458], [-1.979, 1.049], [-2.109, 0.769], [-2.196, 0.62], [-2.25, 0.516], [-2.271, 0.457], [-2.278, 0.398], [-2.271, 0.339], [-2.243, 0.285], [-2.194, 0.236], [-2.092, 0.167], [-1.936, 0.076], [-1.79, 0.003], [-1.655, -0.052], [-1.573, -0.092], [-1.545, -0.116], [-1.524, -0.144], [-1.51, -0.175], [-1.497, -0.234], [-1.483, -0.321], [-1.469, -0.571], [-1.455, -0.984], [-1.451, -1.444], [-1.458, -1.951], [-1.457, -2.267], [-1.446, -2.392], [-1.41, -2.481], [-1.347, -2.533], [-1.3, -2.566], [-1.269, -2.58], [-1.2, -2.597], [-1.092, -2.618], [-0.958, -2.635], [-0.799, -2.649], [-0.366, -2.656], [0.339, -2.656], [0.771, -2.649], [0.931, -2.635], [1.075, -2.615], [1.203, -2.587], [1.304, -2.543], [1.377, -2.484], [1.415, -2.066], [1.418, -1.288], [1.427, -0.766], [1.441, -0.498], [1.455, -0.316], [1.469, -0.219], [1.495, -0.148], [1.533, -0.102], [1.613, -0.057], [1.734, -0.012], [1.889, 0.061], [2.076, 0.161], [2.194, 0.236], [2.243, 0.285], [2.271, 0.339], [2.278, 0.398], [2.276, 0.444], [2.266, 0.479], [2.217, 0.575], [2.13, 0.731], [2.069, 0.856], [2.035, 0.95], [1.932, 1.184], [1.762, 1.559], [1.661, 1.773], [1.63, 1.825], [1.583, 1.884], [1.521, 1.95], [1.46, 2.002], [1.401, 2.04], [1.326, 2.08], [1.236, 2.122], [1.064, 2.181], [0.811, 2.257], [0.67, 2.314], [0.642, 2.352], [0.623, 2.403], [0.613, 2.465], [0.599, 2.514], [0.582, 2.549], [0.55, 2.582], [0.505, 2.613], [0.418, 2.635], [0.29, 2.649], [0.115, 2.656], [-0.108, 2.656], [-0.283, 2.649], [-0.411, 2.635]].map(p => ({ x: p[0], y: p[1] }));
    let minX = 1e9, maxX = -1e9, minY = 1e9, maxY = -1e9; poly.forEach(p => { minX = Math.min(minX, p.x); maxX = Math.max(maxX, p.x); minY = Math.min(minY, p.y); maxY = Math.max(maxY, p.y); });
    const bd = [];
    for (let i = 0; i < poly.length; i++) { const a = poly[i], b = poly[(i + 1) % poly.length], n = Math.max(1, Math.ceil(Math.hypot(b.x - a.x, b.y - a.y) / .02)); for (let k = 0; k < n; k++) bd.push({ x: a.x + (b.x - a.x) * k / n, y: a.y + (b.y - a.y) * k / n }); }
    const nearest = (x, y) => { let bi = 0, best = 1e9; for (let i = 0; i < bd.length; i++) { const dx = bd[i].x - x, dy = bd[i].y - y, d2 = dx * dx + dy * dy; if (d2 < best) { best = d2; bi = i; } } return [bi, Math.sqrt(best)]; };
    const pip = (x, y) => { let c = false; for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) { const a = poly[i], b = poly[j]; if ((a.y > y) !== (b.y > y) && x < (b.x - a.x) * (y - a.y) / (b.y - a.y) + a.x) c = !c; } return c; };
    const zAt = (x, y, d, ph) => {
      const t = Math.min(1, d / .7), ax = Math.abs(x), H = .62 - .32 * smo(BW - .05, BW + .35, ax);
      const z = H * Math.pow(Math.sin(t * Math.PI / 2), .75);
      const low = smo(.8, -2.3, y), ux = ax - 1.45, uy = y + .1;
      const w = .026 * Math.sin(x * 6.5 + y * 2.2 + ph) * Math.sin(y * 3.1 + x * 1.3 + ph * 1.7) * (.3 + low) + .016 * Math.sin(Math.atan2(uy, ux) * 9 + ph) * Math.exp(-Math.hypot(ux, uy) * 2.2);
      return z + w * Math.min(1, d / .25);
    };
    const frontZ = (x, y) => zAt(x, y, nearest(x, y)[1], 0);
    const S = step || .034, GX = minX - .1, GY = minY - .1, NX = Math.ceil((maxX - minX + .2) / S) + 1, NY = Math.ceil((maxY - minY + .2) / S) + 1;
    const ins = new Uint8Array(NX * NY);
    for (let j = 0; j < NY; j++) for (let i = 0; i < NX; i++) ins[j * NX + i] = pip(GX + i * S, GY + j * S) ? 1 : 0;
    const vid = new Int32Array(NX * NY).fill(-1), VX = [], VY = [], VE = [], VD = [];
    const use = (i, j) => {
      const k = j * NX + i;
      if (vid[k] < 0) { let x = GX + i * S, y = GY + j * S, e = 0, d = 0; if (ins[k]) d = nearest(x, y)[1]; else { const r = nearest(x, y); x = bd[r[0]].x; y = bd[r[0]].y; e = 1; } vid[k] = VX.length; VX.push(x); VY.push(y); VE.push(e); VD.push(d); }
      return vid[k];
    };
    const tris = [];
    for (let j = 0; j < NY - 1; j++) for (let i = 0; i < NX - 1; i++) {
      if (ins[j * NX + i] || ins[j * NX + i + 1] || ins[(j + 1) * NX + i] || ins[(j + 1) * NX + i + 1]) { const a = use(i, j), b = use(i + 1, j), c = use(i + 1, j + 1), d = use(i, j + 1); tris.push(a, b, c, a, c, d); }
    }
    const nV = VX.length, back = new Int32Array(nV); let nAll = nV;
    for (let k = 0; k < nV; k++) back[k] = VE[k] ? k : nAll++;
    const bpos = new Float32Array(nAll * 3), uvs = new Float32Array(nAll * 2);
    const uvOf = (x, y, o, k) => { o[k * 2] = (x * K + CXI) / IW; o[k * 2 + 1] = 1 - (CYI - y * K) / IH; };
    for (let k = 0; k < nV; k++) {
      const x = VX[k], y = VY[k]; bpos[k * 3] = x; bpos[k * 3 + 1] = y; bpos[k * 3 + 2] = VE[k] ? 0 : zAt(x, y, VD[k], 0); uvOf(x, y, uvs, k);
      if (!VE[k]) { const b = back[k]; bpos[b * 3] = x; bpos[b * 3 + 1] = y; bpos[b * 3 + 2] = -zAt(x, y, VD[k], 2.1); uvOf(x, y, uvs, b); }
    }
    const idxF = [], idxB = [];
    for (let t = 0; t < tris.length; t += 3) { const a = tris[t], b = tris[t + 1], c = tris[t + 2]; idxF.push(a, b, c); idxB.push(back[a], back[c], back[b]); }

    const shirt = new THREE.Group();
    const bodyGeo = new THREE.BufferGeometry();
    bodyGeo.setAttribute('position', new THREE.BufferAttribute(bpos, 3)); bodyGeo.setAttribute('uv', new THREE.BufferAttribute(uvs, 2));
    bodyGeo.setIndex(idxF.concat(idxB)); bodyGeo.addGroup(0, idxF.length, 0); bodyGeo.addGroup(idxF.length, idxB.length, 1); bodyGeo.computeVertexNormals();
    const shirtTex = new THREE.TextureLoader().load(SHIRT_IMG, function () { var f = shirtLoaded; shirtLoaded = null; if (f) f(); }); shirtTex.anisotropy = 4;
    const frontMat = new THREE.ShaderMaterial({
      uniforms: { uMap: { value: shirtTex }, uBody: { value: new THREE.Vector3(1, 1, 1) }, uAcc: { value: new THREE.Vector3(1, .76, .1) }, uMixT: { value: 0 }, uL: { value: new THREE.Vector3(.4, .7, .6) } },
      vertexShader: `varying vec2 vUv;varying vec3 vN;varying vec3 vP;void main(){vUv=uv;vN=normalize(normalMatrix*normal);vec4 mv=modelViewMatrix*vec4(position,1.);vP=mv.xyz;gl_Position=projectionMatrix*mv;}`,
      fragmentShader: `uniform sampler2D uMap;uniform vec3 uBody,uAcc,uL;uniform float uMixT;varying vec2 vUv;varying vec3 vN;varying vec3 vP;
        void main(){
          vec3 c=texture2D(uMap,vUv).rgb;
          float mx=max(c.r,max(c.g,c.b)),mn=min(c.r,min(c.g,c.b)),sat=(mx-mn)/(mx+.001),lum=dot(c,vec3(.299,.587,.114));
          float acc=smoothstep(.2,.42,sat)*step(c.r+.02,c.g)*step(c.b+.02,c.g);
          vec3 body=uBody*clamp(lum/.93,0.,1.15);
          vec3 accent=uAcc*clamp(lum/.66,0.,1.3);
          vec3 tint=mix(body,accent,acc);
          vec3 base=mix(c,tint,uMixT);
          vec3 N=normalize(vN),V=normalize(-vP);
          float ndv=clamp(dot(N,V),0.,1.),key=clamp(dot(N,normalize(uL)),-.3,1.);
          float rim=pow(1.-ndv,2.6);
          vec3 col=base*(.74+.36*key)*(1.-.3*rim)+rim*.05;
          gl_FragColor=vec4(col,1.);
        }`
    });
    shirt.add(new THREE.Mesh(bodyGeo, [frontMat, fab]));

    const ribTex = () => { const c = document.createElement('canvas'); c.width = 64; c.height = 8; const x = c.getContext('2d'); x.fillStyle = '#707070'; x.fillRect(0, 0, 64, 8); x.fillStyle = '#fff'; for (let i = 0; i < 64; i += 8) x.fillRect(i, 0, 4, 8); const t = new THREE.CanvasTexture(c); t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(26, 1); return t; };
    const rib = new THREE.MeshStandardMaterial({ color: 0x1d3263, roughness: .92, bumpMap: ribTex(), bumpScale: 2 });
    const topY = maxY;
    { const pts = [[-.5, topY - .3, -.02], [-.32, topY - .14, -.1], [0, topY - .08, -.14], [.32, topY - .14, -.1], [.5, topY - .3, -.02]];
      const m = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(pts.map(p => new THREE.Vector3(p[0], p[1], p[2]))), 24, .08, 12, false), rib); shirt.add(m); }

    // customer-logo patch where the mockup logo used to be
    const lc = document.createElement('canvas'); lc.width = 256; lc.height = 128; const lx = lc.getContext('2d');
    lx.fillStyle = '#FFC21A'; lx.beginPath(); lx.roundRect ? lx.roundRect(4, 4, 248, 120, 18) : lx.rect(4, 4, 248, 120); lx.fill();
    lx.strokeStyle = '#07080A'; lx.lineWidth = 6; lx.stroke();
    lx.fillStyle = '#07080A'; lx.font = '800 54px Arial, sans-serif'; lx.textAlign = 'center'; lx.fillText('YOUR', 128, 56); lx.fillText('LOGO', 128, 108);
    const patchM = new THREE.MeshStandardMaterial({ map: new THREE.CanvasTexture(lc), roughness: .7, side: THREE.DoubleSide, transparent: true });
    { const cx0 = (268 - CXI) / K, cy0 = -(152 - CYI) / K, pw = .42, ph = .22, P = [], U = [], I = [], nu = 10, nv = 6;
      for (let j = 0; j <= nv; j++) for (let i = 0; i <= nu; i++) { const x = cx0 - pw + 2 * pw * i / nu, y = cy0 - ph + 2 * ph * j / nv; P.push(x, y, frontZ(x, y) + .016); U.push(i / nu, j / nv); }
      for (let j = 0; j < nv; j++) for (let i = 0; i < nu; i++) { const a = j * (nu + 1) + i, b = a + 1, c = a + nu + 1, d = c + 1; I.push(a, b, d, a, d, c); }
      const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.Float32BufferAttribute(P, 3)); g.setAttribute('uv', new THREE.Float32BufferAttribute(U, 2)); g.setIndex(I); g.computeVertexNormals();
      patchInfo = { cx0: cx0, cy0: cy0, pw: pw, ph: ph }; shirt.add(new THREE.Mesh(g, patchM)); }
    shirt.scale.setScalar(3.6 / (maxY - minY)); shirt.position.y = 0;
    
 return { shirt: shirt, frontMat: frontMat, rib: rib, bodyGeo: bodyGeo, patchM: patchM, patchInfo: patchInfo, frontZ: frontZ };
}

var SH=makeShirt(fabMat),shirt=SH.shirt;shirt.scale.multiplyScalar(1);scene.add(shirt);
shirt.traverse(function(o){if(o.isMesh)o.castShadow=true});
var SH2=makeShirt(new THREE.MeshBasicMaterial(),.085),ig=SH2.bodyGeo,tint=new Float32Array(24*3);
for(var i=0;i<24;i++){var c=SWV[ORD[i]];tint[i*3]=c.x;tint[i*3+1]=c.y;tint[i*3+2]=c.z}
ig.setAttribute("aTint",new THREE.InstancedBufferAttribute(tint,3));
var instFront=new THREE.ShaderMaterial({uniforms:{uMap:{value:SH.frontMat.uniforms.uMap.value},uL:{value:new THREE.Vector3(.4,.7,.6)},uFogC:{value:new THREE.Vector3(CRGB[0],CRGB[1],CRGB[2])},uFog:{value:.0105}},
 vertexShader:"attribute vec3 aTint;varying vec2 vUv;varying vec3 vN;varying vec3 vP;varying vec3 vT;void main(){vUv=uv;vT=aTint;mat4 m=modelViewMatrix*instanceMatrix;vN=normalize(mat3(m)*normal);vec4 mv=m*vec4(position,1.);vP=mv.xyz;gl_Position=projectionMatrix*mv;}",
 fragmentShader:"uniform sampler2D uMap;uniform vec3 uL,uFogC;uniform float uFog;varying vec2 vUv;varying vec3 vN;varying vec3 vP;varying vec3 vT;void main(){vec3 c=texture2D(uMap,vUv).rgb;float mx=max(c.r,max(c.g,c.b)),mn=min(c.r,min(c.g,c.b)),sat=(mx-mn)/(mx+.001),lum=dot(c,vec3(.299,.587,.114));"+
 "float acc=smoothstep(.2,.42,sat)*step(c.r+.02,c.g)*step(c.b+.02,c.g);float am=smoothstep(.47,.7,dot(vT,vec3(.299,.587,.114)));vec3 ac=mix(vec3(1.,.76,.1),vec3(.11,.2,.39),am);"+
 "vec3 base=mix(vT*clamp(lum/.93,0.,1.15),ac*clamp(lum/.66,0.,1.3),acc);vec3 N=normalize(vN),V=normalize(-vP);float ndv=clamp(dot(N,V),0.,1.),k=clamp(dot(N,normalize(uL)),-.3,1.),rim=pow(1.-ndv,2.6);"+
 "vec3 col=base*(.78+.3*k)*(1.-.22*rim);float d=length(vP);float f=1.-exp(-d*d*uFog*uFog);gl_FragColor=vec4(mix(col,uFogC,f),1.);}"});
var instBack=new THREE.MeshStandardMaterial({color:0xffffff,roughness:.88,bumpMap:bump,bumpScale:1.1});
var team=new THREE.InstancedMesh(ig,[instFront,instBack],24);team.frustumCulled=false;team.castShadow=true;
for(var i=0;i<24;i++)team.setColorAt(i,lin(hexOf(SWV[ORD[i]])));scene.add(team);
// size tags S to XXXL on shirts 9..14
var SZL=["S","M","L","XL","XXL","XXXL"],SZM=[.8,.88,.97,1.06,1.16,1.27],SZ=[];for(var i=0;i<24;i++)SZ.push(i>=9&&i<=14?SZM[i-9]:1);
var tags=[];SZL.forEach(function(l,k){var c=document.createElement("canvas");c.width=256;c.height=160;var g=c.getContext("2d");g.fillStyle="#fffaf0";g.beginPath();g.roundRect?g.roundRect(6,6,244,148,22):g.rect(6,6,244,148);g.fill();g.lineWidth=5;g.strokeStyle="#14213d";g.stroke();g.fillStyle="#14213d";g.font="800 92px Arial,sans-serif";g.textAlign="center";g.fillText(l,128,112);
 var m=new THREE.Mesh(new THREE.PlaneGeometry(.62,.39),new THREE.MeshStandardMaterial({map:new THREE.CanvasTexture(c),roughness:.8,side:THREE.DoubleSide}));m.position.set((9+k)*GX+.8,.9,.7);m.castShadow=true;scene.add(m);tags.push(m)});

// embroidery
var pi=SH.patchInfo,stitch=null,stitchTotal=1,patchM=SH.patchM;
(function(){var P=[],cx=pi.cx0,cy=pi.cy0,w=pi.pw,h=pi.ph,rows=16;
 function add(x,y){P.push(new THREE.Vector3(x,y,SH.frontZ(x,y)+.03))}
 for(var i=0;i<=24;i++){var t=i/24,x,y;if(t<.25){x=cx-w+t*4*2*w;y=cy-h}else if(t<.5){x=cx+w;y=cy-h+(t-.25)*4*2*h}else if(t<.75){x=cx+w-(t-.5)*4*2*w;y=cy+h}else{x=cx-w;y=cy+h-(t-.75)*4*2*h}add(x,y)}
 for(var j=0;j<=rows;j++){var yy=cy-h+(j/rows)*2*h;for(var s=0;s<=6;s++){var u=s/6,xx=(j%2?1-u:u);add(cx-w+xx*2*w,yy)}}
 var g=new THREE.TubeGeometry(new THREE.CatmullRomCurve3(P),P.length*5,.0085,4,false);stitchTotal=g.index.count;
 stitch=new THREE.Mesh(g,new THREE.MeshBasicMaterial({color:0xffc21a}));stitch.geometry.setDrawRange(0,0);shirt.add(stitch);patchM.opacity=0})();

// the client's video, projected on the studio wall
var vid=document.createElement("video");vid.muted=true;vid.playsInline=true;vid.preload="auto";vid.setAttribute("playsinline","");if(VID){vid.src=VID}
var vtex=new THREE.VideoTexture(vid);vtex.minFilter=THREE.LinearFilter;vtex.magFilter=THREE.LinearFilter;vtex.generateMipmaps=false;
var scrU={uTex:{value:vtex},uA:{value:0}};
var screen=new THREE.Mesh(new THREE.PlaneGeometry(28,15.8),new THREE.ShaderMaterial({transparent:true,depthWrite:false,uniforms:scrU,
 vertexShader:"varying vec2 vUv;void main(){vUv=uv;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}",
 fragmentShader:"uniform sampler2D uTex;uniform float uA;varying vec2 vUv;void main(){vec3 c=texture2D(uTex,vUv).rgb;float e=smoothstep(0.,.14,vUv.x)*smoothstep(1.,.86,vUv.x)*smoothstep(0.,.2,vUv.y)*smoothstep(1.,.8,vUv.y);gl_FragColor=vec4(c,e*uA);}"}));
screen.position.set(CC.x,.9,WALLZ+.08);scene.add(screen);

// the dispatch box
var box=new THREE.Group();box.position.set(CC.x,FLOOR+1,CC.z);scene.add(box);
var card=new THREE.MeshStandardMaterial({color:0xb8864f,roughness:.92});
[[3.2,.08,2.5,0,-1,0],[3.2,2,.08,0,0,1.25],[3.2,2,.08,0,0,-1.25],[.08,2,2.5,1.6,0,0],[.08,2,2.5,-1.6,0,0]].forEach(function(b){var m=new THREE.Mesh(new THREE.BoxGeometry(b[0],b[1],b[2]),card);m.position.set(b[3],b[4],b[5]);m.castShadow=true;m.receiveShadow=true;box.add(m)});
var lid=new THREE.Group();lid.position.set(0,1,-1.25);box.add(lid);var lidM=new THREE.Mesh(new THREE.BoxGeometry(3.3,.08,2.6),card);lidM.position.set(0,0,1.3);lidM.castShadow=true;lid.add(lidM);
var lc2=document.createElement("canvas");lc2.width=512;lc2.height=256;var l2=lc2.getContext("2d");l2.fillStyle="#fffaf0";l2.fillRect(0,0,512,256);l2.fillStyle="#14213d";l2.font="800 88px Arial,sans-serif";l2.textAlign="center";l2.fillText("TeamTees",256,120);l2.font="500 34px Arial,sans-serif";l2.fillText("Polo T-shirts · Tiruppur",256,184);
var label=new THREE.Mesh(new THREE.PlaneGeometry(1.9,.95),new THREE.MeshStandardMaterial({map:new THREE.CanvasTexture(lc2),roughness:.7}));label.position.set(0,0,1.3);box.add(label);
box.scale.setScalar(.001);

// camera path (rail dolly, close-ups, video wall, ring)
var KF=[
 {p:0,pos:[-5,.35,12.5],look:[-1.5,.2,0],fov:36},{p:.1,pos:[2,.5,12],look:[6,.2,0],fov:36},{p:.24,pos:[10,.8,8.5],look:[14,.1,0],fov:34},
 {p:.33,pos:[14.2,.5,6.4],look:[14,.2,0],fov:32},{p:.41,pos:[14,.5,6],look:[14,.3,0],fov:31},{p:.46,pos:[13.35,.6,3.9],look:[13.55,.45,.4],fov:28},
 {p:.52,pos:[24,.6,12],look:[27,.2,0],fov:36},{p:.6,pos:[36,.6,12],look:[34,.2,0],fov:38},{p:.68,pos:[80,.9,10],look:[80,.1,-16],fov:31},
 {p:.76,pos:[80,.9,10],look:[80,.1,-16],fov:31},{p:.8,pos:[80,.7,.6],look:[85,.9,-4],fov:56}];
var cP=new THREE.CatmullRomCurve3(KF.map(function(k){return V3(k.pos[0],k.pos[1],k.pos[2])}),false,"centripetal"),cL=new THREE.CatmullRomCurve3(KF.map(function(k){return V3(k.look[0],k.look[1],k.look[2])}),false,"centripetal");
var cpos=V3(0,0,0),clook=V3(0,0,0);
function path(p){var i=0;while(i<KF.length-2&&p>KF[i+1].p)i++;var u=cl((p-KF[i].p)/(KF[i+1].p-KF[i].p)),e=sm(.12,.88,u),t=(i+e)/(KF.length-1);cP.getPoint(t,cpos);cL.getPoint(t,clook);return KF[i].fov+(KF[i+1].fov-KF[i].fov)*e}
function layout(){var w=STAGE.clientWidth||innerWidth,h=STAGE.clientHeight||innerHeight;R.setSize(w,h,false);cam.aspect=w/h;cam.updateProjectionMatrix()}
layout();addEventListener("resize",function(){layout();measure()});
var filmH=1,P=0,sp=0,mx=0,my=0,curCh=-1,lastShade="";
function measure(){filmH=Math.max(1,FILM.offsetHeight-STAGE.clientHeight)}measure();
addEventListener("pointermove",function(e){mx=e.clientX/innerWidth-.5;my=e.clientY/innerHeight-.5});
var uiEl=$("#tfui"),chs=$$(".tfch"),hero=$("#tfhero"),shadeEl=$("#tfshade"),shn=$("#tfshn"),pg=$("#tfpg"),hint=$("#tfhint");
var Mp=new THREE.Matrix4(),Mq=new THREE.Matrix4(),Mf=new THREE.Matrix4(),Q=new THREE.Quaternion(),Q0=new THREE.Quaternion(),E=new THREE.Euler(),Va=new THREE.Vector3(),Vb=new THREE.Vector3();
var t0=performance.now();
function frame(now){
 requestAnimationFrame(frame);if(!vis)return;
 var t=(now-t0)/1000,rc=FILM.getBoundingClientRect();P=cl(-rc.top/filmH)*PM;sp+=(P-sp)*(reduce||/snap/.test(location.search)?1:TT.num(TF.dataset.smooth,.09));
 var fov=path(sp),m1=sm(.76,.84,sp),m2=sm(.9,.97,sp);
 if(sp>.8){var ph=sm(.8,.9,sp),ang=-.6+ph*5.6,pb=sm(.9,1,sp);cpos.set(CC.x+Math.sin(ang)*.0,.7,.6);clook.set(CC.x+Math.sin(ang)*6,1+Math.sin(ang*.5)*.2,CC.z+Math.cos(ang)*6);fov=56-pb*16;
  cpos.set(mix(CC.x,CC.x,pb),mix(.7,3.1,pb),mix(.6,11.5,pb));clook.set(mix(clook.x,CC.x,pb),mix(clook.y,-.6,pb),mix(clook.z,CC.z,pb))}
 cam.fov=fov;cam.updateProjectionMatrix();
 var mul=cam.aspect<1?1.45:1;if(cam.aspect<1&&sp<.8){clook.x-=.5*sm(.4,.46,sp)*(1-sm(.46,.52,sp))}
 cam.position.set(clook.x+(cpos.x-clook.x)*mul+mx*.5,clook.y+(cpos.y-clook.y)*mul-my*.3,clook.z+(cpos.z-clook.z)*mul);cam.lookAt(clook);
 key.position.set(cam.position.x-8,12,9);key.target.position.set(cam.position.x+2,0,-4);key.target.updateMatrixWorld();
 // hero shirt: colour cycles through the card in the fabric chapter
 var sf=cl((sp-.27)/(.47-.27)),f=sf*23,i0=Math.min(22,Math.floor(f)),k2=sm(0,1,f-i0),a0=SWV[SEQ[i0]],a1=SWV[SEQ[i0+1]];
 var rr=mix(a0.x,a1.x,k2),gg=mix(a0.y,a1.y,k2),bb=mix(a0.z,a1.z,k2);
 if(sp<.27){rr=SWV[11].x;gg=SWV[11].y;bb=SWV[11].z}var ret=sm(.47,.52,sp);rr=mix(rr,SWV[11].x,ret);gg=mix(gg,SWV[11].y,ret);bb=mix(bb,SWV[11].z,ret);
 var U=SH.frontMat.uniforms,lm=rr*.299+gg*.587+bb*.114,am=sm(.47,.7,lm);
 U.uBody.value.set(rr,gg,bb);U.uAcc.value.set(1+(.11-1)*am,.76+(.2-.76)*am,.1+(.39-.1)*am);U.uMixT.value=1;
 fabMat.color.setRGB(rr,gg,bb).convertSRGBToLinear();SH.rib.color.setRGB(U.uAcc.value.x,U.uAcc.value.y,U.uAcc.value.z).convertSRGBToLinear();
 var lv=V3(.4,.7,.6).normalize().transformDirection(cam.matrixWorldInverse);U.uL.value.copy(lv);instFront.uniforms.uL.value.copy(lv);
 shirt.visible=m1<.001;shirt.position.set(XH,-.35,0);shirt.rotation.set(0,Math.sin(t*.6+HI)*.1,Math.sin(t*.9+HI*.7)*.04);
 // rail of shirts: line -> two rings around the camera -> into the box
 for(var i=0;i<24;i++){
  var inner=i<10,idx=inner?i:i-10,a=(idx/(inner?10:14))*Math.PI*2+(inner?0:Math.PI/14),RR=inner?6:10.5;
  var px=mix(mix(i*GX,CC.x+RR*Math.sin(a),m1),CC.x,m2),py=mix(RY,-.2,m2),pz=mix(mix(0,CC.z+RR*Math.cos(a),m1),CC.z,m2);
  var s=mix(mix(.64*SZ[i],inner?.5:.62,m1),.12,m2);if(i===HI&&m1<.001)s=.0001;
  E.set(0,m1*(a+Math.PI)+Math.sin(t*.6+i)*.1*(1-m1),Math.sin(t*.9+i*.7)*.045*(1-m2),"YXZ");Q.setFromEuler(E);
  Mp.compose(Va.set(px,py,pz),Q,Vb.set(1,1,1));
  Mq.compose(Va.set(0,-(1+2.66*s),0),Q0,Vb.set(s,s,s));Mf.multiplyMatrices(Mp,Mq);team.setMatrixAt(i,Mf);
  var hs=Math.max(.0001,1-m2);Mq.compose(Va.set(0,-.5*hs,0),Q0,Vb.set(hs,hs,hs));Mf.multiplyMatrices(Mp,Mq);hangers.setMatrixAt(i,Mf)}
 team.instanceMatrix.needsUpdate=true;hangers.instanceMatrix.needsUpdate=true;
 tags.forEach(function(m,k){m.visible=m1<.02;m.rotation.z=Math.sin(t*1.1+k)*.12;m.position.y=.9+Math.sin(t*1.3+k)*.03});
 var rs=Math.max(.001,m1*(1-m2));ring1.scale.setScalar(rs);ring2.scale.setScalar(rs);
 // embroidery, video, box
 var sg=cl((sp-.405)/(.47-.405));stitch.geometry.setDrawRange(0,Math.floor(stitchTotal*sg/6)*6);patchM.opacity=sm(.8,1,sg);
 var vs=sm(.655,.69,sp)*(1-sm(.76,.79,sp));scrU.uA.value=vs;screen.visible=vs>.01;
 var vt=cl((sp-.68)/(.76-.68))*(vid.duration||7.9);
 if(vs>.02&&Math.abs(vt-vid.currentTime)>.03&&!vid.seeking){vid.currentTime=Math.max(.001,vid.currentTime+(vt-vid.currentTime)*.4)}
 var bs=sm(.86,.92,sp);box.scale.setScalar(.001+bs*.999);lid.rotation.x=-1.9*(1-sm(.95,.99,sp));
 // UI
 var ho=1-sm(0,.04,sp);hero.style.opacity=ho;hero.style.transform="translateY("+(-sp*300)+"px)";hero.style.pointerEvents=ho<.2?"none":"";hint.style.opacity=ho;pg.style.transform="scaleX("+sp+")";
 var act=-1;chs.forEach(function(c,i){var a=+c.dataset.a,b=+c.dataset.b,o=Math.min(sm(a,a+.025,sp),1-sm(b-.025,b,sp));c.style.opacity=o;c.style.pointerEvents=o>.5?"auto":"none";if(o>.5)act=i});
 if(act!==curCh){curCh=act;rail_.forEach(function(r,i){r.classList.toggle("on",i===act)})}
 var shI=-1;if(sp>.27&&sp<.52)shI=SEQ[Math.min(23,Math.round(sf*23))];else if(sp>.05&&sp<.75){var ni=Math.max(0,Math.min(23,Math.round(cam.position.x/GX)));shI=ORD[ni]}
 shadeEl.style.opacity=shI>=0?1:0;
 if(shI>=0){var hx=SW[shI],lt=parseInt(hx.slice(1),16),L=((lt>>16)*.299+((lt>>8)&255)*.587+(lt&255)*.114);var uc=L>200?"#8b7f68":hx;if(uc!==lastShade){lastShade=uc;TF.style.setProperty("--sh",uc)}shn.textContent=String(shI+1).padStart(2,"0")+" "+NAMES[shI]}
 R.render(scene,cam)}
var pend=1;function done(){pend--;if(pend<=0)start()}
var started=false;function start(){if(started)return;started=true;TF.classList.add("rdy");requestAnimationFrame(frame)}
setTimeout(start,7000);
};

// ---------------- start ----------------
function start() { TT.boot(); TT.run(document); if (window.ScrollTrigger && TT.anim()) addEventListener("load", function () { ScrollTrigger.refresh(); }); }
if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", start); else start();
// Elementor editor: re-run when a widget is added or re-rendered
function hookElementor() {
  if (TT.hooked || !window.elementorFrontend || !elementorFrontend.hooks) return;
  TT.hooked = true;
  elementorFrontend.hooks.addAction("frontend/element_ready/global", function ($scope) { var el = $scope && $scope[0]; if (el) TT.run(el); });
}
window.addEventListener("elementor/frontend/init", hookElementor);
hookElementor();
})();
