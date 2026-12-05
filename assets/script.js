const dimensionUnit = document.getElementById('dimension_unit');
const dimensionLabels = document.querySelectorAll('.dimension-label');
const form = document.querySelector('form');
const feedback = document.getElementById('feedback');
const supportedCurrencies = ['USD', 'CAD', 'AUD', 'EUR', 'GBP', 'INR', 'PHP'];

dimensionUnit.addEventListener('change', () => {
    dimensionLabels.forEach((label) => {
        label.textContent = dimensionUnit.value;
    });
});

function formatWeight(value) {
    return value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function showError(fieldName, message) {
    const field = document.getElementById(fieldName);
    const error = document.createElement('p');
    error.className = 'error';
    error.id = `${fieldName}-error`;
    error.textContent = message;
    field.insertAdjacentElement('afterend', error);

    const descriptions = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
    descriptions.push(error.id);
    field.setAttribute('aria-describedby', descriptions.join(' '));
}

function clearFeedback() {
    feedback.replaceChildren();
    form.querySelectorAll('.error').forEach((error) => error.remove());
    form.querySelectorAll('[aria-describedby]').forEach((field) => {
        const descriptions = field.getAttribute('aria-describedby')
            .split(/\s+/)
            .filter((id) => !id.endsWith('-error'));
        if (descriptions.length) {
            field.setAttribute('aria-describedby', descriptions.join(' '));
        } else {
            field.removeAttribute('aria-describedby');
        }
    });
}

function showAlert() {
    const alert = document.createElement('p');
    alert.className = 'alert';
    alert.setAttribute('role', 'alert');
    alert.textContent = 'Please check the highlighted fields and try again.';
    feedback.append(alert);
}

function calculate() {
    clearFeedback();

    const values = Object.fromEntries(new FormData(form).entries());
    const errors = {};
    const numericFields = ['length', 'width', 'height', 'divisor', 'rate'];

    numericFields.forEach((name) => {
        const value = Number(values[name]);
        if (values[name] === '' || !Number.isFinite(value)) {
            errors[name] = 'Enter a valid number.';
        } else if (name === 'rate' ? value < 0 : value <= 0) {
            errors[name] = name === 'rate' ? 'Rate cannot be negative.' : 'This value must be greater than zero.';
        }
    });

    let actualWeightKg = null;
    if (values.actual_weight !== '') {
        const actualWeight = Number(values.actual_weight);
        if (!Number.isFinite(actualWeight)) {
            errors.actual_weight = 'Enter a valid number or leave actual weight blank.';
        } else if (actualWeight <= 0) {
            errors.actual_weight = 'Actual weight must be greater than zero.';
        } else {
            actualWeightKg = values.weight_unit === 'lb' ? actualWeight * 0.45359237 : actualWeight;
        }
    }

    if (!['cm', 'in'].includes(values.dimension_unit)) {
        errors.dimension_unit = 'Choose cm or in.';
    }
    if (!['kg', 'lb'].includes(values.weight_unit)) {
        errors.weight_unit = 'Choose kg or lb.';
    }
    if (!supportedCurrencies.includes(values.currency)) {
        errors.currency = 'Choose a supported currency.';
    }

    if (Object.keys(errors).length) {
        showAlert();
        Object.entries(errors).forEach(([name, message]) => showError(name, message));
        return;
    }

    const dimensionFactor = values.dimension_unit === 'in' ? 2.54 : 1;
    const volumetricWeight = (
        Number(values.length) * dimensionFactor
        * Number(values.width) * dimensionFactor
        * Number(values.height) * dimensionFactor
    ) / Number(values.divisor);
    const chargeableWeight = actualWeightKg === null
        ? volumetricWeight
        : Math.max(volumetricWeight, actualWeightKg);
    const deliveryCost = chargeableWeight * Number(values.rate);

    if (!Number.isFinite(volumetricWeight) || !Number.isFinite(chargeableWeight)) {
        showAlert();
        showError('length', 'Measurements are too large to calculate.');
        return;
    }
    if (!Number.isFinite(deliveryCost)) {
        showAlert();
        showError('rate', 'Rate is too large to calculate.');
        return;
    }

    const result = document.createElement('div');
    result.className = 'result';
    result.setAttribute('aria-live', 'polite');
    result.innerHTML = `
        <h2>Estimated delivery cost</h2>
        <p class="price"></p>
        <div class="breakdown">
            <div><span>Volumetric weight</span><strong>${formatWeight(volumetricWeight)} kg</strong></div>
            <div><span>Actual weight</span><strong>${actualWeightKg === null ? 'Not provided' : `${formatWeight(actualWeightKg)} kg`}</strong></div>
            <div><span>Chargeable weight</span><strong>${formatWeight(chargeableWeight)} kg</strong></div>
        </div>`;
    result.querySelector('.price').textContent = `${values.currency} ${formatWeight(deliveryCost)}`;
    feedback.append(result);
}

form.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && event.target instanceof HTMLInputElement) {
        event.preventDefault();
        calculate();
    }
});
form.querySelector('button').addEventListener('click', calculate);
