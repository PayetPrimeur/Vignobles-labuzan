import {
  WebGLRenderer, Scene, PerspectiveCamera, LatheGeometry, CylinderGeometry, Vector2, Mesh, Group,
  MeshPhysicalMaterial, MeshStandardMaterial, CanvasTexture, TextureLoader, PMREMGenerator,
  SRGBColorSpace, ACESFilmicToneMapping, DirectionalLight, AmbientLight,
  PlaneGeometry, SphereGeometry, MeshBasicMaterial, BackSide, DoubleSide, Color,
} from 'three';

const root = document.querySelector('[data-slider]');
const stage = root && root.querySelector('.hs-stage');
const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function webglOk() {
  try {
    const c = document.createElement('canvas');
    return !!(window.WebGLRenderingContext && (c.getContext('webgl2') || c.getContext('webgl')));
  } catch (e) {
    return false;
  }
}

const BODY = [
  [0, 0], [0.34, 0], [0.4, 0.03], [0.425, 0.1], [0.425, 1.86], [0.41, 1.97], [0.36, 2.1], [0.27, 2.24],
  [0.19, 2.36], [0.152, 2.47], [0.142, 2.56], [0.142, 2.95], [0.158, 2.97], [0.158, 3.02], [0.13, 3.05], [0, 3.05],
];
const CAPSULE = [[0, 2.5], [0.149, 2.5], [0.162, 2.52], [0.162, 3.035], [0.15, 3.065], [0.12, 3.075], [0, 3.075]];
const LABEL_ARC = Math.PI;
const LABEL_H = 1.08;
const LABEL_Y = 1.0;


function done(ok) {
  if (root) root.classList.toggle('hs-3d', ok);
  document.documentElement.classList.remove('hs-wait');
}

const pause = () => new Promise((r) => setTimeout(r, 0));
const idle = () => new Promise((r) => {
  const go = () => ('requestIdleCallback' in window ? requestIdleCallback(() => r(), { timeout: 300 }) : setTimeout(r, 50));
  if (document.readyState === 'complete') go(); else window.addEventListener('load', go, { once: true });
});

function loadImage(url) {
  return new Promise((ok, ko) => {
    const im = new Image();
    im.decoding = 'async';
    im.onload = () => ok(im);
    im.onerror = ko;
    im.src = url;
  });
}

function readView(im) {
  const k0 = Math.min(1, 1100 / im.naturalHeight);
  const w = Math.round(im.naturalWidth * k0), h = Math.round(im.naturalHeight * k0);
  const c = document.createElement('canvas');
  c.width = w; c.height = h;
  const g = c.getContext('2d', { willReadFrequently: true });
  g.drawImage(im, 0, 0, w, h);
  const px = g.getImageData(0, 0, w, h).data;
  const left = new Int32Array(h).fill(-1), right = new Int32Array(h).fill(-1);
  let top = -1, bottom = -1;
  for (let y = 0; y < h; y++) {
    const row = y * w * 4;
    let l = -1, r = -1;
    for (let x = 0; x < w; x++) if (px[row + x * 4 + 3] > 128) { l = x; break; }
    if (l < 0) continue;
    for (let x = w - 1; x >= l; x--) if (px[row + x * 4 + 3] > 128) { r = x; break; }
    left[y] = l; right[y] = r;
    if (top < 0) top = y;
    bottom = y;
  }
  const k = 6;
  const sl = new Float32Array(h).fill(-1), sr = new Float32Array(h).fill(-1);
  for (let y = top; y <= bottom; y++) {
    let a = 0, b = 0, n = 0;
    for (let d = -k; d <= k; d++) {
      const yy = y + d;
      if (yy < top || yy > bottom || left[yy] < 0) continue;
      a += left[yy]; b += right[yy]; n++;
    }
    if (n) { sl[y] = a / n; sr[y] = b / n; }
  }
  return { w, h, px, left: sl, right: sr, top, bottom };
}

async function photoBottle(d, envMap) {
  const all = (d.photos || []).filter((p) => p && p.url);
  const front = all.find((p) => p.angle === 0);
  if (!front) return null;
  const rear = all.filter((p) => Math.abs(Math.abs(p.angle) - 180) <= 60).sort((x, y) => Math.abs(Math.abs(x.angle) - 180) - Math.abs(Math.abs(y.angle) - 180))[0];
  const list = rear ? [front, rear] : [front];
  const imgs = await Promise.all(list.map((p) => loadImage(p.url)));
  const views = [];
  for (let i = 0; i < imgs.length; i++) {
    views.push({ ...readView(imgs[i]), angle: (list[i].angle * Math.PI) / 180 });
    await pause();
  }
  const base = views[0], back = views[1] || null;
  const H = base.bottom - base.top + 1;
  const scale = 3.05 / H;

  const step = 6;
  const pts = [new Vector2(0, 0)];
  for (let k = 0; k <= H - 1; k += step) {
    const y = base.bottom - k;
    const hw = base.left[y] < 0 ? 0 : (base.right[y] - base.left[y]) / 2;
    pts.push(new Vector2(Math.max(hw * scale, 0.001), k * scale));
  }
  pts.push(new Vector2(0, (H - 1) * scale));

  const TW = 1536, TH = Math.min(1100, H);
  const tc = document.createElement('canvas');
  tc.width = TW; tc.height = TH;
  const tg = tc.getContext('2d');
  const out = tg.createImageData(TW, TH);
  const o = out.data;
  const sample = (v, a, frac) => {
    const vy = Math.round(v.bottom - frac * (v.bottom - v.top));
    if (vy < 0 || vy >= v.h || v.left[vy] < 0) return null;
    const cx = (v.left[vy] + v.right[vy]) / 2, hw = (v.right[vy] - v.left[vy]) / 2;
    const x = Math.round(cx + hw * 0.97 * Math.sin(a - v.angle));
    const p = (vy * v.w + Math.min(v.w - 1, Math.max(0, x))) * 4;
    return p;
  };
  for (let i = 0; i < TW; i++) {
    if (i % 256 === 255) await pause();
    const a = (i / TW) * Math.PI * 2;
    const ca = Math.cos(a);
    const A = { v: back && ca < 0 ? back : base }, B = back ? { v: A.v === base ? back : base } : null;
    const seam = B && Math.abs(ca) < 0.14 ? (1 - Math.abs(ca) / 0.14) * 0.5 : 0;
    for (let j = 0; j < TH; j++) {
      const frac = j / (TH - 1);
      const q = ((TH - 1 - j) * TW + i) * 4;
      const pa = sample(A.v, a, frac);
      if (pa === null) { o[q + 3] = 255; continue; }
      let r = A.v.px[pa], g = A.v.px[pa + 1], b = A.v.px[pa + 2];
      if (seam > 0) {
        const pb = sample(B.v, a, frac);
        if (pb !== null) {
          r = r * (1 - seam) + B.v.px[pb] * seam;
          g = g * (1 - seam) + B.v.px[pb + 1] * seam;
          b = b * (1 - seam) + B.v.px[pb + 2] * seam;
        }
      }
      o[q] = r; o[q + 1] = g; o[q + 2] = b; o[q + 3] = 255;
    }
  }
  tg.putImageData(out, 0, 0);
  const tex = new CanvasTexture(tc);
  tex.colorSpace = SRGBColorSpace;
  tex.anisotropy = 8;

  const mat = new MeshPhysicalMaterial({
    map: tex,
    emissive: 0xffffff,
    emissiveMap: tex,
    emissiveIntensity: 0.62,
    color: 0xffffff,
    roughness: 0.2,
    metalness: 0,
    clearcoat: 0.8,
    clearcoatRoughness: 0.12,
    envMap,
    envMapIntensity: 0.55,
  });
  const mesh = new Mesh(new LatheGeometry(pts, 128), mat);
  mesh.position.y = -1.52;
  const holder = new Group();
  holder.add(mesh);
  holder.visible = false;
  return holder;
}

function studio(renderer) {
  const sc = new Scene();
  const dome = new Mesh(new SphereGeometry(20, 32, 16), new MeshBasicMaterial({ color: 0x24221f, side: BackSide, toneMapped: false }));
  sc.add(dome);
  const panel = (w, h, x, y, z, k, tint = 0xffffff) => {
    const m = new MeshBasicMaterial({ color: new Color(tint).multiplyScalar(k), side: DoubleSide, toneMapped: false });
    const p = new Mesh(new PlaneGeometry(w, h), m);
    p.position.set(x, y, z);
    p.lookAt(0, y * 0.3, 0);
    sc.add(p);
  };
  panel(1.6, 9, -5.2, 0.5, 3.2, 14, 0xfff3e2);
  panel(0.7, 9, 4.8, 0.5, 2.6, 8);
  panel(5, 0.7, 0, 6.5, 1.5, 3);
  panel(0.8, 8, -3.6, 0.5, -4.5, 5);
  panel(0.8, 8, 3.6, 0.5, -4.5, 5);
  panel(14, 3, 0, -6, 0, 0.35, 0xf3e7d6);
  const pm = new PMREMGenerator(renderer);
  const tex = pm.fromScene(sc, 0.015).texture;
  pm.dispose();
  return tex;
}

const ease = {
  out: (t) => 1 - Math.pow(1 - t, 3),
  in: (t) => t * t * t,
};

async function fontsReady() {
  if (!document.fonts || !document.fonts.load) return;
  const want = ['400 80px "Instrument Serif"', 'italic 400 80px "Instrument Serif"', '600 40px "Instrument Sans"', '500 40px "Instrument Sans"'];
  try { await Promise.all(want.map((f) => document.fonts.load(f, 'Château Gravières 2025'))); } catch (e) {}
}

function spaced(g, text, x, y, track) {
  const chars = [...text];
  const widths = chars.map((ch) => g.measureText(ch).width);
  const total = widths.reduce((a, b) => a + b, 0) + track * (chars.length - 1);
  let cx = x - total / 2;
  g.textAlign = 'left';
  chars.forEach((ch, k) => { g.fillText(ch, cx, y); cx += widths[k] + track; });
  g.textAlign = 'center';
  return total;
}

function fit(g, text, font, size, max) {
  let px = size;
  g.font = font.replace('#', px);
  while (px > 20 && g.measureText(text).width > max) { px -= 2; g.font = font.replace('#', px); }
  return px;
}

function drawLabel(d, logo) {
  const W = 2048, H = Math.round(W / ((LABEL_ARC * 0.4285) / LABEL_H));
  const c = document.createElement('canvas');
  c.width = W; c.height = H;
  const g = c.getContext('2d');
  const paper = g.createLinearGradient(0, 0, 0, H);
  paper.addColorStop(0, '#FCFAF4');
  paper.addColorStop(1, '#F2ECDF');
  g.fillStyle = paper;
  g.fillRect(0, 0, W, H);

  const cx = W / 2, half = W * 0.28, max = half * 2 - 120;
  g.fillStyle = '#A18B60';
  g.fillRect(0, 34, W, 7);
  g.fillRect(0, 56, W, 3);
  g.fillRect(0, H - 41, W, 7);
  g.fillRect(0, H - 59, W, 3);
  g.fillRect(cx - half, 110, 3, H - 220);
  g.fillRect(cx + half - 3, 110, 3, H - 220);

  const rows = [];
  if (logo) {
    const lh = 360;
    rows.push({ h: lh, gap: 54, draw: (y) => { const lw = lh * (logo.naturalWidth / logo.naturalHeight); g.drawImage(logo, cx - lw / 2, y, lw, lh); } });
  } else {
    rows.push({ h: 50, gap: 60, draw: (y) => { g.fillStyle = '#7A6744'; g.font = '600 48px "Instrument Sans", sans-serif'; spaced(g, 'VIGNOBLES LABUZAN', cx, y + 46, 16); } });
  }
  if (d.chateau) {
    const px = fit(g, d.chateau, '400 #px "Instrument Serif", serif', 150, max);
    rows.push({ h: px * 0.78, gap: 34, draw: (y) => { g.fillStyle = '#1F2622'; g.font = `400 ${px}px "Instrument Serif", serif`; g.fillText(d.chateau, cx, y + px * 0.78); } });
  }
  const cp = fit(g, d.cuvee, 'italic 400 #px "Instrument Serif", serif', d.chateau ? 196 : 230, max);
  rows.push({ h: cp * 0.8, gap: 64, draw: (y) => { g.fillStyle = d.accent; g.font = `italic 400 ${cp}px "Instrument Serif", serif`; g.fillText(d.cuvee, cx, y + cp * 0.8); } });
  rows.push({ h: 4, gap: 70, draw: (y) => { g.fillStyle = '#A18B60'; g.fillRect(cx - 100, y, 200, 4); } });
  let ap = 60;
  const app = d.appellation.toUpperCase();
  g.font = `600 ${ap}px "Instrument Sans", sans-serif`;
  while (ap > 24 && spacedWidth(g, app, ap * 0.32) > max) { ap -= 2; g.font = `600 ${ap}px "Instrument Sans", sans-serif`; }
  rows.push({ h: ap * 0.74, gap: 60, draw: (y) => { g.fillStyle = '#1F2622'; g.font = `600 ${ap}px "Instrument Sans", sans-serif`; spaced(g, app, cx, y + ap * 0.74, ap * 0.32); } });
  if (d.vintage) rows.push({ h: 170 * 0.72, gap: 0, draw: (y) => { g.fillStyle = '#1F2622'; g.font = '400 170px "Instrument Serif", serif'; g.fillText(d.vintage, cx, y + 170 * 0.72); } });
  rows[rows.length - 1].gap = 0;

  const total = rows.reduce((a, r) => a + r.h + r.gap, 0);
  let y = Math.max(110, (H - total) / 2);
  g.textAlign = 'center';
  g.textBaseline = 'alphabetic';
  rows.forEach((r) => { r.draw(y); y += r.h + r.gap; });

  const tex = new CanvasTexture(c);
  tex.colorSpace = SRGBColorSpace;
  tex.anisotropy = 16;
  return tex;
}

function spacedWidth(g, text, track) {
  const chars = [...text];
  return chars.reduce((a, ch) => a + g.measureText(ch).width, 0) + track * (chars.length - 1);
}

function buildBottle(d, envMap, loader, logo) {
  const group = new Group();
  const white = d.color === 'blanc';
  const glass = white
    ? new MeshPhysicalMaterial({
      color: 0xf4f6ea, roughness: 0.03, metalness: 0, ior: 1.52, transmission: 1, thickness: 0.12,
      attenuationColor: new Color(0xd9e4b8), attenuationDistance: 1.4, specularIntensity: 1,
      envMap, envMapIntensity: 1.25, transparent: true, depthWrite: false,
    })
    : new MeshPhysicalMaterial({
      color: 0x0a1810, roughness: 0.035, metalness: 0, ior: 1.52, transmission: 0.07, thickness: 0.6,
      attenuationColor: new Color(0x1d4a26), attenuationDistance: 0.35, specularIntensity: 1,
      envMap, envMapIntensity: 1.35,
    });
  if (white) {
    const inner = BODY.filter(([, y]) => y <= 2.32).map(([x, y]) => new Vector2(Math.max(0, x - 0.022), Math.max(0.02, y)));
    inner.push(new Vector2(0, 2.32));
    const wine = new Mesh(new LatheGeometry(inner, 96), new MeshPhysicalMaterial({
      color: 0xe9d897, roughness: 0.12, metalness: 0, emissive: 0x4a3a12, emissiveIntensity: 0.25,
      sheen: 0.4, sheenColor: new Color(0xffe7a0), envMap, envMapIntensity: 0.7,
    }));
    group.add(wine);
  }
  const body = new Mesh(new LatheGeometry(BODY.map(([x, y]) => new Vector2(x, y)), 128), glass);
  body.renderOrder = 2;
  group.add(body);

  const cap = new Mesh(
    new LatheGeometry(CAPSULE.map(([x, y]) => new Vector2(x, y)), 64),
    new MeshPhysicalMaterial({ color: d.capsule, metalness: 0.35, roughness: 0.38, clearcoat: 0.4, clearcoatRoughness: 0.3, envMap, envMapIntensity: 0.9 })
  );
  group.add(cap);

  const labelMat = new MeshStandardMaterial({ roughness: 0.7, metalness: 0, envMap, envMapIntensity: 0.2, emissive: 0xffffff, emissiveIntensity: 0.36, toneMapped: false });
  if (d.label) {
    loader.load(d.label, (t) => { t.colorSpace = SRGBColorSpace; t.anisotropy = 16; labelMat.map = t; labelMat.emissiveMap = t; labelMat.needsUpdate = true; });
  } else {
    labelMat.map = drawLabel(d, logo);
    labelMat.emissiveMap = labelMat.map;
  }
  const label = new Mesh(new CylinderGeometry(0.4285, 0.4285, LABEL_H, 96, 1, true, -LABEL_ARC / 2, LABEL_ARC), labelMat);
  label.position.y = LABEL_Y;
  group.add(label);

  group.position.y = -1.52;
  const holder = new Group();
  holder.add(group);
  holder.visible = false;
  return holder;
}

async function init() {
  if (!stage || calm || !webglOk()) { done(false); return; }
  await idle();
  await fontsReady();

  const slides = [...root.querySelectorAll('.hs-slide')];
  const data = slides.map((s) => JSON.parse(s.getAttribute('data-bottle') || '{}'));

  const renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  let dpr = Math.min(window.devicePixelRatio || 1, 1.5);
  renderer.setPixelRatio(dpr);
  if ('transmissionResolutionScale' in renderer) renderer.transmissionResolutionScale = 0.5;
  renderer.outputColorSpace = SRGBColorSpace;
  renderer.toneMapping = ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.05;
  const canvas = renderer.domElement;
  canvas.className = 'hs-canvas';
  canvas.setAttribute('aria-hidden', 'true');
  stage.prepend(canvas);

  const scene = new Scene();
  const env = studio(renderer);

  const key = new DirectionalLight(0xfff4e2, 1.1);
  key.position.set(-3, 4, 5);
  scene.add(key);
  const rim = new DirectionalLight(0xffffff, 0.8);
  rim.position.set(4, 2, -3);
  scene.add(rim);
  scene.add(new AmbientLight(0xffffff, 0.2));

  const camera = new PerspectiveCamera(26, 1, 0.1, 100);
  camera.position.set(0, 0.15, 8.2);
  camera.lookAt(0, 0, 0);

  const loader = new TextureLoader();
  let logo = null;
  const logoUrl = data.find((d) => d.logo);
  if (logoUrl) { try { logo = await loadImage(logoUrl.logo); } catch (e) { logo = null; } }
  const bottles = await Promise.all(data.map(async (d) => {
    let b = null;
    if (d.photos && d.photos.length) { try { b = await photoBottle(d, env); } catch (e) { b = null; } }
    if (!b) b = buildBottle(d, env, loader, logo);
    scene.add(b);
    return b;
  }));

  bottles.forEach((b) => { b.visible = true; });
  if (renderer.compileAsync) { try { await renderer.compileAsync(scene, camera); } catch (e) {} }
  bottles.forEach((b) => { b.visible = false; });
  let cur = Math.max(0, slides.findIndex((s) => s.classList.contains('on')));
  bottles[cur].visible = true;
  const anims = new Map();
  const since = bottles.map(() => performance.now() / 1000);
  let pointer = 0, pointerT = 0;


  root.addEventListener('hs:change', (e) => {
    const { from, to, dir } = e.detail;
    const s = dir === 'prev' ? -1 : 1;
    anims.set(from, { t0: performance.now(), dur: 850, type: 'out', s });
    anims.set(to, { t0: performance.now(), dur: 1200, type: 'in', s });
    since[to] = performance.now() / 1000 + 1.2;
    bottles[to].visible = true;
    cur = to;
  });

  stage.addEventListener('pointermove', (e) => {
    const r = stage.getBoundingClientRect();
    pointerT = ((e.clientX - r.left) / r.width - 0.5) * 2;
  });
  stage.addEventListener('pointerleave', () => { pointerT = 0; });

  const resize = () => {
    const w = stage.clientWidth, h = stage.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    camera.position.z = w / h < 0.75 ? 9.4 : 8.2;
    camera.updateProjectionMatrix();
  };
  resize();
  new ResizeObserver(resize).observe(stage);

  let visible = true, raf = 0, last = performance.now(), shown = false;
  let slow = 0, frames = 0, skip = false, tick = 0;
  const frame = (now) => {
    raf = 0;
    if (skip && !anims.size && (tick++ & 1)) { if (visible && !document.hidden) raf = requestAnimationFrame(frame); return; }
    const dt = Math.min((now - last) / 1000, 0.05);
    last = now;
    const t = now / 1000;
    pointer += (pointerT - pointer) * Math.min(1, dt * 4);

    bottles.forEach((b, i) => {
      if (!b.visible) return;
      const life = Math.max(0, t - since[i]);
      const sway = Math.sin(life * 0.55) * 0.2 * Math.min(1, life / 1.5);
      let x = 0, ry = sway + (i === cur ? pointer * 0.3 : 0), rz = Math.sin(t * 0.9 + i) * 0.035, sc = 1, y = Math.sin(t * 1.05 + i) * 0.09;
      const a = anims.get(i);
      if (a) {
        const k = Math.min(1, (now - a.t0) / a.dur);
        if (a.type === 'out') {
          const e2 = ease.in(k);
          x = a.s * 3.4 * e2;
          ry += a.s * Math.PI * 2.2 * e2;
          rz += a.s * -0.42 * e2;
          sc = 1 - 0.18 * e2;
          if (k >= 1) { b.visible = false; anims.delete(i); }
        } else {
          const e2 = 1 - ease.out(k);
          x = -a.s * 3.4 * e2;
          ry += -a.s * Math.PI * 2.4 * e2;
          rz += a.s * 0.42 * e2;
          sc = 1 - 0.18 * e2;
          if (k >= 1) anims.delete(i);
        }
      }
      b.position.set(x, y, 0);
      b.rotation.set(0, ry, rz);
      b.scale.setScalar(sc);
    });
    const r0 = performance.now();
    renderer.render(scene, camera);
    if (frames < 90) {
      frames++;
      if (dt > 0.024 || performance.now() - r0 > 14) slow++;
      if (frames === 45 && slow > 22) { dpr = 1; renderer.setPixelRatio(dpr); resize(); slow = 0; }
      if (frames === 90 && slow > 22) skip = true;
    }
    if (!shown) { shown = true; requestAnimationFrame(() => done(true)); }
    if (visible && !document.hidden) raf = requestAnimationFrame(frame);
  };
  const play = () => { if (!raf && visible && !document.hidden) { last = performance.now(); raf = requestAnimationFrame(frame); } };
  new IntersectionObserver((es) => { visible = es[0].isIntersecting; play(); }, { rootMargin: '80px' }).observe(stage);
  document.addEventListener('visibilitychange', play);
  play();
}

init().catch(() => { done(false); });
