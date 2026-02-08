let loc_regions = [],
    loc_provinces = [],
    loc_municipalities = [],
    loc_barangays = [];


const loc_basePath = '/data/philippines-province-city-barangay-database-master/json/';

Promise.all([
    fetch(loc_basePath + 'table_region.json').then(r => {
        if (!r.ok) throw new Error('Failed to load regions: ' + r.status);
        return r.json();
    }),
    fetch(loc_basePath + 'table_province.json').then(r => {
        if (!r.ok) throw new Error('Failed to load provinces: ' + r.status);
        return r.json();
    }),
    fetch(loc_basePath + 'table_municipality.json').then(r => {
        if (!r.ok) throw new Error('Failed to load municipalities: ' + r.status);
        return r.json();
    }),
    fetch(loc_basePath + 'table_barangay.json').then(r => {
        if (!r.ok) throw new Error('Failed to load barangays: ' + r.status);
        return r.json();
    }),
]).then(data => {
    [loc_regions, loc_provinces, loc_municipalities, loc_barangays] = data;
    console.log('Data loaded:', loc_regions.length, loc_provinces.length, loc_municipalities.length,
        loc_barangays.length);
    loc_populateStates();
}).catch(error => {
    console.error('Error:', error);
    alert(
        'Failed to load data. Ensure this HTML is served by XAMPP (e.g., via http://localhost/Furniture/public/index.html) and files are in public/data/...'
    );
});

function loc_populateStates() {
    const stateSelect = document.getElementById('loc-state');
    loc_regions.forEach(r => {
        const option = document.createElement('option');
        option.value = r.region_id;
        option.textContent = r.region_name;
        stateSelect.appendChild(option);
    });
}

document.getElementById('loc-state').addEventListener('change', function () {
    const regionId = this.value;
    const citySelect = document.getElementById('loc-city');
    citySelect.innerHTML = '<option value="">-- Select City (Province) --</option>';

    const filteredProvinces = loc_provinces.filter(p => p.region_id == regionId);
    filteredProvinces.forEach(p => {
        const option = document.createElement('option');
        option.value = p.province_id;
        option.textContent = p.province_name;
        citySelect.appendChild(option);
    });

    document.getElementById('loc-municipality').innerHTML =
        '<option value="">-- Select Municipality --</option>';
    document.getElementById('loc-barangay').innerHTML = '<option value="">-- Select Barangay --</option>';
});

document.getElementById('loc-city').addEventListener('change', function () {
    const provinceId = this.value;
    const municipalitySelect = document.getElementById('loc-municipality');
    municipalitySelect.innerHTML = '<option value="">-- Select Municipality --</option>';

    const filteredMunicipalities = loc_municipalities.filter(m => m.province_id == provinceId);
    filteredMunicipalities.forEach(m => {
        const option = document.createElement('option');
        option.value = m.municipality_id;
        option.textContent = m.municipality_name;
        municipalitySelect.appendChild(option);
    });

    document.getElementById('loc-barangay').innerHTML = '<option value="">-- Select Barangay --</option>';
});

document.getElementById('loc-municipality').addEventListener('change', function () {
    const municipalityId = this.value;
    const barangaySelect = document.getElementById('loc-barangay');
    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';

    const filteredBarangays = loc_barangays.filter(b => b.municipality_id == municipalityId);
    filteredBarangays.forEach(b => {
        const option = document.createElement('option');
        option.value = b.barangay_id;
        option.textContent = b.barangay_name;
        barangaySelect.appendChild(option);
    });
});

function loc_getSelectedValues() {
    return {
        country: document.getElementById('loc-country').value,
        state: document.getElementById('loc-state').value,
        city: document.getElementById('loc-city').value,
        municipality: document.getElementById('loc-municipality').value,
        barangay: document.getElementById('loc-barangay').value
    };
}