let regions = [],
    provinces = [],
    municipalities = [],
    barangays = [];

const basePath = '/data/philippines-province-city-barangay-database-master/json/';

Promise.all([
    fetch(basePath + 'table_region.json').then(r => {
        if (!r.ok) throw new Error('Failed to load regions: ' + r.status);
        return r.json();
    }),
    fetch(basePath + 'table_province.json').then(r => {
        if (!r.ok) throw new Error('Failed to load provinces: ' + r.status);
        return r.json();
    }),
    fetch(basePath + 'table_municipality.json').then(r => {
        if (!r.ok) throw new Error('Failed to load municipalities: ' + r.status);
        return r.json();
    }),
    fetch(basePath + 'table_barangay.json').then(r => {
        if (!r.ok) throw new Error('Failed to load barangays: ' + r.status);
        return r.json();
    }),
]).then(data => {
    [regions, provinces, municipalities, barangays] = data;
    console.log('Data loaded:', regions.length, provinces.length, municipalities.length, barangays.length);
    populateStates();
}).catch(error => {
    console.error('Error:', error);
    alert(
        'Failed to load data. Ensure this HTML is served by XAMPP (e.g., via http://localhost/Furniture/public/index.html) and files are in public/data/...'
    );
});

function populateStates() {
    const stateSelect = document.getElementById('state');
    regions.forEach(r => {
        const option = document.createElement('option');
        option.value = r.region_name; // <-- use name instead of id
        option.textContent = r.region_name;
        stateSelect.appendChild(option);
    });
}

document.getElementById('state').addEventListener('change', function () {
    const regionName = this.value; // now it’s the name
    const citySelect = document.getElementById('city');
    citySelect.innerHTML = '<option value="">-- Select City (Province) --</option>';

    const filteredProvinces = provinces.filter(p => {
        const region = regions.find(r => r.region_name === regionName);
        return region && p.region_id == region.region_id;
    });

    filteredProvinces.forEach(p => {
        const option = document.createElement('option');
        option.value = p.province_name; // <-- use name
        option.textContent = p.province_name;
        citySelect.appendChild(option);
    });

    document.getElementById('municipality').innerHTML =
        '<option value="">-- Select Municipality --</option>';
    document.getElementById('barangay').innerHTML =
        '<option value="">-- Select Barangay --</option>';
});

document.getElementById('city').addEventListener('change', function () {
    const provinceName = this.value;
    const municipalitySelect = document.getElementById('municipality');
    municipalitySelect.innerHTML = '<option value="">-- Select Municipality --</option>';

    const filteredMunicipalities = municipalities.filter(m => {
        const province = provinces.find(p => p.province_name === provinceName);
        return province && m.province_id == province.province_id;
    });

    filteredMunicipalities.forEach(m => {
        const option = document.createElement('option');
        option.value = m.municipality_name; // <-- use name
        option.textContent = m.municipality_name;
        municipalitySelect.appendChild(option);
    });

    document.getElementById('barangay').innerHTML =
        '<option value="">-- Select Barangay --</option>';
});

document.getElementById('municipality').addEventListener('change', function () {
    const municipalityName = this.value;
    const barangaySelect = document.getElementById('barangay');
    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';

    const filteredBarangays = barangays.filter(b => {
        const municipality = municipalities.find(m => m.municipality_name === municipalityName);
        return municipality && b.municipality_id == municipality.municipality_id;
    });

    filteredBarangays.forEach(b => {
        const option = document.createElement('option');
        option.value = b.barangay_name; // <-- use name
        option.textContent = b.barangay_name;
        barangaySelect.appendChild(option);
    });
});

function getSelectedValues() {
    return {
        country: document.getElementById('country').value,
        state: document.getElementById('state').value,
        city: document.getElementById('city').value,
        municipality: document.getElementById('municipality').value,
        barangay: document.getElementById('barangay').value
    };
}
