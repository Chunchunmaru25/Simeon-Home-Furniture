<style>
    :root {
        --bg: #0f172a;
        --card: #0b1220;
        --muted: #94a3b8;
    }

    .card {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.02));
        border-radius: 14px;
        padding: 18px;
        /* box-shadow: 0 6px 30px rgba(2, 6, 23, 0.6); */
        width: 100%;
        max-width: 100%;
        display: flex;
        gap: 18px;
        align-items: center;
    }

    .wheel-wrap {
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center
    }

    canvas#wheel {
        border-radius: 50%;
        touch-action: none;
        display: block
    }

    .controls {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 260px
    }

    .preview {
        display: flex;
        gap: 12px;
        align-items: center
    }

    .swatch {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06), 0 6px 18px rgba(2, 6, 23, 0.6)
    }

    .info {
        display: flex;
        flex-direction: column;
        gap: 6px
    }

    .hex-input {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.06);
        padding: 10px 12px;
        border-radius: 8px;
        color: inherit;
        font-weight: 600
    }

    label {
        font-size: 13px;
        color: var(--muted)
    }

    input[type=range] {
        -webkit-appearance: none;
        width: 100%;
        height: 10px;
        border-radius: 8px;
        background: linear-gradient(90deg, #fff2 0%, #fff0 100%)
    }

    input[type=range]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 1px 4px rgba(2, 6, 23, 0.5)
    }

    .row {
        display: flex;
        gap: 10px;
        align-items: center
    }

    .muted {
        color: var(--muted);
        font-size: 13px
    }

    .coords {
        font-family: monospace;
        letter-spacing: 0.02em
    }

    .sliders {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .slider-row {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    @media (max-width:720px) {
        .card {
            flex-direction: column;
            align-items: center
        }

        .controls {
            min-width: unset;
            width: 100%
        }
    }
</style>

<div class="card" role="application" aria-label="Hex color picker with color wheel">
    <div class="wheel-wrap">
        <canvas id="wheel" width="340" height="340" aria-label="Color wheel" role="img"></canvas>
        <div class="muted">Drag or tap the wheel to pick a color</div>
    </div>

    <div class="controls">
        <div class="preview">
            <div class="swatch" id="swatch" title="Selected color preview"></div>
            <div class="info">
                <div>
                    <div class="muted">Hex</div>
                    <input id="hex" class="hex-input" maxlength="7" value="#ff0000" aria-label="Hex color value">
                </div>
                <div class="row">
                    <div>
                        <div class="muted">Saturation</div>
                        <div id="sVal" class="coords">100%</div>
                    </div>
                    <div>
                        <div class="muted">Value</div>
                        <div id="vVal" class="coords">100%</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sliders">
            <div class="slider-row">
                <label for="sat-slider">Saturation</label>
                <input type="range" id="sat-slider" min="0" max="100" value="100"
                    aria-label="Adjust saturation">
            </div>
            <div class="slider-row">
                <label for="val-slider">Value</label>
                <input type="range" id="val-slider" min="0" max="100" value="100"
                    aria-label="Adjust value">
            </div>
        </div>
    </div>
</div>

<script>
    // Utilities
    function clamp(v, a, b) {
        return Math.max(a, Math.min(b, v));
    }

    function hsvToRgb(h, s, v) {
        // h: 0-360, s,v: 0-1
        const c = v * s;
        const hh = (h / 60) % 6;
        const x = c * (1 - Math.abs(hh % 2 - 1));
        let r = 0,
            g = 0,
            b = 0;
        if (hh >= 0 && hh < 1) {
            r = c;
            g = x;
            b = 0;
        } else if (hh < 2) {
            r = x;
            g = c;
            b = 0;
        } else if (hh < 3) {
            r = 0;
            g = c;
            b = x;
        } else if (hh < 4) {
            r = 0;
            g = x;
            b = c;
        } else if (hh < 5) {
            r = x;
            g = 0;
            b = c;
        } else {
            r = c;
            g = 0;
            b = x;
        }
        const m = v - c;
        return [Math.round((r + m) * 255), Math.round((g + m) * 255), Math.round((b + m) * 255)];
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(v => v.toString(16).padStart(2, '0')).join('').toUpperCase();
    }

    function hexToRgb(hex) {
        const h = hex.replace('#', '');
        if (!/^[0-9A-Fa-f]{6}$/.test(h)) return null;
        return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)];
    }

    // Elements
    const canvas = document.getElementById('wheel');
    const ctx = canvas.getContext('2d');
    const swatch = document.getElementById('swatch');
    const hexInput = document.getElementById('hex');
    const sVal = document.getElementById('sVal');
    const vVal = document.getElementById('vVal');
    const satSlider = document.getElementById('sat-slider');
    const valSlider = document.getElementById('val-slider');

    const size = Math.min(canvas.width, canvas.height);
    const cx = size / 2,
        cy = size / 2,
        radius = size / 2 - 2;

    // Cache wheel image for performance
    let wheelImage = null;

    function drawColorWheel() {
        const image = ctx.createImageData(size, size);
        const data = image.data;
        for (let y = 0; y < size; y++) {
            for (let x = 0; x < size; x++) {
                const dx = x - cx;
                const dy = y - cy;
                const dist = Math.sqrt(dx * dx + dy * dy);
                const idx = (y * size + x) * 4;
                if (dist <= radius) {
                    let sat = clamp(dist / radius, 0, 1);
                    let angle = Math.atan2(dy, dx); // -PI..PI
                    let hue = (angle * 180 / Math.PI + 360) % 360;
                    const [r, g, b] = hsvToRgb(hue, sat, 1);
                    data[idx] = r;
                    data[idx + 1] = g;
                    data[idx + 2] = b;
                    data[idx + 3] = 255;
                } else {
                    data[idx] = 0;
                    data[idx + 1] = 0;
                    data[idx + 2] = 0;
                    data[idx + 3] = 0;
                }
            }
        }
        ctx.putImageData(image, 0, 0);
        wheelImage = ctx.getImageData(0, 0, size, size);
    }

    drawColorWheel();

    // State
    let state = {
        h: 0,
        s: 1,
        v: 1,
        a: 1
    };

    function updateSlidersBackground() {
        const [r, g, b] = hsvToRgb(state.h, 1, 1); // Full saturation/value for gradient start
        // Saturation slider: left = 0% sat (gray), right = full hue
        satSlider.style.background =
            `linear-gradient(to right, rgb(${state.v*255},${state.v*255},${state.v*255}) 0%, rgb(${r},${g},${b}) 100%)`;
        // Value slider: left = black, right = full color at current saturation
        const [vr, vg, vb] = hsvToRgb(state.h, state.s, 1);
        valSlider.style.background = `linear-gradient(to right, rgb(0,0,0) 0%, rgb(${vr},${vg},${vb}) 100%)`;
    }


    function updateUI() {
        const [r, g, b] = hsvToRgb(state.h, state.s, state.v);
        const hex = rgbToHex(r, g, b);

        swatch.style.background = `rgba(${r},${g},${b},${state.a})`;
        hexInput.value = hex;

        const finalColorInput = document.querySelector('#final_color');

        // ⛔ Don't update hex if image mode is active
        if (finalColorInput) {
            finalColorInput.value = hex;
        } else if (document.isImageMode !== true) {
            finalColorInput.value = hex;
        }

        // Also update hidden hex field if exists

        sVal.textContent = Math.round(state.s * 100) + '%';
        vVal.textContent = Math.round(state.v * 100) + '%';
        satSlider.value = Math.round(state.s * 100);
        valSlider.value = Math.round(state.v * 100);

        updateSlidersBackground();
    }




    function pickColorFromCanvas(clientX, clientY) {
        const rect = canvas.getBoundingClientRect();
        const x = Math.round((clientX - rect.left) * (canvas.width / rect.width));
        const y = Math.round((clientY - rect.top) * (canvas.height / rect.height));
        const dx = x - cx;
        const dy = y - cy;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist > radius) return false; // outside
        const sat = clamp(dist / radius, 0, 1);
        let angle = Math.atan2(dy, dx);
        let hue = (angle * 180 / Math.PI + 360) % 360;
        state.h = hue;
        state.s = sat;
        updateUI();
        return true;
    }

    // Pointer handling (mouse + touch)
    let dragging = false;

    function onPointerDown(e) {
        e.preventDefault();
        dragging = true;
        const p = e.touches ? e.touches[0] : e;
        pickColorFromCanvas(p.clientX, p.clientY);
    }

    function onPointerMove(e) {
        if (!dragging) return;
        const p = e.touches ? e.touches[0] : e;
        pickColorFromCanvas(p.clientX, p.clientY);
    }

    function onPointerUp(e) {
        dragging = false;
    }

    canvas.addEventListener('mousedown', onPointerDown);
    window.addEventListener('mousemove', onPointerMove);
    window.addEventListener('mouseup', onPointerUp);

    canvas.addEventListener('touchstart', onPointerDown, {
        passive: false
    });
    window.addEventListener('touchmove', onPointerMove, {
        passive: false
    });
    window.addEventListener('touchend', onPointerUp);

    // Slider handling
    satSlider.addEventListener('input', () => {
        state.s = satSlider.value / 100;
        updateUI();
    });

    valSlider.addEventListener('input', () => {
        state.v = valSlider.value / 100;
        updateUI();
    });

    // Hex input handling
    function applyHexInput() {
        let txt = hexInput.value.trim();
        if (txt[0] !== '#') txt = '#' + txt;
        if (txt.length === 4) { // shorthand like #f00 expand
            const r = txt[1];
            const g = txt[2];
            const b = txt[3];
            txt = '#' + r + r + g + g + b + b;
        }
        const rgb = hexToRgb(txt);
        if (!rgb) {
            hexInput.style.borderColor = 'rgba(255,0,0,0.35)';
            return;
        }
        hexInput.style.borderColor = '';
        // convert rgb -> hsv
        const [r, g, b] = rgb.map(v => v / 255);
        const max = Math.max(r, g, b);
        const min = Math.min(r, g, b);
        const d = max - min;
        let h = 0;
        if (d === 0) h = 0;
        else if (max === r) h = 60 * (((g - b) / d) % 6);
        else if (max === g) h = 60 * (((b - r) / d) + 2);
        else h = 60 * (((r - g) / d) + 4);
        if (h < 0) h += 360;
        const s = max === 0 ? 0 : d / max;
        const v = max;
        state.h = h;
        state.s = s;
        state.v = v;
        updateUI();
    }

    hexInput.addEventListener('change', applyHexInput);
    hexInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') applyHexInput();
    });

    // Initialize UI
    updateUI();

    // Accessibility: keyboard arrow keys adjust hue and saturation/value
    window.addEventListener('keydown', (e) => {
        const step = e.shiftKey ? 5 : 1;
        if (e.key === 'ArrowLeft') {
            state.h = (state.h - step + 360) % 360;
            updateUI();
        }
        if (e.key === 'ArrowRight') {
            state.h = (state.h + step) % 360;
            updateUI();
        }
        if (e.key === 'ArrowUp') {
            state.v = clamp(state.v + step / 100, 0, 1);
            updateUI();
        }
        if (e.key === 'ArrowDown') {
            state.v = clamp(state.v - step / 100, 0, 1);
            updateUI();
        }
    });

    // Resize handling: simple redraw if canvas size changes
    new ResizeObserver(() => {
        drawColorWheel();
        updateUI();
    }).observe(canvas);
</script>
