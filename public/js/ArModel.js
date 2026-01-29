// MODEL VIEWER ORBIT CYCLE
(() => {
    const modelViewer = document.querySelector('#dimension-demo');
    const toggle = document.querySelector('#camera-orbit-toggle');
    if (!modelViewer || !toggle) return;

    let orbitInterval = null;
    let orbitIndex = 0;

    const orbitCycle = [
        '0deg 90deg 4m',
        '90deg 90deg 4m',
        '-90deg 90deg 4m',
        '0deg 0deg 4m',
        '0deg 75deg 4m',
        '180deg 90deg 3m',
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
const modelViewer = document.getElementById('dimension-demo');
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

// INPUT UP AND DOWN BUTTONS
document.querySelectorAll('.number-wrapper').forEach(wrapper => {
    const input = wrapper.querySelector('.number');
    const up = wrapper.querySelector('.btn-up');
    const down = wrapper.querySelector('.btn-down');

    const step = parseFloat(input.step) || 1;

    up.addEventListener('click', () => {
        input.value = (parseFloat(input.value) || 0) + step;
        input.dispatchEvent(new Event('input'));
    });

    down.addEventListener('click', () => {
        input.value = (parseFloat(input.value) || 0) - step;
        input.dispatchEvent(new Event('input'));
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const skyboxToggle = document.getElementById('skybox-toggle');
    const groundSkyboxControl = document.getElementById('ground-skybox-control');
    const groundSkyboxToggle = document.getElementById('ground-skybox-toggle');

    skyboxToggle.addEventListener('change', () => {
        if (skyboxToggle.checked) {
            groundSkyboxControl.classList.remove('hidden');
        } else {
            groundSkyboxControl.classList.add('hidden');
            groundSkyboxToggle.checked = false;
        }
    });
});

// ========================= CONTROLS MODEL VIEW MODAL ======================== //
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.querySelector(".controlsToggle");
    const controls = document.querySelector(".controlsViewer");
    const closeBtn = document.querySelector(".controlsHeaderClose");

    toggleBtn.addEventListener("click", () => {
        controls.classList.toggle("active");
    });

    closeBtn.addEventListener("click", () => {
        controls.classList.remove("active");
    });
});

// ========================= SHOW BUTTON ======================== //
document.addEventListener("DOMContentLoaded", () => {
    const toggleCheckbox = document.getElementById("toggle-slider");
    const arButton = document.getElementById("ar-button");

    if (!toggleCheckbox || !arButton) return;

    const updateARButtonVisibility = () => {
        arButton.style.display = toggleCheckbox.checked ? "" : "none";
    };

    updateARButtonVisibility();

    toggleCheckbox.addEventListener("change", updateARButtonVisibility);
});

