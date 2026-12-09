document.addEventListener('DOMContentLoaded', () => {
    const type = document.getElementById('donationType');
    const money = document.getElementById('moneyFields');
    const clothes = document.getElementById('clothesFields');

    function toggleDonationFields() {
        if (!type || !money || !clothes) return;
        const isMoney = type.value === 'dana';
        money.hidden = !isMoney;
        clothes.hidden = isMoney;
        const amount = money.querySelector('[name="amount"]');
        const clothing = clothes.querySelector('[name="clothing_type"]');
        const quantity = clothes.querySelector('[name="quantity"]');
        if (amount) amount.required = isMoney;
        if (clothing) clothing.required = !isMoney;
        if (quantity) quantity.required = !isMoney;
    }

    if (type) {
        type.addEventListener('change', toggleDonationFields);
        toggleDonationFields();
    }
});
