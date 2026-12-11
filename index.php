<?php
declare(strict_types=1);
// Aurora Engine — Web Edition | GPL-3.0-or-later
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html data-bs-theme="dark" lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>
   Aurora Engine | Observatory
  </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
   

:root {
    color-scheme:dark;
    --bs-body-bg:#080d18;
    --bs-body-color:#dbe5f4;
    --bs-border-color:#263348;
    --bs-primary:#8bbfff
}
body {
    font-family:system-ui,sans-serif;
    background:radial-gradient(ellipse at top,#17243b,#080d18 65%);
    min-height:100vh
}
 .panel {
    background:#101827;
    border:1px solid #263348;
    border-radius:16px;
    padding:1.15rem
}
 .eyebrow {
    font-size:.72rem;
    letter-spacing:.18em;
    color:#9eb4cf;
    text-transform:uppercase
}
 .metric {
    font:500 1.65rem ui-monospace,monospace;
    color:#c5ddff
}
 canvas {
    display:block;
    width:100%;
    border-radius:12px;
    background:#050914
}
 #world {
    aspect-ratio: 2 / 1;
    cursor:crosshair
}
 label {
    font-size:.85rem;
    color:#bac9dc
}
 output {
    float:right;
    color:#b9d7ff;
    font-family:monospace
}
 .form-range {
    accent-color:#91baff
}
 .muted {
    color:#91a5bf
}
 .btn-outline-light {
    --bs-btn-border-color:#40516b
}
 .dot {
    display:inline-block;
    width:8px;
    height:8px;
    background:#8ce5b5;
    border-radius:50%;
    box-shadow:0 0 12px #8ce5b5
}
 .table {
    --bs-table-bg:transparent;
    font-size:.8rem
}
 
.observation aside, .observation #metrics, .observation section > .panel:not(:first-child), .observation section > .row:not(:first-child)  {
     display: none;
     
}

.observation section  {
     width: 100%;
     
}

.observation #world  {
     max-height: 82vh;
     object-fit: contain;
     
}

#world:fullscreen  {
     object-fit: contain;
     background: #050914;
     
}


  </style>
 </head>
 <body>
  <main class="container-fluid px-3 px-lg-4 py-4" style="max-width:1800px">
   <header class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
     <div class="eyebrow">
      Computational ecology / nocturnal systems
     </div>
     <h1 class="display-6 fw-light mb-1">
      Aurora Engine
      <span class="fs-5 muted">
       / Web Edition
      </span>
     </h1>
     <div class="muted">
      An observatory for emergent light and collective motion.
     </div>
    </div>
    <div class="eyebrow">
     <span class="dot me-2">
     </span>
     <span id="status">
      Simulation online
     </span>
    </div>
   </header>
   <div class="row g-3">
    <section class="col-xl-9">
     <div class="panel">
      <div class="d-flex justify-content-between align-items-center mb-3">
       <div>
        <div class="eyebrow">
         Live habitat
        </div>
        <strong id="habitat">
         Grove / Moon
        </strong>
       </div>
       <button class="btn btn-sm btn-outline-light" id="fullscreen">
        Fullscreen
       </button>
       <button class="btn btn-sm btn-outline-light ms-2" id="observe">
        Observation mode
       </button>
      </div>
      <canvas aria-label="Animated firefly habitat" height="600" id="world" width="1200">
      </canvas>
      <div class="d-flex flex-wrap gap-2 mt-3">
       <button class="btn btn-outline-light" id="pause">
        Pause
       </button>
       <button class="btn btn-outline-light" id="reset">
        Reset
       </button>
       <button class="btn btn-outline-light" id="png">
        PNG snapshot
       </button>
       <button class="btn btn-outline-light" id="json">
        JSON state
       </button>
       <button class="btn btn-outline-light" id="csv">
        CSV timeline
       </button>
      </div>
     </div>
     <div class="row g-3 mt-0" id="metrics">
     </div>
     <div class="panel mt-3">
      <div class="eyebrow mb-2">
       Temporal telemetry / coherence and mean glow
      </div>
      <canvas height="150" id="chart" width="900">
      </canvas>
      <small class="muted">
       Blue: phase coherence · Green: mean glow · Last 120 seconds
      </small>
     </div>
     <div class="row g-3 mt-0">
      <div class="col-md-6">
       <div class="panel">
        <div class="eyebrow mb-2">
         Spatial density / population map
        </div>
        <canvas height="240" id="density" width="480">
        </canvas>
       </div>
      </div>
      <div class="col-md-6">
       <div class="panel">
        <div class="eyebrow mb-2">
         Phase space / oscillator distribution
        </div>
        <canvas height="240" id="phase" width="480">
        </canvas>
       </div>
      </div>
     </div>
    </section>
    <aside class="col-xl-3">
     <div class="panel">
      <h2 class="h5">
       Environment
      </h2>
      <label for="scene">
       Habitat
      </label>
      <select class="form-select mb-3" id="scene">
       <option>
        grove
       </option>
       <option>
        river
       </option>
       <option>
        canopy
       </option>
       <option>
        meadow
       </option>
      </select>
      <label for="palette">
       Spectrum
      </label>
      <select class="form-select mb-3" id="palette">
       <option>
        moon
       </option>
       <option>
        forest
       </option>
       <option>
        amber
       </option>
       <option>
        mixed
       </option>
      </select>
      <div id="controls">
      </div>
      <div class="mb-3">
       <label>
        <input class="form-check-input me-2" id="flow" type="checkbox"/>
        Flow vectors
       </label>
       <br/>
       <label>
        <input checked="" class="form-check-input me-2" id="mist" type="checkbox"/>
        Atmospheric mist
       </label>
      </div>
      <label for="seed">
       Deterministic seed
      </label>
      <input class="form-control" id="seed" max="4294967295" min="0" type="number" value="20261211"/>
      <small class="muted">
       Reset to apply seed or population.
      </small>
     </div>
     <div class="panel mt-3">
      <h2 class="h5">
       Colony analysis
      </h2>
      <table class="table mb-0">
       <thead>
        <tr>
         <th>
          Group
         </th>
         <th>
          Count
         </th>
         <th>
          Sync
         </th>
        </tr>
       </thead>
       <tbody id="colonies">
       </tbody>
      </table>
     </div>
    </aside>
   </div>
   <footer class="eyebrow mt-4">
    Aurora Engine · Browser simulation · GPL-3.0-or-later
   </footer>
  </main>
  <script>
   
'use strict';
const $ = id => document.getElementById(id);
const canvas = $('world'), ctx = canvas.getContext('2d');
const W = 200, H = 100, S = 6, TAU = 2 * Math.PI;
const trail = document.createElement('canvas');
trail.width = canvas.width;
trail.height = canvas.height;
const light = trail.getContext('2d');
const background = document.createElement('canvas');
background.width = canvas.width;
background.height = canvas.height;
const bg = background.getContext('2d');
const settings = [['population', 'Population', 50, 1500, 10, 350], ['wind', 'Wind', -3, 3, .1, .7], ['trails', 'Persistence', .5, .99, .01, .9], ['bloom', 'Bloom', 0, 3, .1, 1.2], ['speed', 'Motion speed', .1, 3, .1, 1]];
for (const [id, label, min, max, step, value] of settings) {
    $('controls').insertAdjacentHTML('beforeend', `<div class="mb-3"><label class="w-100" for="${id}">${label}<output id="${id}Value">${value}</output></label><input class="form-range" type="range" id="${id}" min="${min}" max="${max}" step="${step}" value="${value}"></div>`);
    $(id).addEventListener('input', () => $(id + 'Value').textContent = $(id).value);
}
const palettes = { moon: ['79,217,255', '122,135,255', '194,166,255', '107,255,204'], forest: ['140,255,48', '51,217,128', '250,204,66', '107,255,189'], amber: ['255,184,48', '255,99,31', '230,230,94', '153,209,64'], mixed: ['133,255,102', '245,217,87', '82,224,255', '224,128,255'] };
let particles = [], history = [], time = 0, frame = 0, paused = false, seed = 0, metrics = {}, lastSample = 0;
function random() { seed = (seed + 0x6D2B79F5) | 0; let t = seed; t = Math.imul(t ^ t >>> 15, t | 1); t ^= t + Math.imul(t ^ t >>> 7, t | 61); return ((t ^ t >>> 14) >>> 0) / 4294967296; }
const wrap = (v, m) => ((v % m) + m) % m;
function config() { return { scene: $('scene').value, palette: $('palette').value, population: +$('population').value, wind: +$('wind').value, trails: +$('trails').value, bloom: +$('bloom').value, speed: +$('speed').value, seed: (+$('seed').value) >>> 0 }; }
function landscape(c) { const image = bg.createImageData(canvas.width, canvas.height); for (let y = 0; y < canvas.height; y++)
    for (let x = 0; x < canvas.width; x++) {
        const u = x / canvas.width, v = y / canvas.height, mist = .5 + .5 * Math.sin(u * 11 + Math.sin(v * 8) * 2), sky = .008 + .025 * (1 - v) + .012 * mist;
        let r = sky * .28, g = sky * .65, b = sky * 1.5;
        let horizon = .76 + .06 * Math.sin(u * 17) + .025 * Math.sin(u * 39);
        if (c.scene === 'river') {
            horizon = .48 + .13 * Math.sin(u * 8);
            if (v > horizon) {
                r = .006;
                g = .025 + .018 * mist;
                b = .045 + .02 * mist;
            }
        }
        else if (v > horizon) {
            r = .006;
            g = .023;
            b = .012;
        }
        if (['grove', 'canopy'].includes(c.scene) && Math.abs(Math.sin(u * 39 + Math.sin(v * 3) * .25)) < .045 && v > .12) {
            r *= .25;
            g *= .25;
            b *= .25;
        }
        const moon = Math.exp(-180 * ((u - .78) ** 2 * 4 + (v - .16) ** 2));
        const i = (y * canvas.width + x) * 4;
        image.data[i] = 255 * (1 - Math.exp(-1.8 * (r + .12 * moon)));
        image.data[i + 1] = 255 * (1 - Math.exp(-1.8 * (g + .19 * moon)));
        image.data[i + 2] = 255 * (1 - Math.exp(-1.8 * (b + .3 * moon)));
        image.data[i + 3] = 255;
    } bg.putImageData(image, 0, 0); }
function reset() { const c = config(); seed = c.seed; time = frame = lastSample = 0; history = []; particles = []; for (let i = 0; i < c.population; i++) {
    let x = random() * W, y = random() * H;
    if (c.scene === 'grove') {
        x = W * (.12 + .76 * random());
        y = H * (.25 + .68 * random());
    }
    if (c.scene === 'river')
        y = H * (.48 + .17 * Math.sin(x / W * 8)) + (random() - .5) * H * .3;
    if (c.scene === 'canopy')
        y = H * (.08 + .55 * random());
    particles.push({ x, y, vx: (random() - .5) * .6, vy: (random() - .5) * .3, phase: random() * TAU, rate: .6 + random() * 1.5, energy: .6 + random() * .4, species: i % 4, group: i % 7, glow: 0 });
} light.clearRect(0, 0, trail.width, trail.height); landscape(c); drawSky(); metrics = { active: 0, coherence: 0, glow: 0 }; render(c); telemetry(); }
function step(dt, c) { time += dt; frame++; const previous = particles.map(p => ({ x: p.x, y: p.y, phase: p.phase })); const grid = new Map(), cell = 8, cols = Math.ceil(W / cell); for (let i = 0; i < previous.length; i++) {
    const p = previous[i], key = Math.floor(p.y / cell) * cols + Math.floor(p.x / cell);
    if (!grid.has(key))
        grid.set(key, []);
    grid.get(key).push(i);
} let sx = 0, sy = 0, mean = 0, active = 0; for (let i = 0; i < particles.length; i++) {
    const p = particles[i], old = previous[i], nx = p.x / W, ny = p.y / H;
    const a = Math.sin(nx * 10 + Math.cos(ny * 7 + time * .19) * 1.7 + time * .3) + Math.cos(ny * 9 - nx * 4 - time * .23);
    let tx = Math.cos(a) * .17 + Math.sin(time * .11 + p.group * .9) * c.wind * .13, ty = Math.sin(a) * .13;
    if (c.scene === 'river') {
        tx += .1;
        ty += (H * .5 + .17 * H * Math.sin(nx * 8) - p.y) * .003;
    }
    if (c.scene === 'canopy')
        ty += (H * .35 - p.y) * .002;
    if (c.scene === 'grove') {
        tx += (W * .5 - p.x) * .0009;
        ty += (H * .55 - p.y) * .0009;
    }
    const k = 1 - Math.exp(-1.35 * dt);
    p.vx += (tx - p.vx) * k;
    p.vy += (ty - p.vy) * k;
    p.x = wrap(p.x + p.vx * dt * 30 * c.speed, W);
    p.y = wrap(p.y + p.vy * dt * 30 * c.speed, H);
    let near = 0, count = 0;
    for (let gy = Math.max(0, Math.floor((old.y - 8) / cell)); gy <= Math.min(Math.ceil(H / cell) - 1, Math.floor((old.y + 8) / cell)); gy++)
        for (let gx = Math.max(0, Math.floor((old.x - 8) / cell)); gx <= Math.min(cols - 1, Math.floor((old.x + 8) / cell)); gx++)
            for (const j of grid.get(gy * cols + gx) || []) {
                const q = previous[j];
                if (j !== i && Math.hypot(q.x - old.x, q.y - old.y) <= 8) {
                    near += Math.sin(q.phase - old.phase);
                    count++;
                }
            }
    p.phase = wrap(p.phase + dt * (p.rate + .04 * (count ? near / count : 0)), TAU);
    p.glow = Math.max(0, Math.sin(p.phase)) ** 5 * p.energy * (.6 + .4 * Math.sin(time * 2.3 + i * .7));
    mean += p.glow;
    sx += Math.cos(p.phase);
    sy += Math.sin(p.phase);
    if (p.glow > .16)
        active++;
} metrics = { active, coherence: Math.hypot(sx, sy) / particles.length, glow: mean / particles.length }; }
function paint(dt, c) { light.globalCompositeOperation = 'destination-out'; light.fillStyle = `rgba(0,0,0,${1 - Math.pow(c.trails, dt * 30)})`; light.fillRect(0, 0, trail.width, trail.height); light.globalCompositeOperation = 'lighter'; for (const p of particles) {
    if (p.glow < .002)
        continue;
    const x = p.x * S, y = p.y * S, r = (2.2 + c.bloom * 2.8) * S, col = palettes[c.palette][p.species];
    const g = light.createRadialGradient(x, y, 0, x, y, r);
    g.addColorStop(0, `rgba(${col},${p.glow * .9})`);
    g.addColorStop(.15, `rgba(${col},${p.glow * .35})`);
    g.addColorStop(.45, `rgba(${col},${p.glow * .07})`);
    g.addColorStop(1, `rgba(${col},0)`);
    light.fillStyle = g;
    light.fillRect(x - r, y - r, r * 2, r * 2);
    light.fillStyle = `rgba(235,249,255,${p.glow * .8})`;
    light.beginPath();
    light.arc(x, y, 1.5 + p.glow * 2, 0, TAU);
    light.fill();
} }
function render(c) { ctx.globalCompositeOperation = 'source-over'; ctx.drawImage(background, 0, 0); ctx.globalCompositeOperation = 'lighter'; ctx.drawImage(trail, 0, 0); ctx.globalCompositeOperation = 'source-over'; drawAtmosphere(c); if ($('flow').checked)
    drawFlow(c); $('habitat').textContent = c.scene + ' / ' + c.palette; }
function telemetry() { drawDiagnostics(); const values = [['Population', particles.length], ['Active lights', metrics.active], ['Coherence', metrics.coherence.toFixed(3)], ['Mean glow', metrics.glow.toFixed(3)], ['Simulation', time.toFixed(1) + ' s'], ['Steps', frame]]; $('metrics').innerHTML = values.map(([k, v]) => `<div class="col-6 col-md-4 col-xxl-2"><div class="panel"><div class="eyebrow">${k}</div><div class="metric">${v}</div></div></div>`).join(''); const groups = Array.from({ length: 7 }, () => ({ n: 0, x: 0, y: 0 })); for (const p of particles) {
    const g = groups[p.group];
    g.n++;
    g.x += Math.cos(p.phase);
    g.y += Math.sin(p.phase);
} $('colonies').innerHTML = groups.map((g, i) => `<tr><td>0${i + 1}</td><td>${g.n}</td><td>${(g.n ? Math.hypot(g.x, g.y) / g.n : 0).toFixed(3)}</td></tr>`).join(''); const chart = $('chart'), g = chart.getContext('2d'); g.clearRect(0, 0, chart.width, chart.height); g.strokeStyle = '#263348'; for (let i = 1; i < 4; i++) {
    g.beginPath();
    g.moveTo(0, i * chart.height / 4);
    g.lineTo(chart.width, i * chart.height / 4);
    g.stroke();
} for (const [key, color] of [['coherence', '#91baff'], ['glow', '#8ce5b5']]) {
    g.strokeStyle = color;
    g.lineWidth = 2;
    g.beginPath();
    history.forEach((s, i) => { const x = i * chart.width / 119, y = (1 - s[key]) * chart.height; i ? g.lineTo(x, y) : g.moveTo(x, y); });
    g.stroke();
} }
function download(name, data, type) { const url = URL.createObjectURL(new Blob([data], { type })); const a = document.createElement('a'); a.href = url; a.download = name; a.click(); setTimeout(() => URL.revokeObjectURL(url), 1000); }
$('reset').onclick = reset;
$('scene').onchange = reset;
$('pause').onclick = () => { paused = !paused; $('pause').textContent = paused ? 'Resume' : 'Pause'; $('status').textContent = paused ? 'Simulation paused' : 'Simulation online'; };
$('fullscreen').onclick = () => { if (document.fullscreenElement)
    document.exitFullscreen();
else
    canvas.requestFullscreen().catch(() => { }); };
$('png').onclick = () => { const a = document.createElement('a'); a.href = canvas.toDataURL('image/png'); a.download = 'aurora.png'; a.click(); };
$('json').onclick = () => download('aurora-state.json', JSON.stringify({ config: { ...config(), population: particles.length }, time, frame, metrics, particles, history }, null, 2), 'application/json');
$('csv').onclick = () => download('aurora-timeline.csv', 'time,frame,active,coherence,glow\n' + history.map(s => [s.time, s.frame, s.active, s.coherence, s.glow].join(',')).join('\n'), 'text/csv');
$('observe').onclick = () => {
    document.body.classList.toggle('observation');
    $('observe').textContent = document.body.classList.contains('observation') ? 'Exit observation' : 'Observation mode';
};
let last = performance.now(), accumulator = 0;
const dt = 1 / 30;
function loop(now) { const elapsed = Math.min(.1, (now - last) / 1000); last = now; if (!paused) {
    accumulator += elapsed;
    const c = config();
    while (accumulator >= dt) {
        step(dt, c);
        paint(dt, c);
        accumulator -= dt;
        if (time - lastSample >= 1) {
            lastSample = time;
            history.push({ time, frame, ...metrics });
            if (history.length > 120)
                history.shift();
            telemetry();
        }
    }
    render(c);
} requestAnimationFrame(loop); }
// Cached celestial background: generated once per habitat reset.
function drawSky() {
    let state = 123456;
    function starRandom() {
        state = (Math.imul(state, 1664525) + 1013904223) >>> 0;
        return state / 4294967296;
    }
    for (let i = 0; i < 180; i++) {
        const x = starRandom() * canvas.width;
        const y = starRandom() * canvas.height * 0.48;
        bg.fillStyle = `rgba(185,210,255,${0.12 + starRandom() * 0.55})`;
        bg.beginPath();
        bg.arc(x, y, 0.35 + starRandom() * 1.1, 0, TAU);
        bg.fill();
    }
    const x = canvas.width * 0.78;
    const y = canvas.height * 0.16;
    const halo = bg.createRadialGradient(x, y, 4, x, y, 95);
    halo.addColorStop(0, 'rgba(170,205,255,0.22)');
    halo.addColorStop(1, 'rgba(170,205,255,0)');
    bg.fillStyle = halo;
    bg.fillRect(x - 95, y - 95, 190, 190);
    bg.fillStyle = '#c9dbef';
    bg.beginPath();
    bg.arc(x, y, 17, 0, TAU);
    bg.fill();
}
// Soft moving mist, independent of the particle physics.
function drawAtmosphere(c) {
    if (!$('mist').checked)
        return;
    for (let i = 0; i < 4; i++) {
        const y = canvas.height * (0.45 + i * 0.12);
        const x = canvas.width * (0.5 + 0.35 * Math.sin(time * 0.035 + i * 2));
        ctx.save();
        ctx.translate(x, y);
        ctx.scale(3.5, 0.45);
        const haze = ctx.createRadialGradient(0, 0, 0, 0, 0, 150);
        haze.addColorStop(0, 'rgba(100,145,200,0.045)');
        haze.addColorStop(1, 'rgba(100,145,200,0)');
        ctx.fillStyle = haze;
        ctx.fillRect(-150, -150, 300, 300);
        ctx.restore();
    }
}
// Visualize the same base flow field used by the integrator.
function drawFlow(c) {
    ctx.strokeStyle = 'rgba(145,190,230,0.27)';
    ctx.lineWidth = 1;
    ctx.beginPath();
    for (let y = 5; y < H; y += 10) {
        for (let x = 5; x < W; x += 10) {
            const a = Math.sin(x / W * 10 + Math.cos(y / H * 7 + time * .19) * 1.7 + time * .3) + Math.cos(y / H * 9 - x / W * 4 - time * .23);
            ctx.moveTo(x * S, y * S);
            ctx.lineTo(x * S + Math.cos(a) * 15, y * S + Math.sin(a) * 12);
        }
    }
    ctx.stroke();
}
// Diagnostic views are refreshed with telemetry, not on every frame.
function drawDiagnostics() {
    const d = $('density');
    const dc = d.getContext('2d');
    const cols = 24, rows = 12, bins = new Uint32Array(cols * rows);
    for (const p of particles) {
        const x = Math.min(cols - 1, Math.floor(p.x / W * cols));
        const y = Math.min(rows - 1, Math.floor(p.y / H * rows));
        bins[y * cols + x]++;
    }
    const peak = Math.max(1, ...bins);
    dc.fillStyle = '#050914';
    dc.fillRect(0, 0, d.width, d.height);
    for (let y = 0; y < rows; y++)
        for (let x = 0; x < cols; x++) {
            const v = bins[y * cols + x] / peak;
            dc.fillStyle = `rgba(100,200,255,${v * 0.9})`;
            dc.fillRect(x * d.width / cols, y * d.height / rows, d.width / cols - 1, d.height / rows - 1);
        }
    const ph = $('phase');
    const pc = ph.getContext('2d');
    const cx = ph.width / 2, cy = ph.height / 2, r = cy - 22;
    pc.fillStyle = '#050914';
    pc.fillRect(0, 0, ph.width, ph.height);
    pc.strokeStyle = '#344761';
    pc.beginPath();
    pc.arc(cx, cy, r, 0, TAU);
    pc.stroke();
    let sx = 0, sy = 0;
    for (const p of particles) {
        sx += Math.cos(p.phase);
        sy += Math.sin(p.phase);
        pc.fillStyle = `rgba(${palettes[config().palette][p.species]},0.55)`;
        pc.beginPath();
        pc.arc(cx + Math.cos(p.phase) * r, cy + Math.sin(p.phase) * r, 2.4, 0, TAU);
        pc.fill();
    }
    pc.strokeStyle = '#e3f2ff';
    pc.lineWidth = 2;
    pc.beginPath();
    pc.moveTo(cx, cy);
    pc.lineTo(cx + sx / particles.length * r, cy + sy / particles.length * r);
    pc.stroke();
}
// Application entry point.
reset();
requestAnimationFrame(loop);

  </script>
 </body>
</html>
