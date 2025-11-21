import './bootstrap';
<<<<<<< HEAD

/**
 * Daudzuma maiņa (+/-)
 */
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

/**
 * Tagu autocomplete + dzēšana
 */
document.addEventListener('DOMContentLoaded', () => {
    const tagList = document.getElementById('tag-list');
    const input = document.getElementById('tag-input');
    const results = document.getElementById('autocomplete-results');
    const hidden = document.getElementById('tags-hidden');
    const productId = document.getElementById('update-form').action.split('/').pop();
    const form = document.getElementById('update-form');

    let selectedTags = Array.from(tagList.querySelectorAll('.tag-item'))
        .map(el => el.firstChild.textContent.trim());

    function renderHidden() {
        hidden.value = JSON.stringify(selectedTags);
    }
    renderHidden();

    // Ensure hidden input is updated before submit
    form.addEventListener('submit', () => {
        renderHidden();
    });

    // DELETE birka ar servera pieprasījumu
    tagList.addEventListener('click', async e => {
        if (e.target.classList.contains('remove-tag')) {
            e.preventDefault();
            const tagName = e.target.dataset.tag;

            try {
                const res = await fetch(`/products/${productId}/tags/remove`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ tag: tagName })
                });

                const data = await res.json();
                if (data.success) {
                    selectedTags = selectedTags.filter(t => t !== tagName);
                    e.target.parentElement.remove();
                    renderHidden();
                } else {
                    alert('Neizdevās noņemt birku');
                }
            } catch (error) {
                alert('Servera kļūda: ' + error.message);
            }
        }
    });

    // AUTOCOMPLETE meklēšana
    input.addEventListener('input', async () => {
        const q = input.value.trim();
        if (q.length < 2) {
            results.innerHTML = '';
            return;
        }
        try {
            const res = await fetch(`/tags/search?q=${encodeURIComponent(q)}`);
            const tags = await res.json();
            results.innerHTML = '';
            tags.forEach(name => {
                const li = document.createElement('li');
                li.textContent = name;
                li.addEventListener('click', () => {
                    addTag(name);
                    results.innerHTML = '';
                    input.value = '';
                });
                results.appendChild(li);
            });
        } catch (error) {
            console.error('Autocomplete kļūda:', error);
        }
    });

    // Enter pievieno birku
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && input.value.trim() !== '') {
            e.preventDefault();
            addTag(input.value.trim());
            results.innerHTML = '';
            input.value = '';
        }
    });

    function addTag(name) {
        if (selectedTags.includes(name)) return;
        selectedTags.push(name);

        const span = document.createElement('span');
        span.className = 'tag-item';
        span.textContent = name + ' ';
        const btn = document.createElement('button');
        btn.textContent = '×';
        btn.type = 'button';
        btn.className = 'remove-tag';
        btn.dataset.tag = name;
        span.appendChild(btn);
        tagList.appendChild(span);

        renderHidden();
    }
});
=======
>>>>>>> 1aeead6264c7e71d4b8455c93ba195d66e41dec4
