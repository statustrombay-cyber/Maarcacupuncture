import * as THREE from './vendor/three.module.js';

const section = document.querySelector('#templeJourney');
const canvas = document.querySelector('#templeCanvas');
if (section && canvas) {
  try {
    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.7));
    renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.12;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, canvas.clientWidth / canvas.clientHeight, 0.1, 120);
    const cameraStart = new THREE.Vector3(6.2, 6.3, 10.5);
    const cameraEnd = new THREE.Vector3(1.2, 12.4, 8.5);
    camera.position.copy(cameraStart);

    scene.add(new THREE.HemisphereLight(0xfaf4e6, 0x766c55, 2.25));
    const sun = new THREE.DirectionalLight(0xffedca, 3.1);
    sun.position.set(-7, 13, 8);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    sun.shadow.camera.left = -12; sun.shadow.camera.right = 12;
    sun.shadow.camera.top = 12; sun.shadow.camera.bottom = -12;
    sun.shadow.bias = -0.0003;
    scene.add(sun);
    const fill = new THREE.DirectionalLight(0xc3dfd2, 1.4);
    fill.position.set(7, 6, -8); scene.add(fill);

    const mat = (color, roughness = .7, metalness = 0) => new THREE.MeshStandardMaterial({ color, roughness, metalness });
    const wood = mat(0x754239, .58);
    const woodLight = mat(0x9b5e43, .52);
    const jade = mat(0x486e62, .46);
    const jadeLight = mat(0x77978a, .42);
    const bronze = mat(0x9f7939, .38, .62);
    const gold = mat(0xd1ad65, .3, .68);
    const stone = mat(0xb8aa8e, .9);
    const dark = mat(0x393c35, .62);
    const sanctuary = new THREE.Group();
    scene.add(sanctuary);

    function box(parent, size, position, material, cast = true, receive = true) {
      const mesh = new THREE.Mesh(new THREE.BoxGeometry(...size), material);
      mesh.position.set(...position); mesh.castShadow = cast; mesh.receiveShadow = receive;
      parent.add(mesh); return mesh;
    }
    function cylinder(parent, radiusTop, radiusBottom, height, position, material, segments = 12) {
      const mesh = new THREE.Mesh(new THREE.CylinderGeometry(radiusTop, radiusBottom, height, segments), material);
      mesh.position.set(...position); mesh.castShadow = true; mesh.receiveShadow = true; parent.add(mesh); return mesh;
    }
    function tube(parent, points, radius, material) {
      const curve = new THREE.CatmullRomCurve3(points.map(p => new THREE.Vector3(...p)));
      const mesh = new THREE.Mesh(new THREE.TubeGeometry(curve, Math.max(16, points.length * 3), radius, 6, false), material);
      mesh.castShadow = true; parent.add(mesh); return mesh;
    }

    // Raised stone courtyard and broad entry steps.
    box(sanctuary, [8.8, .46, 6.8], [0, -.26, 0], stone);
    box(sanctuary, [7.9, .19, 5.9], [0, .055, 0], mat(0xd1c5ad, .82));
    for (let i = 0; i < 4; i++) box(sanctuary, [2.45 + i * .42, .18, .46], [0, -.15 - i * .18, 3.33 + i * .34], stone);
    // Ember-colored inlaid courtyard lines, intentionally hand-arranged.
    const lineGold = new THREE.LineBasicMaterial({ color: 0xb18b43, transparent: true, opacity: .68 });
    for (const z of [-2.45, 2.45]) {
      const line = new THREE.Line(new THREE.BufferGeometry().setFromPoints([new THREE.Vector3(-3.55, .16, z), new THREE.Vector3(3.55, .16, z)]), lineGold);
      sanctuary.add(line);
    }

    // Four carved-looking pillars, open galleries and lattice window screens.
    for (const x of [-2.25, 2.25]) for (const z of [-1.72, 1.72]) {
      box(sanctuary, [.64, .16, .64], [x, .26, z], bronze);
      cylinder(sanctuary, .16, .2, 2.85, [x, 1.75, z], wood, 16);
      for (const y of [.5, 2.95]) cylinder(sanctuary, .23, .23, .12, [x, y, z], gold, 16);
    }
    box(sanctuary, [5.0, .35, 4.12], [0, .58, 0], jade);
    box(sanctuary, [4.85, .15, .14], [0, 2.95, 1.82], woodLight);
    box(sanctuary, [4.85, .15, .14], [0, 2.95, -1.82], woodLight);
    box(sanctuary, [.14, .15, 3.65], [-2.25, 2.95, 0], woodLight);
    box(sanctuary, [.14, .15, 3.65], [2.25, 2.95, 0], woodLight);
    // Central double doors with gold framing and fine lattice.
    for (const x of [-.56, .56]) {
      box(sanctuary, [.95, 2.15, .15], [x, 1.68, 1.8], wood);
      box(sanctuary, [.08, 1.86, .04], [x - .32, 1.7, 1.71], gold);
      box(sanctuary, [.08, 1.86, .04], [x + .32, 1.7, 1.71], gold);
      for (const y of [1.1, 1.48, 1.86, 2.24]) box(sanctuary, [.71, .035, .04], [x, y, 1.71], gold);
      cylinder(sanctuary, .055, .055, .11, [x + (x < 0 ? .28 : -.28), 1.54, 1.68], gold, 10);
    }
    // Side screens in jade and slim gold latticework.
    for (const x of [-1.48, 1.48]) {
      box(sanctuary, [.86, 1.78, .09], [x, 1.67, 1.77], jadeLight);
      for (let n = 0; n < 4; n++) box(sanctuary, [.035, 1.58, .06], [x - .31 + n * .2, 1.67, 1.70], gold);
      for (let n = 0; n < 5; n++) box(sanctuary, [.75, .035, .06], [x, 1.05 + n * .3, 1.70], gold);
    }

    // Bespoke swept roof geometry: four ridgelines lift at the eaves like a pavilion.
    function sweptRoof(width, depth, ridgeY, eaveY, material, yOffset) {
      const g = new THREE.BufferGeometry();
      const vertices = [], indices = [];
      const nx = 32, nv = 12;
      for (const side of [-1, 1]) {
        const start = vertices.length / 3;
        for (let j = 0; j <= nv; j++) {
          const v = j / nv;
          for (let i = 0; i <= nx; i++) {
            const u = i / nx * 2 - 1;
            const x = u * (width / 2 + v * .28);
            const edgeLift = Math.pow(Math.abs(u), 2.2) * v * .58;
            const y = ridgeY * (1 - v) + eaveY * v + edgeLift;
            const z = side * v * depth / 2;
            vertices.push(x, y + yOffset, z);
          }
        }
        for (let j = 0; j < nv; j++) for (let i = 0; i < nx; i++) {
          const a = start + j * (nx + 1) + i, b = a + nx + 1;
          indices.push(a, b, a + 1, b, b + 1, a + 1);
        }
      }
      g.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
      g.setIndex(indices); g.computeVertexNormals();
      const mesh = new THREE.Mesh(g, material); mesh.material.side = THREE.DoubleSide;
      mesh.castShadow = true; mesh.receiveShadow = true; sanctuary.add(mesh);
      // Raised ridge cap and carved eave fascia.
      box(sanctuary, [width + .28, .13, .14], [0, ridgeY + yOffset + .06, 0], gold);
      for (const side of [-1, 1]) {
        const pts = [];
        for (let i = 0; i <= 22; i++) {
          const u = i / 22 * 2 - 1;
          pts.push([u * (width / 2 + .28), eaveY + yOffset + Math.pow(Math.abs(u), 2.2) * .58, side * depth / 2]);
        }
        tube(sanctuary, pts, .065, wood);
      }
      // Fine tile ribs catch the warm key light and help the roof read as an artifact.
      for (const side of [-1, 1]) for (let k = -6; k <= 6; k++) {
        const u = k / 7;
        const points = [];
        for (let j = 0; j <= 8; j++) {
          const v = j / 8;
          points.push([u * (width / 2 + v * .28), ridgeY * (1 - v) + eaveY * v + Math.pow(Math.abs(u), 2.2) * v * .58 + yOffset + .018, side * v * depth / 2]);
        }
        tube(sanctuary, points, .014, bronze);
      }
      // Lifted corner ornaments, each with a glowing finial bead.
      for (const x of [-1, 1]) for (const z of [-1, 1]) {
        const finial = new THREE.Mesh(new THREE.SphereGeometry(.11, 12, 10), gold);
        finial.position.set(x * (width / 2 + .28), eaveY + yOffset + .58, z * depth / 2);
        finial.castShadow = true; sanctuary.add(finial);
      }
    }
    sweptRoof(5.8, 4.8, 4.14, 3.22, bronze, 0);
    sweptRoof(4.45, 3.7, 5.42, 4.66, gold, .12);
    // Ridge crest and end caps.
    for (const x of [-2.85, 2.85]) {
      cylinder(sanctuary, .08, .12, .45, [x, 4.36, 0], wood, 10);
      const cap = new THREE.Mesh(new THREE.SphereGeometry(.16, 14, 10), gold);
      cap.position.set(x, 4.63, 0); sanctuary.add(cap);
    }

    // Freestanding acupuncture meridian ring with a procession of warm qi points.
    const meridian = new THREE.Mesh(new THREE.TorusGeometry(3.85, .018, 8, 120), new THREE.MeshStandardMaterial({ color: 0xc49a4b, emissive: 0x6b4313, emissiveIntensity: .48, metalness: .65, roughness: .28, transparent: true, opacity: .73 }));
    meridian.rotation.x = Math.PI / 2.45; meridian.position.y = 1.7; sanctuary.add(meridian);
    const orbMat = new THREE.MeshStandardMaterial({ color: 0xf7d991, emissive: 0xd38c2d, emissiveIntensity: 2.2, roughness: .26 });
    const orbs = [];
    for (let i = 0; i < 18; i++) {
      const orb = new THREE.Mesh(new THREE.SphereGeometry(i % 3 === 0 ? .075 : .045, 12, 10), orbMat);
      scene.add(orb); orbs.push({ mesh: orb, phase: i / 18 * Math.PI * 2, radius: 3.65 + (i % 3) * .18, height: .95 + (i % 5) * .55 });
    }
    // Tiny suspended motes, individually animated to make the light feel alive.
    const moteMat = new THREE.MeshBasicMaterial({ color: 0xc99f55, transparent: true, opacity: .55 });
    const motes = [];
    for (let i = 0; i < 34; i++) {
      const m = new THREE.Mesh(new THREE.SphereGeometry(.018 + (i % 3) * .008, 6, 6), moteMat);
      const angle = i * 2.399;
      m.position.set(Math.cos(angle) * (3.2 + (i % 6) * .4), .3 + (i % 9) * .42, Math.sin(angle) * (2.6 + (i % 5) * .35));
      scene.add(m); motes.push({ mesh: m, y: m.position.y, phase: angle });
    }
    // Quiet stone path markers and two incense lanterns at the entry.
    for (const x of [-2.7, 2.7]) {
      box(sanctuary, [.72, .16, .58], [x, .24, 3.12], stone);
      box(sanctuary, [.43, .64, .42], [x, .62, 3.12], jade);
      box(sanctuary, [.62, .12, .62], [x, .99, 3.12], bronze);
      const glow = new THREE.PointLight(0xeabf72, 1.1, 2.8); glow.position.set(x, .9, 3.05); sanctuary.add(glow);
    }

    const ground = new THREE.Mesh(new THREE.CircleGeometry(22, 80), mat(0xe7e0d2, .96));
    ground.rotation.x = -Math.PI / 2; ground.position.y = -.73; ground.receiveShadow = true; scene.add(ground);
    // Soft concentric rings like ripples of breath around the pavilion.
    for (let r = 6.8; r < 13; r += 1.35) {
      const ring = new THREE.Mesh(new THREE.TorusGeometry(r, .012, 4, 128), new THREE.MeshBasicMaterial({ color: 0xb9a67e, transparent: true, opacity: .20 }));
      ring.rotation.x = Math.PI / 2; ring.position.y = -.71; scene.add(ring);
    }

    let progress = 0, targetProgress = 0, pointerX = 0, pointerY = 0, lastScroll = 0;
    const heading = document.querySelector('#templeHeading');
    const progressBar = document.querySelector('#templeProgress');
    function getScrollProgress() {
      const rect = section.getBoundingClientRect();
      const total = Math.max(1, section.offsetHeight - window.innerHeight);
      targetProgress = THREE.MathUtils.clamp(-rect.top / total, 0, 1);
      section.classList.toggle('is-later', targetProgress > .35);
      if (progressBar) progressBar.style.height = `${targetProgress * 100}%`;
      if (heading) heading.setAttribute('aria-hidden', targetProgress > .58 ? 'true' : 'false');
    }
    function resize() {
      const w = Math.max(1, canvas.clientWidth), h = Math.max(1, canvas.clientHeight);
      renderer.setSize(w, h, false); camera.aspect = w / h;
      camera.fov = camera.aspect < .82 ? 42 : 34;
      const fit = THREE.MathUtils.clamp(camera.aspect / 1.02, .45, 1);
      sanctuary.scale.set(fit, camera.aspect < .82 ? .78 : fit, fit);
      sanctuary.position.x = camera.aspect > 1 ? 1.35 : 0;
      camera.updateProjectionMatrix();
    }
    window.addEventListener('scroll', getScrollProgress, { passive: true });
    window.addEventListener('resize', resize);
    canvas.addEventListener('pointermove', e => {
      const rect = canvas.getBoundingClientRect();
      pointerX = (e.clientX - rect.left) / rect.width * 2 - 1;
      pointerY = (e.clientY - rect.top) / rect.height * 2 - 1;
    }, { passive: true });
    canvas.addEventListener('pointerleave', () => { pointerX = 0; pointerY = 0; });
    getScrollProgress(); resize();

    const clock = new THREE.Clock();
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let inView = false, visible = false, animating = false;
    function animate() {
      if (!visible) { animating = false; return; }
      requestAnimationFrame(animate);
      const delta = Math.min(clock.getDelta(), .05);
      const t = clock.elapsedTime;
      progress += (targetProgress - progress) * (1 - Math.exp(-delta * 4.2));
      sanctuary.rotation.y += ((-.15 + progress * .85 + pointerX * .08) - sanctuary.rotation.y) * .025;
      sanctuary.position.y = Math.sin(t * .35) * .035;
      camera.position.lerpVectors(cameraStart, cameraEnd, THREE.MathUtils.smoothstep(progress, .12, .94));
      camera.position.x += pointerX * .34;
      camera.position.y += -pointerY * .14;
      camera.lookAt(0, 1.7, 0);
      meridian.rotation.z = t * .035 + progress * .24;
      if (!reduced) {
        for (const o of orbs) {
          const a = o.phase + t * .26 + progress * .38;
          o.mesh.position.set(Math.cos(a) * o.radius, o.height + Math.sin(a * 1.7) * .16, Math.sin(a) * o.radius);
        }
        for (const m of motes) m.mesh.position.y = m.y + Math.sin(t * .52 + m.phase) * .12;
      }
      renderer.render(scene, camera);
    }
    function startWhenVisible() {
      if (visible && !animating) { animating = true; clock.start(); requestAnimationFrame(animate); }
    }
    const observer = new IntersectionObserver(entries => {
      inView = entries.some(entry => entry.isIntersecting);
      visible = inView && document.visibilityState === 'visible';
      if (visible) startWhenVisible();
    }, { threshold: 0 });
    observer.observe(section);
    document.addEventListener('visibilitychange', () => {
      visible = inView && document.visibilityState === 'visible';
      if (visible) startWhenVisible();
    });
  } catch (err) {
    console.warn('Three.js sanctuary could not start; showing the accessible page fallback.', err);
    section.classList.add('webgl-unavailable');
  }
}
