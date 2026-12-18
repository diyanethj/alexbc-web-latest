(function () {
    'use strict';
    const input = document.getElementById('popupUploads');
    if (!input) return;

    const form = input.closest('form');
    const list = document.getElementById('popupGalleryList');
    const status = document.getElementById('popupUploadStatus');
    const csrf = form.querySelector('input[name="csrf"]');
    let uploading = false;

    function makeLabel(text, className) {
        const label = document.createElement('label');
        if (className) label.className = className;
        const span = document.createElement('span');
        span.textContent = text;
        label.append(span);
        return label;
    }

    function addImageRow(path, order) {
        const empty = document.querySelector('.popup-empty');
        if (empty) empty.remove();
        const row = document.createElement('article');
        row.className = 'popup-gallery-row';

        const preview = document.createElement('img');
        preview.src = '../' + path;
        preview.alt = 'Popup image preview';
        row.append(preview);

        const controls = document.createElement('div');
        controls.className = 'popup-gallery-controls';

        const showLabel = makeLabel('Show this image');
        const show = document.createElement('input');
        show.type = 'checkbox';
        show.name = 'popup_show[' + path + ']';
        show.value = '1';
        show.checked = false;
        showLabel.prepend(show);
        controls.append(showLabel);

        const orderLabel = makeLabel('Order', 'popup-order-field');
        const orderInput = document.createElement('input');
        orderInput.type = 'number';
        orderInput.min = '1';
        orderInput.max = '999';
        orderInput.name = 'popup_order[' + path + ']';
        orderInput.value = String(order);
        orderLabel.append(orderInput);
        controls.append(orderLabel);

        const removeLabel = makeLabel('Remove from slideshow', 'popup-remove-field');
        const remove = document.createElement('input');
        remove.type = 'checkbox';
        remove.name = 'popup_remove[' + path + ']';
        remove.value = '1';
        removeLabel.prepend(remove);
        controls.append(removeLabel);

        row.append(controls);
        list.append(row);
    }

    input.addEventListener('change', async function () {
        const files = Array.from(input.files || []);
        input.value = '';
        if (!files.length) return;
        uploading = true;
        let complete = 0;

        for (const file of files) {
            if (file.size > 5 * 1024 * 1024) {
                status.textContent = file.name + ' is larger than 5 MB and was skipped.';
                continue;
            }
            status.textContent = 'Uploading ' + (complete + 1) + ' of ' + files.length + ': ' + file.name;
            const data = new FormData();
            data.append('csrf', csrf.value);
            data.append('form_action', 'upload_image');
            data.append('popup_upload', file);
            try {
                const response = await fetch('appearance.php', { method: 'POST', body: data, credentials: 'same-origin' });
                const result = await response.json();
                if (!response.ok || !result.ok) throw new Error(result.error || 'Upload failed.');
                addImageRow(result.path, result.order);
                complete++;
            } catch (error) {
                status.textContent = error.message || 'Upload failed. Please refresh and try again.';
            }
        }

        uploading = false;
        if (complete) status.textContent = complete + (complete === 1 ? ' image uploaded. Set its order and visibility, then save the slideshow.' : ' images uploaded. Set their order and visibility, then save the slideshow.');
    });

    form.addEventListener('submit', function (event) {
        if (!uploading) return;
        event.preventDefault();
        status.textContent = 'Please wait for image uploads to finish before saving.';
    });
})();
