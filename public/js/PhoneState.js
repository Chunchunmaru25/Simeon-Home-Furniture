let ph_countries = [];

const ph_basePath = '/data/world-phone-numbers/phone.json';

fetch(ph_basePath)
    .then(r => {
        if (!r.ok) throw new Error('Failed to load phone codes: ' + r.status);
        return r.json();
    })
    .then(data => {
        ph_countries = data;
        ph_populateCountries();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to load phone codes.');
    });

function getFlagEmoji(countryCode) {
    if (!countryCode || countryCode.length !== 2) return '';
    const codePoints = countryCode
        .toUpperCase()
        .split('')
        .map(char => 127397 + char.charCodeAt(0));
    return String.fromCodePoint(...codePoints);
}

function ph_populateCountries() {
    const countrySelect = document.getElementById('ph-country');
    ph_countries.forEach(c => {
        const option = document.createElement('option');
        option.value = c.phone_code;
        const flag = getFlagEmoji(c.code);
        option.textContent = flag + ' ' + c.name + ' (' + c.phone_code + ')';
        option.setAttribute('data-maxlength', c.max_length);
        countrySelect.appendChild(option);
    });
}

document.getElementById('ph-country').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const maxLength = selectedOption.getAttribute('data-maxlength');
    const numberInput = document.getElementById('ph-number');
    if (this.value) {
        numberInput.disabled = false;
        if (maxLength) {
            numberInput.setAttribute('maxlength', maxLength);
            numberInput.placeholder = 'Phone Number (max ' + maxLength + ' digits)';
        } else {
            numberInput.setAttribute('maxlength', '10');
            numberInput.placeholder = 'Phone Number';
        }
        if (numberInput.value.length > maxLength) {
            numberInput.value = numberInput.value.substring(0, maxLength);
        }
    } else {
        numberInput.disabled = true;
        numberInput.value = '';
        numberInput.placeholder = 'Phone Number';
    }
});

document.getElementById('ph-number').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '');
});

function getFullPhoneNumber() {
    const code = document.getElementById('ph-country').value;
    const number = document.getElementById('ph-number').value.trim();
    return code && number ? code + number : '';
}