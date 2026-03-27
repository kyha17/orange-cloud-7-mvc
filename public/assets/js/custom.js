const PREFECTURE = {
    1: '北海道', 2: '青森県', 3: '岩手県', 4: '宮城県',
    5: '秋田県', 6: '山形県', 7: '福島県', 8: '茨城県',
    9: '栃木県', 10: '群馬県', 11: '埼玉県', 12: '千葉県',
    13: '東京都', 14: '神奈川県', 15: '新潟県', 16: '富山県',
    17: '石川県', 18: '福井県', 19: '山梨県', 20: '長野県',
    21: '岐阜県', 22: '静岡県', 23: '愛知県', 24: '三重県',
    25: '滋賀県', 26: '京都府', 27: '大阪府', 28: '兵庫県',
    29: '奈良県', 30: '和歌山県', 31: '鳥取県', 32: '島根県',
    33: '岡山県', 34: '広島県', 35: '山口県', 36: '徳島県',
    37: '香川県', 38: '愛媛県', 39: '高知県', 40: '福岡県',
    41: '佐賀県', 42: '長崎県', 43: '熊本県', 44: '大分県',
    45: '宮崎県', 46: '鹿児島県', 47: '沖縄県'
};

document.addEventListener('DOMContentLoaded', () => {
    const zipInput = document.getElementById('zip-code');
    const citySelect = document.getElementById('city');
    const addressInput = document.getElementById('address-specific');

    handleInputColorReset();

    renderPrefectures(citySelect, OLD_CITY);

    updateInputStyle(citySelect);
    updateInputStyle(addressInput);

    if (!zipInput) return;

    let timeout = null;

    zipInput.addEventListener('input', () => {
        clearTimeout(timeout);

        timeout = setTimeout(() => {
            handleZipChange(zipInput.value.trim(), citySelect, addressInput);
        }, 400);
    });
});

document.getElementById('search').addEventListener('click', function () {
    const zipInput = document.getElementById('zip-code');
    const citySelect = document.getElementById('city');
    const addressInput = document.getElementById('address-specific');

    const postCode = zipInput.value.trim();

    if (!postCode) return;

    handleZipChange(postCode, citySelect, addressInput);

    document.getElementById('city').scrollIntoView({
        behavior: 'smooth',
    });
});

function renderPrefectures(selectEl, selectedValue = '') {
    selectEl.innerHTML = '<option value="">該当する都道府県を選択</option>';

    Object.entries(PREFECTURE).forEach(([key, value]) => {
        const option = document.createElement('option');
        option.value = key;
        option.textContent = value;

        if (key == selectedValue) {
            option.selected = true;
        }

        selectEl.appendChild(option);
    });
}

function handleZipChange(postCode, citySelect, addressInput) {
    if (!postCode) {
        if (OLD_CITY) {
            renderPrefectures(citySelect, OLD_CITY);
            updateInputStyle(citySelect);
            return;
        }

        resetAll(citySelect, addressInput);
        return;
    }

    fetch(`https://zipcloud.ibsnet.co.jp/api/search?zipcode=${postCode}`)
        .then(res => res.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">該当する都道府県を選択</option>';

            if (!data.results) {
                resetAll(citySelect, addressInput);
                return;
            }

            const item = data.results[0];

            const key = getPrefectureKey(item.address1);

            if (key) {
                const option = document.createElement('option');
                
                option.value = key;
                option.textContent = item.address1;

                citySelect.appendChild(option);

                citySelect.value = key;

                citySelect.style.pointerEvents = 'none';

                updateInputStyle(citySelect);
            }

            const fullAddress = (item.address2 || '') + (item.address3 || '');

            addressInput.value = fullAddress;
            updateInputStyle(addressInput);
        })
        .catch(() => {
            resetAll(citySelect, addressInput);
        });
}

function resetAll(citySelect, addressInput) {
    renderPrefectures(citySelect, OLD_CITY);

    citySelect.style.pointerEvents = '';
    citySelect.style.backgroundColor = '';
    citySelect.value = '';

    addressInput.value = '';

    updateInputStyle(citySelect);
    updateInputStyle(addressInput);
}

function getPrefectureKey(name) {
    return Object.keys(PREFECTURE)
        .find(key => PREFECTURE[key] === name);
}

function handleInputColorReset() {
    const inputs = document.querySelectorAll('.color-input-red, .color-select-red');

    inputs.forEach(input => {
        updateInputStyle(input);

        const handler = function () {
            updateInputStyle(this);
        };

        input.addEventListener('input', handler);
        input.addEventListener('change', handler);
    });
}

function updateInputStyle(el) {
    if (el.value && el.value.trim() !== '') {
        el.classList.remove('color-input-red', 'color-select-red');
        el.style.backgroundColor = '#fff';
        el.style.color = '#4A4A4A';
    } else {
        el.classList.remove('color-input-red', 'color-select-red');
        el.classList.add(el.tagName === 'SELECT' ? 'color-select-red' : 'color-input-red');
        el.style.backgroundColor = '';
        el.style.color = '';
    }
}

(function () {
    function toggleCreditFields() {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        const isCredit = selected && selected.value === 'credit_card';

        const fields = document.querySelectorAll('.credit-field');

        fields.forEach(field => {
            if (isCredit) {
                field.disabled = false;
                updateInputStyle(field);
            } else {
                field.disabled = true;
                field.value = '';

                field.classList.remove('color-input-red', 'color-select-red');
                field.classList.add(field.tagName === 'SELECT' ? 'color-select-red' : 'color-input-red');

                field.style.backgroundColor = '';
                field.style.color = '';
            }
        });
    }

    window.addEventListener('load', () => {
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', toggleCreditFields);
        });

        toggleCreditFields();
    });
})();