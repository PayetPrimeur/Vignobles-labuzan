(function () {
  "use strict";
  var $ = function (id) { return document.getElementById(id); };
  var J = function (id) { return JSON.parse($(id).textContent); };
  var B = J("ed-boot"), P = J("ed-pages"), SEC = J("ed-sections"), F = J("ed-fields"), M = J("ed-media");
  var frame = $("ed-frame"), panel = $("ed-panel"), stage = $("ed-stage");
  var st = { lang: B.lang, page: B.page, data: null, fd: null, fw: null, ui: null, sel: null, tab: B.tab, view: B.pending ? "pending" : "list", editing: null, editSlot: null, scroll: null, after: null };
  var timers = {}, queue = {}, inflight = [];

  var KIND_HINT = {
    image: "JPG, PNG ou WebP, 8 Mo maximum. La photo est redimensionnée automatiquement. Utilisez uniquement de vraies photos du domaine dont vous détenez les droits.",
    cutout: "PNG détouré (fond transparent), même cadrage pour toutes les vues de la bouteille, 8 Mo maximum.",
    pdf: "Fichier PDF, 10 Mo maximum."
  };
  var TYPE_HELP = {
    line: "Une seule ligne. Écrivez **mots** pour du gras et *mots* pour de l’italique.",
    text: "Une ligne vide sépare deux paragraphes. Écrivez **mots** pour du gras et *mots* pour de l’italique.",
    list: "Un élément par ligne.",
    pairs: "Un élément par ligne, avec les parties séparées par une barre verticale « | ».",
    faq: "La question sur une ligne, la réponse juste en dessous. Laissez une ligne vide entre deux questions."
  };

  function esc(s) { return String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;"); }
  function inl(s) { return esc(s).replace(/\*\*([\s\S]+?)\*\*/g, "<strong>$1</strong>").replace(/\*([^*\n]+)\*/g, "<em>$1</em>"); }
  function prose(s) { return s.split(/\n{2,}/).map(function (p) { p = p.trim(); return p ? "<p>" + inl(p).replace(/\n/g, "<br>") + "</p>" : ""; }).join(""); }
  function plain(s) { return String(s || "").replace(/\*\*?/g, "").replace(/\s+/g, " ").trim(); }
  function fold(s) { return String(s || "").normalize("NFD").replace(/[̀-ͯ]/g, "").toLowerCase(); }
  function plural(n, a, b) { return n + " " + (n > 1 ? b : a); }

  function toast(msg) {
    var t = $("ed-toast"); t.textContent = msg; t.hidden = false;
    clearTimeout(toast.t); toast.t = setTimeout(function () { t.hidden = true; }, 3800);
  }

  function api(body, file) {
    var opt = { method: "POST", headers: { "X-CSRF": B.csrf }, credentials: "same-origin" };
    if (file) {
      var fdata = new FormData();
      Object.keys(body).forEach(function (k) { fdata.append(k, body[k]); });
      fdata.append("file", file);
      opt.body = fdata;
    } else {
      opt.headers["Content-Type"] = "application/json";
      opt.body = JSON.stringify(body);
    }
    return fetch("/admin/editeur-api.php", opt).then(function (r) {
      return r.json().catch(function () { return { ok: false, error: "Réponse inattendue du serveur." }; });
    }, function () { return { ok: false, error: "Connexion impossible : vérifiez votre connexion internet." }; }).then(function (j) {
      if (j.login) { toast(j.error); setTimeout(function () { location.href = "/admin/"; }, 1500); }
      return j;
    });
  }

  function setCount(n) {
    B.count = n;
    var c = $("ed-count");
    c.textContent = n ? plural(n, "modification non publiée", "modifications non publiées") : "Tout est publié";
    c.classList.toggle("has", n > 0);
    $("ed-publish").disabled = !n;
    $("ed-discard").disabled = !n;
  }

  /* ---------- Frame ---------- */

  function frameUrl(key, lang) { var p = P[key]; return (p ? p.u[lang] : "/") + "?edition=1"; }
  function load(url, keepScroll) {
    st.scroll = keepScroll && st.fw ? st.fw.scrollY : null;
    $("ed-loading").hidden = false;
    frame.src = url;
  }
  function go(key, lang) { load(frameUrl(key, lang), false); }
  var reloadT = null;
  function reload() {
    clearTimeout(reloadT);
    reloadT = setTimeout(function () {
      if (!st.fw) return;
      st.scroll = st.fw.scrollY;
      $("ed-loading").hidden = false;
      st.fw.location.reload();
    }, 150);
  }

  frame.addEventListener("load", function () {
    $("ed-loading").hidden = true;
    var fd, fw = frame.contentWindow;
    try { fd = frame.contentDocument; } catch (e) { return; }
    if (!fd) return;
    st.fd = fd; st.fw = fw; st.editing = null; st.editSlot = null;
    var node = fd.getElementById("ed-data");
    if (!node) { st.data = null; renderPanel(); return; }
    st.data = JSON.parse(node.textContent);
    if (st.data.key) st.page = st.data.key;
    st.lang = st.data.lang;
    syncTop();
    setup(fd, fw);
    if (st.scroll !== null) { fw.scrollTo(0, st.scroll); st.scroll = null; }
    var a = st.after; st.after = null;
    if (a) a();
    else if (st.sel) { reselect(); var t = panel.querySelector(".pn-head .pn-tags"); if (t) t.innerHTML = tagHtml(st.sel.k, st.sel.slot); }
    else renderPanel();
    try { history.replaceState(null, "", "?page=" + encodeURIComponent(st.page) + (st.lang === "en" ? "&lang=en" : "")); } catch (e) {}
  });

  function setup(fd, fw) {
    fd.querySelectorAll("details").forEach(function (d) { d.open = true; });
    var ui = fd.createElement("div");
    ui.className = "ed-ui";
    ui.setAttribute("data-ed-ui", "");
    ui.innerHTML = '<div class="ed-box ed-hov"><span></span></div><div class="ed-box ed-sel"><span></span></div>'
      + '<div class="ed-tools"><button type="button" data-cmd="bold" title="Gras (Ctrl+B)"><b>G</b></button><button type="button" data-cmd="italic" title="Italique (Ctrl+I)"><i>I</i></button><button type="button" data-cmd="done">Terminé</button></div>';
    fd.body.appendChild(ui);
    st.ui = { hov: ui.children[0], sel: ui.children[1], tools: ui.children[2] };
    var raf = 0, lx = 0, ly = 0;
    fd.addEventListener("mousemove", function (e) {
      lx = e.clientX; ly = e.clientY;
      if (raf) return;
      raf = fw.requestAnimationFrame(function () { raf = 0; hover(lx, ly); });
    });
    fd.addEventListener("mouseleave", function () { hide(st.ui.hov); });
    fd.addEventListener("click", onClick, true);
    fd.addEventListener("submit", function (e) { e.preventDefault(); toast("Les formulaires sont désactivés pendant la modification."); }, true);
    fd.addEventListener("keydown", onKey, true);
    fw.addEventListener("resize", place);
    fw.addEventListener("scroll", place, { passive: true });
    st.ui.tools.addEventListener("mousedown", function (e) { e.preventDefault(); });
    st.ui.tools.addEventListener("click", onTool);
  }

  function marker(el) {
    if (!el || el.tagName !== "IMG") return null;
    var m = /#ed=([\w-]+)$/.exec(el.getAttribute("src") || "");
    return m ? m[1] : null;
  }
  function pick(x, y) {
    var list = st.fd.elementsFromPoint(x, y);
    for (var i = 0; i < list.length; i++) {
      var el = list[i];
      if (el.closest("[data-ed-ui]")) return null;
      var t = el.closest("[data-ed]");
      if (t && F[t.getAttribute("data-ed")]) return { k: "t", slot: t.getAttribute("data-ed"), el: t };
      var m = marker(el);
      if (m && M[m]) return { k: "m", slot: m, el: el };
    }
    return null;
  }
  function textEls(slot) { return st.fd ? Array.prototype.slice.call(st.fd.querySelectorAll('[data-ed="' + slot + '"]')) : []; }
  function imgEls(slot) { return st.fd ? Array.prototype.slice.call(st.fd.querySelectorAll('img[src$="#ed=' + slot + '"]')) : []; }
  function labelOf(k, slot) { return k === "t" ? F[slot].l : M[slot].l; }

  function hide(b) { if (b) { b.style.display = "none"; b._el = null; } }
  function box(b, el, label) {
    if (!el || !st.fw) { hide(b); return; }
    var r = el.getBoundingClientRect();
    if (!r.width && !r.height) { hide(b); return; }
    b.style.display = "block";
    b.style.top = (r.top + st.fw.scrollY) + "px";
    b.style.left = (r.left + st.fw.scrollX) + "px";
    b.style.width = r.width + "px";
    b.style.height = r.height + "px";
    b.firstChild.textContent = label;
    b._el = el; b._label = label;
  }
  function place() {
    if (!st.ui) return;
    [st.ui.hov, st.ui.sel].forEach(function (b) { if (b._el) box(b, b._el, b._label); });
    if (st.editing) tools(st.editing);
  }
  function hover(x, y) {
    var p = pick(x, y);
    if (!p || (st.editing && st.editing === p.el) || (st.ui.sel._el === p.el)) { hide(st.ui.hov); return; }
    box(st.ui.hov, p.el, labelOf(p.k, p.slot) + (p.k === "m" ? " · photo" : ""));
  }

  function onClick(e) {
    if (e.target.closest("[data-ed-ui]")) return;
    if (st.editing && st.editing.contains(e.target)) { e.preventDefault(); return; }
    var ctl = e.target.closest("[data-ws-go],[data-go],[data-prev],[data-next]");
    if (ctl) { e.preventDefault(); e.stopPropagation(); control(ctl); return; }
    var p = pick(e.clientX, e.clientY);
    e.preventDefault(); e.stopPropagation();
    if (p) { select(p.k, p.slot, p.el, { x: e.clientX, y: e.clientY }); return; }
    if (st.editing) stopEdit();
    var a = e.target.closest("a[href]");
    if (a) navLink(a);
  }

  function control(ctl) {
    var fd = st.fd, i;
    if (ctl.hasAttribute("data-ws-go")) {
      i = +ctl.getAttribute("data-ws-go");
      var items = fd.querySelectorAll("[data-ws-item]");
      items.forEach(function (it, n) { it.classList.toggle("on", n === i); });
      var show = ctl.closest("[data-wshow]");
      if (show && items[i]) show.style.setProperty("--panel", items[i].getAttribute("data-panel"));
      fd.querySelectorAll("[data-ws-go]").forEach(function (b, n) { if (n === i) b.setAttribute("aria-current", "true"); else b.removeAttribute("aria-current"); });
      var num = fd.querySelector("[data-ws-num]"); if (num) num.textContent = (i < 9 ? "0" : "") + (i + 1);
    } else {
      var slides = fd.querySelectorAll(".hs-slide"), n = slides.length, cur = 0;
      slides.forEach(function (s, k) { if (s.classList.contains("on")) cur = k; });
      i = ctl.hasAttribute("data-go") ? +ctl.getAttribute("data-go") : (cur + (ctl.hasAttribute("data-next") ? 1 : n - 1)) % n;
      [".hs-slide", ".hs-name", ".hs-tint"].forEach(function (sel) { fd.querySelectorAll(sel).forEach(function (el, k) { el.classList.toggle("on", k === i); }); });
      fd.querySelectorAll(".hs-dot").forEach(function (d, k) { if (k === i) d.setAttribute("aria-current", "true"); else d.removeAttribute("aria-current"); });
    }
    hide(st.ui.sel); hide(st.ui.hov);
  }

  function navLink(a) {
    var href = a.getAttribute("href") || "";
    if (href.charAt(0) === "#") {
      var t = href.length > 1 && st.fd.getElementById(href.slice(1));
      if (t) t.scrollIntoView({ block: "start" });
      return;
    }
    var u;
    try { u = new URL(a.href); } catch (e) { return; }
    if (u.origin !== location.origin || u.pathname.indexOf("/admin") === 0 || /\.[a-z0-9]{2,4}$/i.test(u.pathname)) {
      toast("Ce lien ne s’ouvre pas pendant la modification.");
      return;
    }
    if (u.pathname === st.fw.location.pathname && u.hash) {
      var h = st.fd.getElementById(decodeURIComponent(u.hash.slice(1)));
      if (h) h.scrollIntoView({ block: "start" });
      return;
    }
    st.sel = null; st.view = "list";
    load(u.pathname + "?edition=1", false);
  }

  /* ---------- Selection and inline editing ---------- */

  function select(k, slot, el, at) {
    st.sel = { k: k, slot: slot };
    st.view = "list";
    if (st.editing && st.editing !== el) stopEdit();
    if (st.fd) {
      var els = k === "t" ? textEls(slot) : imgEls(slot);
      el = el || els[0] || null;
      if (el) {
        if (!at) el.scrollIntoView({ block: "center" });
        box(st.ui.sel, el, labelOf(k, slot));
        hide(st.ui.hov);
      } else hide(st.ui.sel);
      var f = F[slot];
      if (k === "t" && el && el.hasAttribute("data-ed-in") && f.t !== "bool" && (f.g === "both" || st.lang === "fr") && st.editing !== el) startEdit(el, slot, at);
    }
    renderPanel();
  }
  function reselect() {
    var s = st.sel; if (!s) return;
    var els = s.k === "t" ? textEls(s.slot) : imgEls(s.slot);
    if (els[0]) box(st.ui.sel, els[0], labelOf(s.k, s.slot)); else hide(st.ui.sel);
  }

  function shown(f) { return st.lang === "en" && f.g === "both" ? (f.en || f.fr) : f.fr; }

  function startEdit(el, slot, at) {
    st.editing = el; st.editSlot = slot;
    el.setAttribute("contenteditable", "true");
    el.spellcheck = true;
    try { st.fd.execCommand("defaultParagraphSeparator", false, "p"); } catch (e) {}
    el.addEventListener("input", onInput);
    el.addEventListener("paste", onPaste);
    el.focus({ preventScroll: true });
    var sel = st.fw.getSelection(), r = null;
    if (at && st.fd.caretRangeFromPoint) r = st.fd.caretRangeFromPoint(at.x, at.y);
    if (!r) { r = st.fd.createRange(); r.selectNodeContents(el); r.collapse(false); }
    sel.removeAllRanges(); sel.addRange(r);
    tools(el);
  }
  function stopEdit() {
    var el = st.editing; if (!el) return;
    var slot = st.editSlot;
    el.removeAttribute("contenteditable");
    el.removeEventListener("input", onInput);
    el.removeEventListener("paste", onPaste);
    st.editing = null; st.editSlot = null;
    st.ui.tools.style.display = "none";
    paint(slot);
  }
  function tools(el) {
    var t = st.ui.tools, r = el.getBoundingClientRect();
    t.style.display = "flex";
    t.style.top = Math.max(st.fw.scrollY + 4, r.top + st.fw.scrollY - 44) + "px";
    t.style.left = Math.max(4, r.right + st.fw.scrollX - t.offsetWidth) + "px";
  }

  function wrap(s, m) {
    var c = s.trim();
    if (!c) return s;
    return s.match(/^\s*/)[0] + m + c + m + s.match(/\s*$/)[0];
  }
  function ser(node) {
    var o = "";
    node.childNodes.forEach(function (n) {
      if (n.nodeType === 3) { o += n.nodeValue; return; }
      if (n.nodeType !== 1) return;
      var t = n.tagName;
      if (t === "BR") { o += "\n"; return; }
      var inner = ser(n);
      if (t === "STRONG" || t === "B") o += wrap(inner, "**");
      else if (t === "EM" || t === "I") o += wrap(inner, "*");
      else if (t === "P" || t === "DIV") { if (o && !/\n\n$/.test(o)) o = o.replace(/\n?$/, "\n\n"); o += inner; }
      else o += inner;
    });
    return o;
  }
  function norm(s, type) {
    s = s.replace(/ /g, " ").replace(/\*\*\*\*/g, "").replace(/\*\*(\s*)\*\*/g, "$1");
    s = type === "line" ? s.replace(/\s+/g, " ") : s.replace(/[ \t]+\n/g, "\n").replace(/\n{3,}/g, "\n\n");
    return s.trim();
  }

  function onInput() {
    var el = st.editing, slot = st.editSlot; if (!el) return;
    var f = F[slot], v = norm(ser(el), f.t), lg = st.lang === "en" && f.g === "both" ? "en" : "fr";
    f[lg] = v;
    var box2 = panel.querySelector('[data-lang="' + lg + '"]');
    if (box2 && st.sel && st.sel.slot === slot) { box2.value = v; counter(box2, f); }
    queueSave(slot, false);
    place();
  }
  function onPaste(e) {
    e.preventDefault();
    var txt = (e.clipboardData || st.fw.clipboardData).getData("text/plain") || "";
    if (F[st.editSlot].t === "line" || st.editing.getAttribute("data-ed-in") === "line") txt = txt.replace(/\s+/g, " ");
    st.fd.execCommand("insertText", false, txt);
  }
  function onKey(e) {
    if (!st.editing) { if (e.key === "Escape") { st.sel = null; hide(st.ui.sel); renderPanel(); } return; }
    if (e.key === "Escape") { e.preventDefault(); stopEdit(); return; }
    if (e.key === "Enter" && st.editing.getAttribute("data-ed-in") === "line") { e.preventDefault(); stopEdit(); }
  }
  function onTool(e) {
    var b = e.target.closest("button"); if (!b || !st.editing) return;
    var cmd = b.getAttribute("data-cmd");
    if (cmd === "done") { stopEdit(); return; }
    st.fd.execCommand(cmd, false, null);
    onInput();
  }

  function paint(slot) {
    var f = F[slot], v = shown(f), needReload = false;
    var els = textEls(slot);
    if (!els.length || f.t === "bool") needReload = true;
    els.forEach(function (el) {
      if (el === st.editing) return;
      var mode = el.getAttribute("data-ed-in");
      if (mode === "prose") el.innerHTML = prose(v);
      else if (mode === "line") el.innerHTML = inl(v);
      else needReload = true;
    });
    return needReload;
  }

  /* ---------- Saving ---------- */

  function queueSave(slot, rel) {
    clearTimeout(timers[slot]);
    queue[slot] = queue[slot] || rel;
    status("Modification en cours…");
    timers[slot] = setTimeout(function () { save(slot); }, rel ? 700 : 600);
  }
  function save(slot) {
    clearTimeout(timers[slot]); delete timers[slot];
    var rel = queue[slot]; delete queue[slot];
    var f = F[slot];
    var p = api({ action: "text", slot: slot, fr: f.fr, en: f.en, v: f.v ? 1 : 0 }).then(function (r) {
      if (!r.ok) { status(r.error, true); return; }
      f.d = r.draft;
      setCount(r.count);
      status(r.draft ? "Brouillon enregistré · cliquez sur « Publier » pour le mettre en ligne." : "Identique à la version en ligne.");
      if (rel) reload();
      tags(slot);
    });
    inflight.push(p);
    p.then(function () { inflight.splice(inflight.indexOf(p), 1); });
    return p;
  }
  function flush() {
    Object.keys(timers).forEach(save);
    return Promise.all(inflight.slice());
  }
  function status(msg, err) {
    var s = panel.querySelector(".pn-status"); if (!s) { if (err) toast(msg); return; }
    s.textContent = msg; s.classList.toggle("err", !!err);
  }
  function tags(slot) {
    var t = panel.querySelector(".pn-head .pn-tags");
    if (t && st.sel && st.sel.slot === slot) t.innerHTML = tagHtml("t", slot);
  }

  /* ---------- Panel ---------- */

  function pageLabel() { return P[st.page] ? P[st.page].l : "Page"; }
  function tagHtml(k, slot) {
    var h = "";
    if (k === "t") {
      var f = F[slot];
      if (f.d) h += '<span class="tag tag-d">Non publié</span>';
      if (f.c && !f.v && f.fr.trim()) h += '<span class="tag tag-p">À valider</span>';
    } else if (M[slot].d) h += '<span class="tag tag-d">Non publié</span>';
    return h;
  }
  function pendingSlots() { return Object.keys(F).filter(function (s) { var f = F[s]; return f.c && !f.v && f.fr.trim(); }); }

  function renderPanel() {
    if (st.sel && st.sel.k === "t" && F[st.sel.slot]) return renderField(st.sel.slot);
    if (st.sel && st.sel.k === "m" && M[st.sel.slot]) return renderMedia(st.sel.slot);
    if (st.view === "pending") return renderPending();
    renderList();
  }

  function pageTexts() {
    var seen = {}, out = [], rest = [];
    if (st.fd) st.fd.querySelectorAll("[data-ed]").forEach(function (el) {
      var s = el.getAttribute("data-ed"); if (F[s] && !seen[s]) { seen[s] = 1; out.push(s); }
    });
    Object.keys(F).forEach(function (s) { if (F[s].s === st.page && !seen[s]) rest.push(s); });
    return [out, rest];
  }
  function pageMedia() {
    var list = (st.data && st.data.media) || [], order = [];
    if (st.fd) st.fd.querySelectorAll('img[src*="#ed="]').forEach(function (img) { var m = marker(img); if (m && list.indexOf(m) > -1 && order.indexOf(m) < 0) order.push(m); });
    list.forEach(function (m) { if (order.indexOf(m) < 0) order.push(m); });
    return order;
  }
  function textItem(s) {
    var f = F[s], v = plain(shown(f));
    return '<li><button type="button" data-t="' + esc(s) + '"><span class="pn-l">' + esc(f.l) + '</span><span class="pn-tags">' + tagHtml("t", s) + '</span>'
      + '<span class="pn-x' + (v ? "" : " empty") + '">' + esc(f.t === "bool" ? (f.fr === "1" ? "Oui" : "Non") : (v || "Vide : rien ne s’affiche")) + "</span></button></li>";
  }
  function thumb(s) {
    var m = M[s], u = m.u;
    if (m.k === "pdf") return '<span class="pn-th">' + (m.f ? "PDF" : "Aucun PDF") + "</span>";
    return '<span class="pn-th' + (m.k === "cutout" ? " cut" : "") + '">' + (u ? '<img src="' + esc(u) + '" alt="" loading="lazy">' : "Aucune photo") + "</span>";
  }
  function mediaItem(s) {
    return '<button type="button" data-m="' + esc(s) + '">' + thumb(s) + tagHtml("m", s) + "<span>" + esc(M[s].l) + "</span></button>";
  }

  function renderList() {
    var tx = pageTexts(), md = pageMedia(), np = pendingSlots().length;
    var h = '<div><p class="pn-kicker">' + (st.lang === "en" ? "Page · version anglaise" : "Page") + "</p><h2>" + esc(pageLabel()) + "</h2>"
      + '<p class="pn-hint">Cliquez sur un texte ou une photo dans la page pour le modifier. Les changements restent en brouillon jusqu’à « Publier ».</p></div>';
    if (np) h += '<button type="button" class="pn-pend" data-pending>' + plural(np, "contenu à valider avant publication", "contenus à valider avant publication") + "</button>";
    h += '<div class="pn-tabs"><button type="button" data-tab="textes" aria-pressed="' + (st.tab === "textes") + '">Textes (' + (tx[0].length + tx[1].length) + ')</button>'
      + '<button type="button" data-tab="images" aria-pressed="' + (st.tab === "images") + '">Photos et fichiers (' + md.length + ")</button></div>";
    if (st.tab === "textes") {
      h += '<ul class="pn-list">' + tx[0].map(textItem).join("") + "</ul>";
      if (tx[1].length) h += '<p class="pn-sub">Pas affichés sur la page (vides ou masqués)</p><ul class="pn-list">' + tx[1].map(textItem).join("") + "</ul>";
      if (!tx[0].length && !tx[1].length) h += '<p class="pn-hint">Aucun texte modifiable sur cette page.</p>';
    } else {
      var groups = {};
      md.forEach(function (s) { (groups[M[s].g] = groups[M[s].g] || []).push(s); });
      Object.keys(groups).forEach(function (g) { h += '<p class="pn-sub">' + esc(g) + '</p><div class="pn-grid">' + groups[g].map(mediaItem).join("") + "</div>"; });
      if (!md.length) h += '<p class="pn-hint">Aucune photo modifiable sur cette page.</p>';
    }
    if (st.page.indexOf("vin-") === 0) h += '<a class="pn-link" href="/admin/produits.php">Nom, prix et visibilité de ce vin : page Produits →</a>';
    panel.innerHTML = h;
  }

  function renderPending() {
    var list = pendingSlots(), by = {};
    list.forEach(function (s) { (by[F[s].s] = by[F[s].s] || []).push(s); });
    var h = '<button type="button" class="pn-back" data-list>← Retour à la page</button><div><p class="pn-kicker">Tout le site</p><h2>À valider</h2>'
      + '<p class="pn-hint">Ces contenus sont visibles ici et sur le site de test, mais <b>restent masqués sur le site en ligne</b> tant que la case « Contenu vérifié » n’est pas cochée.</p></div>';
    Object.keys(by).forEach(function (k) { h += '<p class="pn-sub">' + esc(SEC[k] || k) + '</p><ul class="pn-list">' + by[k].map(function (s) {
      return '<li><button type="button" data-t="' + esc(s) + '"><span class="pn-l">' + esc(F[s].l) + '</span><span class="pn-x">' + esc(F[s].c) + "</span></button></li>";
    }).join("") + "</ul>"; });
    if (!list.length) h += '<p class="pn-hint">Tout est validé.</p>';
    panel.innerHTML = h;
  }

  function counter(input, f) {
    var n = input.value.length, c = input.closest(".pn-f").querySelector("small");
    c.textContent = n + " / " + f.m;
    c.classList.toggle("over", n > f.m);
  }

  function renderField(slot) {
    var f = F[slot];
    var h = '<button type="button" class="pn-back" data-list>← Tous les contenus de la page</button>'
      + '<div class="pn-head"><p class="pn-kicker">' + esc(SEC[f.s] || "") + "</p><h2>" + esc(f.l) + '</h2><p class="pn-tags">' + tagHtml("t", slot) + "</p></div>";
    if (f.c) h += '<div class="pn-check' + (f.v ? " ok" : "") + '"><p><b>' + (f.v ? "Vérifié" : "À vérifier") + "</b> : " + esc(f.c) + '</p><label><input type="checkbox" data-ok' + (f.v ? " checked" : "") + '> Contenu vérifié, publiable</label>'
      + '<p class="pn-note">Tant que cette case n’est pas cochée, ce contenu n’apparaît pas sur le site en ligne.</p></div>';
    if (f.t === "bool") {
      h += '<label class="pn-bool"><input type="checkbox" data-bool' + (f.fr === "1" ? " checked" : "") + "> Oui</label>";
    } else {
      var langs = f.g === "both" ? ["fr", "en"] : ["fr"];
      langs.forEach(function (lg) {
        var v = f[lg], name = lg === "fr" ? "Français" : "Anglais";
        var field = f.t === "line" ? '<input type="text" data-lang="' + lg + '" value="' + esc(v) + '"' + (lg === "en" && f.fr ? ' placeholder="Vide : le texte français est utilisé"' : "") + ">"
          : '<textarea data-lang="' + lg + '" rows="' + Math.min(16, Math.max(4, Math.ceil(v.length / 46) + (v.match(/\n/g) || []).length)) + '"' + (lg === "en" && f.fr ? ' placeholder="Vide : le texte français est utilisé"' : "") + ">" + esc(v) + "</textarea>";
        h += '<label class="pn-f"><span>' + name + "<small></small></span>" + field + "</label>";
      });
      var help = TYPE_HELP[f.t] || "";
      if (textEls(slot).some(function (el) { return el.hasAttribute("data-ed-in"); })) help += " Vous pouvez aussi écrire directement dans la page : sélectionnez des mots puis G ou I.";
      if (help) h += '<p class="pn-help">' + esc(help).replace(/\*\*mots\*\*/, "<b>**mots**</b>").replace(/(^|[^*])\*mots\*(?!\*)/, "$1<i>*mots*</i>") + "</p>";
    }
    var changed = f.fr !== f.o[0] || (f.t !== "bool" && f.en !== f.o[1]);
    if (changed) h += '<div class="pn-act"><button type="button" class="eb eb-soft" data-reset>Rétablir le texte d’origine</button></div>';
    h += '<p class="pn-status"></p>';
    panel.innerHTML = h;
    panel.querySelectorAll("[data-lang]").forEach(function (inp) { counter(inp, f); });
  }

  function renderMedia(slot) {
    var m = M[slot], ph = m.u && m.u.indexOf("/assets/img/vignes") > -1 && !m.f;
    var h = '<button type="button" class="pn-back" data-list>← Tous les contenus de la page</button>'
      + '<div class="pn-head"><p class="pn-kicker">' + esc(m.g) + "</p><h2>" + esc(m.l) + '</h2><p class="pn-tags">' + tagHtml("m", slot) + "</p></div>";
    h += '<div class="pn-prev">';
    if (m.k === "pdf") h += m.f ? '<p><a class="pn-link" href="' + esc(m.w) + '" target="_blank" rel="noopener">Ouvrir le PDF</a></p>' : "<p>Aucun PDF pour l’instant.</p>";
    else h += m.u ? '<img src="' + esc(m.w || m.u) + '" alt="">' : "<p>Aucune photo pour l’instant.</p>";
    h += "</div>";
    if (ph) h += '<p class="pn-help">Photo provisoire (vignes) : elle n’apparaît pas sur le site en ligne. Ajoutez la vraie photo.</p>';
    h += '<div class="pn-act"><label class="eb eb-go pn-file">' + (m.k === "pdf" ? (m.f ? "Remplacer le PDF" : "Ajouter un PDF") : (m.f ? "Remplacer la photo" : "Ajouter une photo"))
      + '<input type="file" data-file accept="' + (m.k === "pdf" ? "application/pdf,.pdf" : "image/jpeg,image/png,image/webp") + '"></label>';
    if (m.f) h += '<button type="button" class="eb eb-del" data-remove>Retirer</button>';
    if (m.d) h += '<button type="button" class="eb eb-soft" data-undo>Annuler ce changement</button>';
    h += '</div><p class="pn-help">' + esc(KIND_HINT[m.k] || "") + '</p><p class="pn-status"></p>';
    panel.innerHTML = h;
  }

  function applyMedia(slot, media) {
    M[slot] = media;
    var els = imgEls(slot);
    if (media.w && els.length) els.forEach(function (img) { img.removeAttribute("srcset"); img.src = media.w + "#ed=" + slot; });
    else reload();
  }

  panel.addEventListener("click", function (e) {
    var b = e.target.closest("button"); if (!b) return;
    if (b.hasAttribute("data-t")) return open("t", b.getAttribute("data-t"));
    if (b.hasAttribute("data-m")) return open("m", b.getAttribute("data-m"));
    if (b.hasAttribute("data-tab")) { st.tab = b.getAttribute("data-tab"); return renderList(); }
    if (b.hasAttribute("data-pending")) { st.view = "pending"; return renderPanel(); }
    if (b.hasAttribute("data-list")) { if (st.editing) stopEdit(); st.sel = null; st.view = "list"; if (st.ui) hide(st.ui.sel); return renderPanel(); }
    var slot = st.sel && st.sel.slot;
    if (b.hasAttribute("data-reset")) {
      var f = F[slot]; f.fr = f.o[0]; f.en = f.o[1]; f.v = false;
      if (st.editing) stopEdit();
      queueSave(slot, paint(slot)); renderField(slot); status("Texte d’origine rétabli (brouillon).");
      return;
    }
    if (b.hasAttribute("data-remove") || b.hasAttribute("data-undo")) {
      if (b.hasAttribute("data-remove") && !confirm("Retirer ce fichier ? Le changement sera appliqué au site lors de la publication.")) return;
      status("Enregistrement…");
      api({ action: b.hasAttribute("data-remove") ? "file_remove" : "file_undo", slot: slot }).then(function (r) {
        if (!r.ok) { status(r.error, true); return; }
        setCount(r.count); applyMedia(slot, r.media); renderMedia(slot);
      });
    }
  });

  panel.addEventListener("input", function (e) {
    var t = e.target, slot = st.sel && st.sel.slot;
    if (!slot || !F[slot]) return;
    var f = F[slot];
    if (t.hasAttribute("data-lang")) {
      var lg = t.getAttribute("data-lang");
      f[lg] = t.value;
      counter(t, f);
      var affects = lg === "fr" || st.lang === "en";
      queueSave(slot, affects ? paint(slot) : false);
    }
  });
  panel.addEventListener("change", function (e) {
    var t = e.target, slot = st.sel && st.sel.slot;
    if (!slot) return;
    if (t.hasAttribute("data-ok")) {
      F[slot].v = t.checked;
      t.closest(".pn-check").classList.toggle("ok", t.checked);
      queueSave(slot, false);
    } else if (t.hasAttribute("data-bool")) {
      F[slot].fr = t.checked ? "1" : "0";
      queueSave(slot, true);
    } else if (t.hasAttribute("data-file") && t.files[0]) {
      status("Envoi en cours…");
      api({ action: "file", slot: slot }, t.files[0]).then(function (r) {
        if (!r.ok) { status(r.error, true); t.value = ""; return; }
        setCount(r.count); applyMedia(slot, r.media); renderMedia(slot);
        status("Fichier ajouté en brouillon · cliquez sur « Publier » pour le mettre en ligne.");
      });
    }
  });

  function textPage(slot) { var s = F[slot].s; return P[s] ? s : null; }
  function mediaPage(slot) {
    var g = M[slot].g, key = null;
    Object.keys(SEC).forEach(function (k) { if (SEC[k] === g && P[k]) key = k; });
    if (g === "Frise chronologique") key = "histoire";
    var best = null;
    Object.keys(P).forEach(function (k) {
      if (k.indexOf("vin-") !== 0) return;
      var sl = k.slice(4);
      var ok = slot === "etiquette-" + sl || slot === "pdf-" + sl + "-fr" || slot === "pdf-" + sl + "-en" || slot === "vin-" + sl || slot.indexOf("vin-" + sl + "-") === 0;
      if (ok && (!best || sl.length > best.length)) best = sl;
    });
    if (!key && best) key = "vin-" + best;
    return key;
  }
  function open(k, slot) {
    var target = k === "t" ? textPage(slot) : mediaPage(slot);
    st.view = "list";
    if (target && target !== st.page) {
      st.sel = { k: k, slot: slot };
      st.after = function () { select(k, slot, null, null); };
      renderPanel();
      go(target, st.lang);
      return;
    }
    select(k, slot, null, null);
  }

  /* ---------- Top bar ---------- */

  function syncTop() {
    var sel = $("ed-page");
    if (P[st.page]) sel.value = st.page;
    document.querySelectorAll("[data-lang]").forEach(function (b) { if (b.closest(".edt-top")) b.setAttribute("aria-pressed", String(b.getAttribute("data-lang") === st.lang)); });
  }
  $("ed-page").addEventListener("change", function () {
    if (st.editing) stopEdit();
    st.sel = null; st.view = "list";
    go(this.value, st.lang);
  });
  document.querySelectorAll(".edt-top [data-lang]").forEach(function (b) {
    b.addEventListener("click", function () {
      var lg = b.getAttribute("data-lang"); if (lg === st.lang) return;
      if (st.editing) stopEdit();
      var u = st.data && st.data.urls && st.data.urls[lg];
      load(u ? u + "?edition=1" : frameUrl(st.page, lg), false);
    });
  });
  document.querySelectorAll("[data-device]").forEach(function (b) {
    b.addEventListener("click", function () {
      var mob = b.getAttribute("data-device") === "mobile";
      stage.classList.toggle("is-mobile", mob);
      document.querySelectorAll("[data-device]").forEach(function (x) { x.setAttribute("aria-pressed", String(x === b)); });
      fit();
      setTimeout(place, 60);
    });
  });

  var DESK = 1280;
  function fit() {
    var mob = stage.classList.contains("is-mobile"), w = stage.clientWidth, h = stage.clientHeight;
    var on = !mob && w < DESK && w > 500;
    stage.classList.toggle("is-fit", on);
    if (!on) { frame.style.width = frame.style.height = frame.style.transform = ""; return; }
    var k = w / DESK;
    frame.style.width = DESK + "px";
    frame.style.height = (h / k) + "px";
    frame.style.transform = "scale(" + k + ")";
  }
  window.addEventListener("resize", fit);

  $("ed-publish").addEventListener("click", function () {
    if (!confirm("Mettre en ligne " + plural(B.count, "modification", "modifications") + " ? Elles seront visibles immédiatement sur le site.")) return;
    var btn = this; btn.disabled = true;
    flush().then(function () { return api({ action: "publish" }); }).then(function (r) {
      if (!r.ok) { toast(r.error); btn.disabled = false; return; }
      sessionStorage.setItem("ed-msg", plural(r.published, "modification publiée", "modifications publiées") + " sur le site.");
      location.reload();
    });
  });
  $("ed-discard").addEventListener("click", function () {
    if (!confirm("Annuler toutes les modifications non publiées ? Les textes et photos reviendront à la version en ligne.")) return;
    Object.keys(timers).forEach(function (s) { clearTimeout(timers[s]); delete timers[s]; });
    Promise.all(inflight.slice()).then(function () { return api({ action: "discard" }); }).then(function (r) {
      if (!r.ok) { toast(r.error); return; }
      sessionStorage.setItem("ed-msg", "Modifications annulées.");
      location.reload();
    });
  });
  window.addEventListener("beforeunload", function (e) {
    if (Object.keys(timers).length || inflight.length) { flush(); e.preventDefault(); e.returnValue = ""; }
  });

  /* ---------- Search ---------- */

  var sIn = $("ed-search"), sOut = $("ed-results"), hits = [];
  function search() {
    var q = fold(sIn.value).trim();
    if (q.length < 2) { sOut.hidden = true; return; }
    var words = q.split(/\s+/), tx = [], md = [];
    Object.keys(F).forEach(function (s) {
      var f = F[s], hay = fold(f.l + " " + (SEC[f.s] || "") + " " + plain(f.fr) + " " + plain(f.en));
      if (words.every(function (w) { return hay.indexOf(w) > -1; })) tx.push(s);
    });
    Object.keys(M).forEach(function (s) {
      var hay = fold(M[s].l + " " + M[s].g + " photo image fichier");
      if (words.every(function (w) { return hay.indexOf(w) > -1; })) md.push(s);
    });
    tx = tx.slice(0, 10); md = md.slice(0, 6);
    hits = tx.map(function (s) { return ["t", s]; }).concat(md.map(function (s) { return ["m", s]; }));
    var h = "";
    if (tx.length) h += "<p>Textes</p>" + tx.map(function (s, i) {
      var f = F[s], v = plain(f.fr), at = v.toLowerCase().indexOf(words[0]);
      var snip = at > 30 ? "…" + v.slice(at - 20, at + 80) : v.slice(0, 100);
      return '<button type="button" data-hit="' + i + '"><b>' + esc(f.l) + "</b><small>" + esc((SEC[f.s] || "") + " · " + snip) + "</small></button>";
    }).join("");
    if (md.length) h += "<p>Photos et fichiers</p>" + md.map(function (s, i) {
      return '<button type="button" data-hit="' + (tx.length + i) + '"><b>' + esc(M[s].l) + "</b><small>" + esc(M[s].g) + "</small></button>";
    }).join("");
    sOut.innerHTML = h || '<div class="none">Aucun résultat.</div>';
    sOut.hidden = false;
  }
  sIn.addEventListener("input", search);
  sIn.addEventListener("focus", search);
  sIn.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { sOut.hidden = true; sIn.blur(); }
    if (e.key === "Enter" && hits[0]) { e.preventDefault(); sOut.hidden = true; sIn.value = ""; sIn.blur(); open(hits[0][0], hits[0][1]); }
  });
  sOut.addEventListener("mousedown", function (e) { e.preventDefault(); });
  sOut.addEventListener("click", function (e) {
    var b = e.target.closest("[data-hit]"); if (!b) return;
    var h = hits[+b.getAttribute("data-hit")];
    sOut.hidden = true; sIn.value = ""; sIn.blur();
    open(h[0], h[1]);
  });
  document.addEventListener("click", function (e) { if (!e.target.closest(".edt-search")) sOut.hidden = true; });

  /* ---------- Start ---------- */

  setCount(B.count);
  fit();
  var msg = sessionStorage.getItem("ed-msg");
  if (msg) { sessionStorage.removeItem("ed-msg"); toast(msg); }
  if (B.field && F[B.field]) { st.sel = { k: "t", slot: B.field }; st.after = function () { select("t", B.field, null, null); }; }
  else if (B.image && M[B.image]) { st.sel = { k: "m", slot: B.image }; st.after = function () { select("m", B.image, null, null); }; }
  renderPanel();
  go(st.page, st.lang);
})();
