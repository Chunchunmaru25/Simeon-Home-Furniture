const modelViewer = document.querySelector('#dimension-demo');
const checkbox = document.querySelector('#show-dimensions');
const widthInput = document.querySelector('#width');
const heightInput = document.querySelector('#height');
const lengthInput = document.querySelector('#length');
const widthSlider = document.querySelector('#width-slider');
const heightSlider = document.querySelector('#height-slider');
const lengthSlider = document.querySelector('#length-slider');
const frame = document.querySelector('#frame');

const dimElements = [
    ...modelViewer.querySelectorAll(
        'button[slot^="hotspot-"]'),
    modelViewer.querySelector('#dimLines')
];

function setVisibility(visible) {
    dimElements.forEach((element) => {
        if (visible) {
            element.classList.remove('hide');
        } else {
            element.classList.add('hide');
        }
    });
}

checkbox.addEventListener('change', () => {
    setVisibility(checkbox.checked);
});

modelViewer.addEventListener('ar-status', (event) => {
    setVisibility(checkbox.checked && event.detail.status !== 'session-started');
});

function drawLine(svgLine, dotHotspot1, dotHotspot2, dimensionHotspot) {
    if (dotHotspot1 && dotHotspot2) {
        svgLine.setAttribute('x1', dotHotspot1.canvasPosition.x);
        svgLine.setAttribute('y1', dotHotspot1.canvasPosition.y);
        svgLine.setAttribute('x2', dotHotspot2.canvasPosition.x);
        svgLine.setAttribute('y2', dotHotspot2.canvasPosition.y);

        if (dimensionHotspot && !dimensionHotspot.facingCamera) {
            svgLine.classList.add('hide');
        } else {
            svgLine.classList.remove('hide');
        }
    }
}

const dimLines = modelViewer.querySelectorAll('line');

const renderSVG = () => {
    drawLine(dimLines[0], modelViewer.queryHotspot('hotspot-dot+X-Y+Z'), modelViewer.queryHotspot(
        'hotspot-dot+X-Y-Z'), modelViewer.queryHotspot('hotspot-dim+X-Y'));
    drawLine(dimLines[1], modelViewer.queryHotspot('hotspot-dot+X-Y-Z'), modelViewer.queryHotspot(
        'hotspot-dot+X+Y-Z'), modelViewer.queryHotspot('hotspot-dim+X-Z'));
    drawLine(dimLines[2], modelViewer.queryHotspot('hotspot-dot+X+Y-Z'), modelViewer.queryHotspot(
        'hotspot-dot-X+Y-Z'));
    drawLine(dimLines[3], modelViewer.queryHotspot('hotspot-dot-X+Y-Z'), modelViewer.queryHotspot(
        'hotspot-dot-X-Y-Z'), modelViewer.queryHotspot('hotspot-dim-X-Z'));
    drawLine(dimLines[4], modelViewer.queryHotspot('hotspot-dot-X-Y-Z'), modelViewer.queryHotspot(
        'hotspot-dot-X-Y+Z'), modelViewer.queryHotspot('hotspot-dim-X-Y'));
};

let baseSize = null;
let baseCenter = null;

const updateScale = () => {
    const width = parseFloat(widthInput.value);
    const height = parseFloat(heightInput.value);
    const length = parseFloat(lengthInput.value);

    const width_m = width / 100;
    const height_m = height / 100;
    const length_m = length / 100;

    const scaleX = width_m / baseSize.x;
    const scaleY = height_m / baseSize.y;
    const scaleZ = length_m / baseSize.z;

    modelViewer.scale = `${scaleX} ${scaleY} ${scaleZ}`;
    updateHotspotsAndDimensions(width, height, length);
};

const updateHotspotsAndDimensions = (width, height, length) => {
    if (!baseSize || !baseCenter) return;

    const scaledX2 = (width / 100) / 2;
    const scaledY2 = (height / 100) / 2;
    const scaledZ2 = (length / 100) / 2;

    modelViewer.updateHotspot({
        name: 'hotspot-dot+X-Y+Z',
        position: `${baseCenter.x + scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z + scaledZ2}`
    });

    modelViewer.updateHotspot({
        name: 'hotspot-dim+X-Y',
        position: `${baseCenter.x + scaledX2 * 1.2} ${baseCenter.y - scaledY2 * 1.1} ${baseCenter.z}`
    });
    modelViewer.querySelector('button[slot="hotspot-dim+X-Y"]').textContent =
        `${length} cm`;

    modelViewer.updateHotspot({
        name: 'hotspot-dot+X-Y-Z',
        position: `${baseCenter.x + scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z - scaledZ2}`
    });

    modelViewer.updateHotspot({
        name: 'hotspot-dim+X-Z',
        position: `${baseCenter.x + scaledX2 * 1.2} ${baseCenter.y} ${baseCenter.z - scaledZ2 * 1.2}`
    });
    modelViewer.querySelector('button[slot="hotspot-dim+X-Z"]').textContent =
        `${height} cm`;

    modelViewer.updateHotspot({
        name: 'hotspot-dot+X+Y-Z',
        position: `${baseCenter.x + scaledX2} ${baseCenter.y + scaledY2} ${baseCenter.z - scaledZ2}`
    });

    modelViewer.updateHotspot({
        name: 'hotspot-dim+Y-Z',
        position: `${baseCenter.x} ${baseCenter.y + scaledY2 * 1.1} ${baseCenter.z - scaledZ2 * 1.1}`
    });
    modelViewer.querySelector('button[slot="hotspot-dim+Y-Z"]').textContent =
        `${width} cm`;

    modelViewer.updateHotspot({
        name: 'hotspot-dot-X+Y-Z',
        position: `${baseCenter.x - scaledX2} ${baseCenter.y + scaledY2} ${baseCenter.z - scaledZ2}`
    });

    modelViewer.updateHotspot({
        name: 'hotspot-dim-X-Z',
        position: `${baseCenter.x - scaledX2 * 1.2} ${baseCenter.y} ${baseCenter.z - scaledZ2 * 1.2}`
    });
    modelViewer.querySelector('button[slot="hotspot-dim-X-Z"]').textContent =
        `${height} cm`;

    modelViewer.updateHotspot({
        name: 'hotspot-dot-X-Y-Z',
        position: `${baseCenter.x - scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z - scaledZ2}`
    });

    modelViewer.updateHotspot({
        name: 'hotspot-dim-X-Y',
        position: `${baseCenter.x - scaledX2 * 1.2} ${baseCenter.y - scaledY2 * 1.1} ${baseCenter.z}`
    });
    modelViewer.querySelector('button[slot="hotspot-dim-X-Y"]').textContent =
        `${length} cm`;

    modelViewer.updateHotspot({
        name: 'hotspot-dot-X-Y+Z',
        position: `${baseCenter.x - scaledX2} ${baseCenter.y - scaledY2} ${baseCenter.z + scaledZ2}`
    });

    renderSVG();
};

frame.addEventListener('click', () => {
    modelViewer.updateFraming();
});

widthInput.addEventListener('input', () => {
    widthSlider.value = widthInput.value;
    updateScale();
});
heightInput.addEventListener('input', () => {
    heightSlider.value = heightInput.value;
    updateScale();
});
lengthInput.addEventListener('input', () => {
    lengthSlider.value = lengthInput.value;
    updateScale();
});

widthSlider.addEventListener('input', () => {
    widthInput.value = widthSlider.value;
    updateScale();
});
heightSlider.addEventListener('input', () => {
    heightInput.value = heightSlider.value;
    updateScale();
});
lengthSlider.addEventListener('input', () => {
    lengthInput.value = lengthSlider.value;
    updateScale();
});

modelViewer.addEventListener('load', () => {
    baseCenter = modelViewer.getBoundingBoxCenter();
    baseSize = modelViewer.getDimensions();
    const initialWidth = (baseSize.x * 100).toFixed(0);
    const initialHeight = (baseSize.y * 100).toFixed(0);
    const initialLength = (baseSize.z * 100).toFixed(0);
    widthInput.value = initialWidth;
    heightInput.value = initialHeight;
    lengthInput.value = initialLength;
    widthSlider.value = initialWidth;
    heightSlider.value = initialHeight;
    lengthSlider.value = initialLength;
    updateScale();
    modelViewer.addEventListener('camera-change', renderSVG);
});


//MODELS
const models = {
    chair: {
        src: "{{ asset('images/3d/chair.glb') }}",
        poster: "{{ asset('images/3d/thumbs/chair.jpg') }}"
    },
    office_chair: {
        src: "{{ asset('images/3d/office_chair.glb') }}",
        poster: "{{ asset('images/3d/thumbs/office_chair.jpg') }}"
    },
    FuturisticBuildings: {
        src: "{{ asset('images/3d/FuturisticBuildings.glb') }}",
        poster: "{{ asset('images/3d/thumbs/futuristic_buildings.jpg') }}"
    }
};

window.switchSrc = (element, name) => {
    modelViewer.src = models[name].src;
    modelViewer.poster = models[name].poster;

    const slides = document.querySelectorAll(".my-slide");
    slides.forEach((el) => el.classList.remove("selected"));
    element.classList.add("selected");
};
document.querySelector(".my-slider").addEventListener('beforexrselect', (ev) => {
    ev.preventDefault();
});


// MODEL VIEWER ORBIT CYCLE
(() => {
    const modelViewer = document.querySelector('#dimension-demo');
    const toggle = document.querySelector('#camera-orbit-toggle');
    if (!modelViewer || !toggle) return;

    let orbitInterval = null;
    let orbitIndex = 0;

    const orbitCycle = [
        '45deg 55deg 4m',
        '-60deg 110deg 2m',
        modelViewer.getAttribute('camera-orbit')
    ];

    function startOrbitCycle() {
        if (orbitInterval) return;

        orbitInterval = setInterval(() => {
            orbitIndex = (orbitIndex + 1) % orbitCycle.length;
            modelViewer.cameraOrbit = orbitCycle[orbitIndex];
        }, 3000);
    }

    function stopOrbitCycle() {
        if (orbitInterval) {
            clearInterval(orbitInterval);
            orbitInterval = null;
        }
    }

    toggle.addEventListener('change', () => {
        if (toggle.checked) {
            startOrbitCycle();
        } else {
            stopOrbitCycle();
        }
    });

    if (toggle.checked) {
        startOrbitCycle();
    }
})();


// MODEL VIEWER MODEL SELECT
const options = document.querySelectorAll('.model-option');

options.forEach(option => {
    option.addEventListener('click', () => {
        options.forEach(o => o.classList.remove('active'));
        option.classList.add('active');

        const modelSrc = option.dataset.src;

        const viewer = document.querySelector('model-viewer');
        if (viewer) {
            viewer.src = modelSrc;
        }
    });
});

// TOGGLE SLIDER VISIBILITY HIDE
const toggleSlider = document.getElementById('toggle-slider');
const mySlider = document.getElementById('my-slider');
const arBtn = document.getElementById('ar-button');

toggleSlider.addEventListener('change', () => {
    if (toggleSlider.checked) {
        mySlider.style.display = 'block';
        arBtn.style.display = 'block';
    } else {
        mySlider.style.display = 'none';
        arBtn.style.display = 'none';
    }
});


// Shadow Controls
const intensitySlider = document.getElementById('shadow-intensity');
const softnessSlider = document.getElementById('shadow-softness');
const intensityValue = document.getElementById('intensity-value');
const softnessValue = document.getElementById('softness-value');

// Update shadow intensity in real-time
intensitySlider.addEventListener('input', () => {
    const value = parseFloat(intensitySlider.value);
    modelViewer.shadowIntensity = value;
    intensityValue.textContent = value.toFixed(1);
});

// Update shadow softness in real-time
softnessSlider.addEventListener('input', () => {
    const value = parseFloat(softnessSlider.value);
    modelViewer.shadowSoftness = value;
    softnessValue.textContent = value.toFixed(1);
});

//NEUTRAL LIGHTING
(() => {
    const modelViewer = document.getElementById('dimension-demo');
    const checkbox = document.getElementById('neutral-lighting');

    checkbox.addEventListener('change', () => {
        modelViewer.environmentImage = checkbox.checked ? '' : 'legacy';
    });
})();


// INFO TOOLTIPS
document.addEventListener('DOMContentLoaded', () => {
    const questionMarks = document.querySelectorAll('.question-mark');

    questionMarks.forEach(mark => {
        const info = mark.nextElementSibling;

        mark.addEventListener('mouseenter', () => {
            info.classList.remove('hidden');
        });

        mark.addEventListener('mouseleave', () => {
            info.classList.add('hidden');
        });
    });
});