const dimensionUnit = document.getElementById('dimension_unit');
const dimensionLabels = document.querySelectorAll('.dimension-label');

dimensionUnit.addEventListener('change', () => {
    dimensionLabels.forEach((label) => {
        label.textContent = dimensionUnit.value;
    });
});
