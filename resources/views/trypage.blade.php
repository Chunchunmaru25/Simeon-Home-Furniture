<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Philippines Location Selector</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .loc-container {
            max-width: 600px;
            margin: auto;
        }

        select,
        button {
            display: block;
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
        }

        label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <style>
        .loc-discount form {
            display: flex;
            align-items: stretch;
            /* same height */
        }

        .loc-discount input[type='text'] {
            flex: 1;
            /* take remaining space */
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-right: none;
            /* remove double border */
            border-radius: 4px 0 0 4px;
            font-size: 14px;
        }

        .loc-discount button {
            padding: 12px 20px;
            border: 1px solid #ccc;
            border-radius: 0 4px 4px 0;
            background-color: #000;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
        }

        .loc-discount button:hover {
            background-color: #333;
        }
    </style>

    <div class="loc-discount">
        <h6>Discount codes</h6>
        <form action="#">
            <input type="text" placeholder="Coupon code">
            <button type="submit">Apply</button>
        </form>
    </div>

    <div class="loc-container">
        <h2>Select Location</h2>
        <form>
            <!-- Country (Fixed to Philippines for this dataset) -->
            <div>
                <label for="loc-country">Country</label>
                <select id="loc-country" disabled>
                    <option value="philippines">Philippines</option>
                </select>
            </div>

            <!-- State (Region) -->
            <div>
                <label for="loc-state">State (Region)</label>
                <select id="loc-state">
                    <option value="">-- Select State (Region) --</option>
                </select>
            </div>

            <!-- City (Province) -->
            <div>
                <label for="loc-city">City (Province)</label>
                <select id="loc-city">
                    <option value="">-- Select City (Province) --</option>
                </select>
            </div>

            <!-- Municipality (City / Municipality) -->
            <div>
                <label for="loc-municipality">Municipality</label>
                <select id="loc-municipality">
                    <option value="">-- Select Municipality --</option>
                </select>
            </div>

            <!-- Barangay -->
            <div>
                <label for="loc-barangay">Barangay</label>
                <select id="loc-barangay">
                    <option value="">-- Select Barangay --</option>
                </select>
            </div>

            <button type="button" onclick="alert('Selected: ' + JSON.stringify(loc_getSelectedValues()))">Submit
                (Demo)</button>
        </form>
    </div>

    <script>
        let loc_regions = [],
            loc_provinces = [],
            loc_municipalities = [],
            loc_barangays = [];

        // Fetch URLs based on your XAMPP setup (assuming served from / in Furniture/public)
        // If this HTML is in public/, paths are relative to the server root.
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
            loc_populateStates(); // Populate Regions as States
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

        // On state (region) change, populate cities (provinces)
        document.getElementById('loc-state').addEventListener('change', function() {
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

            // Reset lower selects
            document.getElementById('loc-municipality').innerHTML =
                '<option value="">-- Select Municipality --</option>';
            document.getElementById('loc-barangay').innerHTML = '<option value="">-- Select Barangay --</option>';
        });

        // On city (province) change, populate municipalities
        document.getElementById('loc-city').addEventListener('change', function() {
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

            // Reset barangays
            document.getElementById('loc-barangay').innerHTML = '<option value="">-- Select Barangay --</option>';
        });

        // On municipality change, populate barangays
        document.getElementById('loc-municipality').addEventListener('change', function() {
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
    </script>
</body>

</html>
