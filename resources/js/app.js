import './bootstrap';

window.changeQuantity = async function (productId, action) {
    try {
        const response = await fetch(`/products/${productId}/${action}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ amount: 1 })
        });

        if (!response.ok) {
            throw new Error('Server error');
        }

        const data = await response.json();

        if (data.success) {
            document.getElementById(`quantity-${productId}`).textContent = data.quantity;
        } else {
            alert(data.message ?? 'Neizdevās atjaunināt daudzumu');
        }
    } catch (error) {
        alert('Neizdevās atjaunināt daudzumu: ' + error.message);
    }
};