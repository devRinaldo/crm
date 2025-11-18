document.addEventListener('DOMContentLoaded', () => {
    const itemsTable = document.querySelector('.items-table');
    if (!itemsTable) {
        return;
    }

    const products = JSON.parse(itemsTable.dataset.products || '[]');
    const addItemButton = document.getElementById('add-item');
    const itemsBody = document.getElementById('items-body');
    const totalElement = document.getElementById('quote-total');

    const productOptions = ['<option value="">Personalizado</option>']
        .concat(products.map((product) => `<option value="${product.id}" data-price="${product.unit_price}">${product.name}</option>`))
        .join('');

    const formatCurrency = (value) => new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value || 0);

    const updateTotals = () => {
        let total = 0;
        itemsBody.querySelectorAll('tr').forEach((row) => {
            const subtotalDisplay = row.querySelector('.item-subtotal-display');
            const subtotalRaw = subtotalDisplay.dataset.value ? parseFloat(subtotalDisplay.dataset.value) : 0;
            total += subtotalRaw;
        });
        totalElement.textContent = formatCurrency(total);
    };

    const createRow = () => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <select name="item_product_id[]" class="item-product">
                    ${productOptions}
                </select>
            </td>
            <td>
                <input type="text" name="item_description[]" required>
            </td>
            <td>
                <input type="number" name="item_quantity[]" class="item-quantity" min="0" step="0.01" value="1">
            </td>
            <td>
                <input type="number" name="item_unit_price[]" class="item-unit-price" min="0" step="0.01" value="0.00">
            </td>
            <td>
                <input type="text" readonly class="item-subtotal-display" data-value="0">
            </td>
            <td>
                <button type="button" class="remove-item">✕</button>
            </td>
        `;

        itemsBody.appendChild(row);
        refreshRow(row);
    };

    const refreshRow = (row) => {
        const quantityField = row.querySelector('.item-quantity');
        const unitPriceField = row.querySelector('.item-unit-price');
        const subtotalDisplay = row.querySelector('.item-subtotal-display');

        const calc = () => {
            const quantity = parseFloat(quantityField.value) || 0;
            const unitPrice = parseFloat(unitPriceField.value) || 0;
            const subtotal = quantity * unitPrice;
            subtotalDisplay.value = formatCurrency(subtotal);
            subtotalDisplay.dataset.value = subtotal.toFixed(2);
            updateTotals();
        };

        quantityField.addEventListener('input', calc);
        unitPriceField.addEventListener('input', calc);
        calc();
    };

    itemsBody.addEventListener('change', (event) => {
        if (event.target.classList.contains('item-product')) {
            const selected = event.target.options[event.target.selectedIndex];
            const price = parseFloat(selected.dataset.price) || 0;
            const row = event.target.closest('tr');
            const descriptionField = row.querySelector('input[name="item_description[]"]');
            const unitPriceField = row.querySelector('.item-unit-price');

            if (selected.value) {
                descriptionField.value = selected.textContent;
                unitPriceField.value = price.toFixed(2);
            }

            const eventInput = new Event('input');
            unitPriceField.dispatchEvent(eventInput);
        }
    });

    itemsBody.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-item')) {
            event.preventDefault();
            event.target.closest('tr').remove();
            updateTotals();
        }
    });

    addItemButton.addEventListener('click', () => {
        createRow();
    });

    createRow();
});
