<style>
    .type-row .components {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 20px;
        width: 100%;
    }

    .type-row .personal,
    .type-row .business {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .type-row input[type="checkbox"] {
        /* remove margin, we'll handle spacing with flex */
        margin: 0;
    }

    .type-row label {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        /* makes the text clickable */
    }

    .type-row p {
        margin: 0;
        font-weight: 500;
    }
</style>
<label for="" style="font-weight: lighter; font-size: 10px;">BASIC INFO</label>
<div class="row">
    {{-- TYPE --}}
    <div class="type-row">
        <div class="components checkout__input">
            <p>Type<span>*</span></p>
            <div class="personal">
                <label>
                    <input type="checkbox" id="personal">
                    Personal
                </label>
            </div>
            <div class="business">
                <label>
                    <input type="checkbox" id="business">
                    Business
                </label>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- FULLNAME --}}
    <div class="col-lg-6">
        <div class="checkout__input">
            <p>Full Name<span>*</span></p>
            <input type="text" name="fullname">
        </div>
    </div>

    {{-- TIN --}}
    <div class="col-lg-6">
        <div class="checkout__input" id="ifPersonal">
            <p>TIN<span>*</span></p>
            <input type="text">
        </div>
        <div class="checkout__input" id="ifBusiness">
            <p>TIN & Branch Code<span>*</span></p>
            <input type="text">
        </div>
    </div>
</div>
<div class="ifPersonalDescription">
    Please Input a 9 digit number
</div>
<div class="ifBusinessDescription">
    For corporate TIN: only 9 numeric characters;
    For Branch TIN: only 13-15 characters, including 9 numeric characters as TIN, "-", and 3-5 numeric
    characters as branch code (eg: xxxxxxxxx-xxx)
</div>
<hr>
<label for="" style="font-weight: lighter; font-size: 10px;">ADDRESS INFO</label>
<br>
{{-- REGION --}}
<div class="checkout__input">
    <label for="loc-state">State (Region)</label>
    <select id="loc-state" name="invoiceRegion">
        <option value="">-- Select State (Region) --</option>
    </select>
</div>
{{-- PROVINCE --}}
<div class="checkout__input">
    <label for="loc-city">City (Province)</label>
    <select id="loc-city" name="invoiceProvince">
        <option value="">-- Select City (Province) --</option>
    </select>
</div>
{{-- CITY --}}
<div class="checkout__input">
    <label for="loc-municipality">Municipality</label>
    <select id="loc-municipality" name="invoiceMunicipality">
        <option value="">-- Select Municipality --</option>
    </select>
</div>
{{-- BARANGAY --}}
<div class="checkout__input">
    <label for="loc-barangay">Barangay</label>
    <select id="loc-barangay" name="invoiceBarangay">
        <option value="">-- Select Barangay --</option>
    </select>
</div>
{{-- POSTCODE / ZIP --}}
<div class="checkout__input">
    <p>Postal<span>*</span></p>
    <input type="text" name="invoicePostal">
</div>
{{-- STREET NAME, BUILDING, HOUSE NO. --}}
<div class="checkout__input">
    <p>Street name, Building, House No.<span>*</span></p>
    <input type="text" name="invoiceAddress">
</div>

<div style="font-weight: lighter; font-size: 10px;" class="checkout__input">
    <label for="">DESCLAIMER</label>

    <p style="font-weight: lighter; font-size: 10px;">- E-invoice will be issued by the relevant third party entity,
        wherever applicable.</p>
    <p style="font-weight: lighter; font-size: 10px;">- This order's delivery information will be used to issue the
        e-invoice, if no other invoicing information is
        indicated above</p>
    <p style="font-weight: lighter; font-size: 10px;">- Please note that if the tax code is entered incorrectly, the
        exported invoice will not have the buyer's tax
        code to ensure the legitimacy of the invoice</p>
</div>

<div class="checkout__input__checkbox">
    <input type="checkbox"> <span>I consent <a href="{{ route('welcome.index') }}">{{ env('APP_NAME') }}
            {{ env('APP_BUS') }}
            {{ env('APP_DEP') }}</a> and other third parties to process my personal data according to <a
            href="">{{ env('APP_NAME') }}
            {{ env('APP_BUS') }}
            {{ env('APP_DEP') }} Privacy Policy</a></span>

    <button type="button">SUBMIT REQUEST</button>
</div>

<script src="{{ asset('js/CountryState2.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const personalCheckbox = document.getElementById('personal');
        const businessCheckbox = document.getElementById('business');

        const personalDesc = document.querySelector('.ifPersonalDescription');
        const businessDesc = document.querySelector('.ifBusinessDescription');

        const personalInput = document.getElementById('ifPersonal');
        const businessInput = document.getElementById('ifBusiness');

        // Hide descriptions and inputs by default
        personalDesc.style.display = 'none';
        businessDesc.style.display = 'none';
        personalInput.style.display = 'none';
        businessInput.style.display = 'none';

        function handleCheckboxChange(e) {
            if (e.target === personalCheckbox && personalCheckbox.checked) {
                businessCheckbox.checked = false; // uncheck other
                personalDesc.style.display = 'block';
                businessDesc.style.display = 'none';
                personalInput.style.display = 'block';
                businessInput.style.display = 'none';
            } else if (e.target === businessCheckbox && businessCheckbox.checked) {
                personalCheckbox.checked = false; // uncheck other
                personalDesc.style.display = 'none';
                businessDesc.style.display = 'block';
                personalInput.style.display = 'none';
                businessInput.style.display = 'block';
            } else {
                // If user unchecks the only checked box
                personalDesc.style.display = 'none';
                businessDesc.style.display = 'none';
                personalInput.style.display = 'none';
                businessInput.style.display = 'none';
            }
        }

        // Attach change events
        personalCheckbox.addEventListener('change', handleCheckboxChange);
        businessCheckbox.addEventListener('change', handleCheckboxChange);
    });
</script>
