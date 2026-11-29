import {
  WebGLRenderer, Scene, PerspectiveCamera, LatheGeometry, CylinderGeometry, Vector2, Mesh, Group,
  MeshPhysicalMaterial, MeshStandardMaterial, CanvasTexture, TextureLoader, PMREMGenerator,
  SRGBColorSpace, ACESFilmicToneMapping, DirectionalLight, AmbientLight,
} from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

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
const LABEL_ARC = Math.PI * 1.15;
const LABEL_H = 0.9;
const LABEL_Y = 0.98;

const VIEWS = { face: 0, gauche: -Math.PI / 2, droite: Math.PI / 2, dos: Math.PI, profil: (239 * Math.PI) / 180 };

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
  const w = im.naturalWidth, h = im.naturalHeight;
  const c = document.createElement('canvas');
  c.width = w; c.height = h;
  const g = c.getContext('2d', { willReadFrequently: true });
  g.drawImage(im, 0, 0);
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
  return { w, h, px, left, right, top, bottom };
}

async function photoBottle(d, envMap) {
  const names = Object.keys(d.photos).filter((k) => k in VIEWS);
  if (!names.includes('face') || !names.includes('dos')) return null;
  const imgs = await Promise.all(names.map((k) => loadImage(d.photos[k])));
  const views = imgs.map((im, i) => ({ ...readView(im), angle: VIEWS[names[i]] }));
  const base = views[names.indexOf('face')];
  const H = base.bottom - base.top + 1;
  const scale = 3.05 / H;

  const step = 2;
  const pts = [new Vector2(0, 0)];
  for (let k = 0; k <= H - 1; k += step) {
    const y = base.bottom - k;
    const hw = base.left[y] < 0 ? 0 : (base.right[y] - base.left[y]) / 2;
    pts.push(new Vector2(Math.max(hw * scale, 0.001), k * scale));
  }
  pts.push(new Vector2(0, (H - 1) * scale));

  const TW = 2048, TH = pts.length;
  const tc = document.createElement('canvas');
  tc.width = TW; tc.height = TH;
  const tg = tc.getContext('2d');
  const out = tg.createImageData(TW, TH);
  const o = out.data;
  for (let j = 0; j < TH; j++) {
    const frac = Math.min(1, Math.max(0, (pts[j].y) / ((H - 1) * scale)));
    const ty = TH - 1 - j;
    for (let i = 0; i < TW; i++) {
      const a = (i / TW) * Math.PI * 2;
      let R = 0, G = 0, B = 0, W = 0, best = null, bestC = -2;
      for (const v of views) {
        const rel = a - v.angle;
        const cs = Math.cos(rel);
        const vy = Math.round(v.bottom - frac * (v.bottom - v.top));
        if (vy < 0 || vy >= v.h || v.left[vy] < 0) continue;
        const cx = (v.left[vy] + v.right[vy]) / 2, hw = (v.right[vy] - v.left[vy]) / 2;
        const x = Math.round(cx + hw * 0.97 * Math.sin(rel));
        const p = (vy * v.w + Math.min(v.w - 1, Math.max(0, x))) * 4;
        if (cs > bestC) { bestC = cs; best = p; best = [v, p]; }
        if (cs <= 0.25) continue;
        const wt = Math.pow(cs, 4);
        R += v.px[p] * wt; G += v.px[p + 1] * wt; B += v.px[p + 2] * wt; W += wt;
      }
      const q = (ty * TW + i) * 4;
      if (W > 0) { o[q] = R / W; o[q + 1] = G / W; o[q + 2] = B / W; }
      else if (best) { const [v, p] = best; o[q] = v.px[p]; o[q + 1] = v.px[p + 1]; o[q + 2] = v.px[p + 2]; }
      o[q + 3] = 255;
    }
  }
  tg.putImageData(out, 0, 0);
  let lo = Infinity, hi = -Infinity;
  for (let j = Math.round(TH * 0.22); j <= Math.round(TH * 0.42); j += 2) {
    const ty = TH - 1 - j;
    for (let i = 0; i < TW; i += 2) {
      let a = (i / TW) * Math.PI * 2;
      if (a > Math.PI) a -= Math.PI * 2;
      if (Math.abs(a) > Math.PI * 0.62) continue;
      const q = (ty * TW + i) * 4;
      if (o[q] + o[q + 1] + o[q + 2] > 540) { if (a < lo) lo = a; if (a > hi) hi = a; }
    }
  }
  const labelAngle = Number.isFinite(lo) ? (lo + hi) / 2 : 0;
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
  const mesh = new Mesh(new LatheGeometry(pts, 160), mat);
  mesh.position.y = -1.52;
  mesh.rotation.y = -labelAngle;
  const holder = new Group();
  holder.add(mesh);
  holder.visible = false;
  return holder;
}

const ease = {
  out: (t) => 1 - Math.pow(1 - t, 3),
  in: (t) => t * t * t,
};

function drawLabel(d) {
  const W = 1536, H = 840;
  const c = document.createElement('canvas');
  c.width = W; c.height = H;
  const g = c.getContext('2d');
  g.fillStyle = '#FBF8F1';
  g.fillRect(0, 0, W, H);
  g.strokeStyle = '#A18B60';
  g.lineWidth = 4;
  g.strokeRect(W * 0.2, 40, W * 0.6, H - 80);
  g.lineWidth = 1.5;
  g.strokeRect(W * 0.2 + 14, 54, W * 0.6 - 28, H - 108);
  g.textAlign = 'center';
  g.fillStyle = '#7A6744';
  g.font = '600 32px "Instrument Sans", sans-serif';
  g.letterSpacing = '10px';
  g.fillText('VIGNOBLES LABUZAN', W / 2, 150);
  g.letterSpacing = '0px';
  if (d.chateau) {
    g.fillStyle = '#1F2622';
    g.font = '400 78px "Instrument Serif", serif';
    g.fillText(d.chateau, W / 2, 285);
  }
  g.fillStyle = d.accent;
  g.font = `italic 400 ${d.cuvee.length > 14 ? 86 : 104}px "Instrument Serif", serif`;
  g.fillText(d.cuvee, W / 2, d.chateau ? 405 : 360);
  g.fillStyle = '#1F2622';
  g.font = '600 32px "Instrument Sans", sans-serif';
  g.letterSpacing = '14px';
  g.fillText(d.appellation.toUpperCase(), W / 2, 530);
  g.letterSpacing = '0px';
  g.font = '400 84px "Instrument Serif", serif';
  g.fillText(d.vintage, W / 2, 660);
  g.fillStyle = '#A18B60';
  g.fillRect(W / 2 - 60, 560, 120, 2);
  const tex = new CanvasTexture(c);
  tex.colorSpace = SRGBColorSpace;
  tex.anisotropy = 8;
  return tex;
}

function buildBottle(d, envMap, loader) {
  const group = new Group();
  const white = d.color === 'blanc';
  const glass = new MeshPhysicalMaterial({
    color: d.glass,
    roughness: white ? 0.08 : 0.04,
    metalness: 0,
    clearcoat: 1,
    clearcoatRoughness: 0.03,
    envMap,
    envMapIntensity: white ? 1.1 : 1.8,
    transmission: white ? 0.3 : 0,
    thickness: white ? 0.9 : 0,
    attenuationColor: white ? 0xa8902f : 0xffffff,
    attenuationDistance: white ? 0.9 : Infinity,
    ior: 1.5,
  });
  const body = new Mesh(new LatheGeometry(BODY.map(([x, y]) => new Vector2(x, y)), 96), glass);
  group.add(body);

  const cap = new Mesh(
    new LatheGeometry(CAPSULE.map(([x, y]) => new Vector2(x, y)), 64),
    new MeshStandardMaterial({ color: d.capsule, metalness: 0.55, roughness: 0.32, envMap, envMapIntensity: 1 })
  );
  group.add(cap);

  const labelMat = new MeshStandardMaterial({ roughness: 0.62, metalness: 0, envMap, envMapIntensity: 0.25, toneMapped: false });
  if (d.label) {
    loader.load(d.label, (t) => { t.colorSpace = SRGBColorSpace; t.anisotropy = 8; labelMat.map = t; labelMat.needsUpdate = true; });
  } else {
    labelMat.map = drawLabel(d);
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
  if (!stage || calm || !webglOk()) return;
  if (document.fonts && document.fonts.ready) { try { await document.fonts.ready; } catch (e) {} }

  const slides = [...root.querySelectorAll('.hs-slide')];
  const data = slides.map((s) => JSON.parse(s.getAttribute('data-bottle') || '{}'));

  const renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.outputColorSpace = SRGBColorSpace;
  renderer.toneMapping = ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.05;
  const canvas = renderer.domElement;
  canvas.className = 'hs-canvas';
  canvas.setAttribute('aria-hidden', 'true');
  stage.prepend(canvas);

  const scene = new Scene();
  const pmrem = new PMREMGenerator(renderer);
  const env = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
  pmrem.dispose();

  const key = new DirectionalLight(0xfff4e2, 2.2);
  key.position.set(-3, 4, 5);
  scene.add(key);
  const rim = new DirectionalLight(0xffffff, 1.6);
  rim.position.set(4, 2, -3);
  scene.add(rim);
  scene.add(new AmbientLight(0xffffff, 0.35));

  const camera = new PerspectiveCamera(26, 1, 0.1, 100);
  camera.position.set(0, 0.15, 8.2);
  camera.lookAt(0, 0, 0);

  const loader = new TextureLoader();
  const bottles = await Promise.all(data.map(async (d) => {
    let b = null;
    if (d.photos) { try { b = await photoBottle(d, env); } catch (e) { b = null; } }
    if (!b) b = buildBottle(d, env, loader);
    scene.add(b);
    return b;
  }));

  let cur = 0;
  bottles[0].visible = true;
  const anims = new Map();
  const since = bottles.map(() => performance.now() / 1000);
  let pointer = 0, pointerT = 0;

  root.classList.add('hs-3d');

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

  let visible = true, raf = 0, last = performance.now();
  const frame = (now) => {
    raf = 0;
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
    renderer.render(scene, camera);
    if (visible && !document.hidden) raf = requestAnimationFrame(frame);
  };
  const play = () => { if (!raf && visible && !document.hidden) { last = performance.now(); raf = requestAnimationFrame(frame); } };
  new IntersectionObserver((es) => { visible = es[0].isIntersecting; play(); }, { rootMargin: '80px' }).observe(stage);
  document.addEventListener('visibilitychange', play);
  play();
}

init().catch(() => { root && root.classList.remove('hs-3d'); });
