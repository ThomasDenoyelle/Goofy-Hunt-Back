import { Controller } from '@hotwired/stimulus';
import Sortable from 'sortablejs';
import { ulid } from 'ulid';

export default class extends Controller {
    static targets = [
        'riddlesJson',
        'riddlesList',
        'riddleModal',
        'riddleType',
        'qrInput',
        'qrCanvas',
        'qrViewModal',
        'qrViewTitle',
        'qrViewValue',
        'qrViewCanvas',
        'qrDownloadBtn',
        'placePhoto',
        'photoPreview',
        'photoPreviewContainer',
        'huntForm'
    ];

    static values = {
        items: { type: Array, default: [] },
        editIndex: { type: Number, default: -1 }
    };

    connect() {
        this.riddleTypeTarget.addEventListener('change', this.changeType.bind(this));
        const addChoiceBtn = this.element.querySelector('#add_choice_button');
        if (addChoiceBtn) {
            addChoiceBtn.addEventListener('click', this.addChoice.bind(this));
        }
        this.photoFiles = new Map();
    }

    regenerateQrValue() {
        this.qrInputTarget.value = ulid();
        this.updateQrPreview();
    }

    updateQrPreview() {
        const text = this.qrInputTarget.value.trim() || ' ';
        QRCode.toCanvas(this.qrCanvasTarget, text, {
            width: 180,
            margin: 2,
            errorCorrectionLevel: 'H'
        });
    }

    openModal(event) {
        const index = event.currentTarget.dataset.index;
        const form = this.riddleModalTarget.querySelector('form');
        form.reset();
        this.placePhotoTarget.value = '';
        this.photoPreviewContainerTarget.classList.add('hidden');
        this.photoPreviewTarget.removeAttribute('src');
        this.element.querySelector('#multiple_answers_container').innerHTML = '';

        if (index !== undefined) {
            this.editIndexValue = parseInt(index, 10);
            const item = this.itemsValue[this.editIndexValue];
            this.riddleTypeTarget.value = item.type;
            this.element.querySelector('#riddle_question').value = item.question;
            this.element.querySelector('#riddle_penality').value = item.penality;
            this.element.querySelector('#riddle_address').value = item.address;
            this.element.querySelector('#riddle_ville').value = item.city;
            this.element.querySelector('#riddle_postal').value = item.postal;
            this.element.querySelector('#place_description').value = item.description;

            if (item.type === 'textfield') {
                this.element.querySelector('#riddle_answer').value = item.answer;
            } else if (item.type === 'multiple' && item.choices) {
                item.choices.forEach(c => this.addChoice(null, c.label, c.isTrue));
            } else if (item.type === 'qr') {
                this.qrInputTarget.value = item.qrCodeValue || ulid();
            }
        } else {
            this.editIndexValue = -1;
            this.riddleTypeTarget.value = 'textfield';
            this.qrInputTarget.value = ulid();
        }

        this.changeType();
        this.riddleModalTarget.showModal();
    }

    changeType() {
        const type = this.riddleTypeTarget.value;
        const textBlock = this.element.querySelector('.textfield_block');
        const multipleBlock = this.element.querySelector('.multiple_block');
        const qrBlock = this.element.querySelector('.qr_block');
        const riddleAnswer = this.element.querySelector('#riddle_answer');
        const qcmInputs = this.element.querySelectorAll('.qcm-label');

        textBlock.classList.add('hidden');
        multipleBlock.classList.add('hidden');
        qrBlock.classList.add('hidden');

        if (riddleAnswer) riddleAnswer.required = false;
        this.qrInputTarget.required = false;
        qcmInputs.forEach(input => input.required = false);

        if (type === 'textfield') {
            textBlock.classList.remove('hidden');
            if (riddleAnswer) riddleAnswer.required = true;
        } else if (type === 'multiple') {
            multipleBlock.classList.remove('hidden');
            qcmInputs.forEach(input => input.required = true);
        } else if (type === 'qr') {
            qrBlock.classList.remove('hidden');
            if (!this.qrInputTarget.value) {
                this.qrInputTarget.value = ulid();
            }
            this.updateQrPreview();
        }
    }

    addChoice(event, label = '', isTrue = false) {
        const container = this.element.querySelector('#multiple_answers_container');
        const checkedAttr = isTrue ? 'checked' : '';
        const choiceHTML = `
            <div class="flex gap-3 mb-2 qcm-choice-row items-center bg-base-100 p-2 pl-4 rounded-xl border-2 border-secondary/30 shadow-sm focus-within:border-secondary transition">
                <input type="text" class="w-full bg-transparent border-none focus:outline-none focus:ring-0 text-base-content qcm-label font-bold placeholder-base-content/40" placeholder="Nouveau choix" value="${label}" required maxlength="100">
                <div class="flex items-center gap-2 border-l-2 border-base-200 pl-3">
                    <label class="cursor-pointer label flex gap-2">
                        <span class="label-text font-bold text-xs uppercase opacity-70">Correct</span>
                        <input type="checkbox" class="checkbox checkbox-success border-2 qcm-is-true" ${checkedAttr}>
                    </label>
                    <button type="button" class="btn btn-error btn-sm btn-circle btn-ghost text-error" onclick="this.closest('.qcm-choice-row').remove()" title="Supprimer le choix">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', choiceHTML);
    }

    saveRiddle(event) {
        event.preventDefault();
        const type = this.riddleTypeTarget.value;
        const newRiddle = {
            type: type,
            id: (this.editIndexValue !== -1) ? this.itemsValue[this.editIndexValue].id : null,
            question: this.element.querySelector('#riddle_question').value,
            penality: this.element.querySelector('#riddle_penality').value,
            address: this.element.querySelector('#riddle_address').value,
            city: this.element.querySelector('#riddle_ville').value,
            postal: this.element.querySelector('#riddle_postal').value,
            description: this.element.querySelector('#place_description').value,
            photoKey: (this.editIndexValue !== -1)
                ? this.itemsValue[this.editIndexValue].photoKey ?? null
                : null,
        };

        const selectedPhoto = this.placePhotoTarget.files[0];

        if (selectedPhoto) {
            newRiddle.photoKey = newRiddle.photoKey || ulid();
            this.photoFiles.set(newRiddle.photoKey, selectedPhoto);
        }

        if (type === 'textfield') {
            newRiddle.answer = this.element.querySelector('#riddle_answer').value;
        } else if (type === 'multiple') {
            newRiddle.choices = [];
            const rows = this.element.querySelectorAll('.qcm-choice-row');
            rows.forEach(row => {
                newRiddle.choices.push({
                    label: row.querySelector('.qcm-label').value,
                    isTrue: row.querySelector('.qcm-is-true').checked
                });
            });
        } else if (type === 'qr') {
            newRiddle.qrCodeValue = this.qrInputTarget.value;
        }

        let currentItems = [...this.itemsValue];
        if (this.editIndexValue === -1) {
            currentItems.push(newRiddle);
        } else {
            currentItems[this.editIndexValue] = newRiddle;
        }
        this.itemsValue = currentItems;
        this.riddleModalTarget.close();
    }

    showQrModal(event) {
        const index = parseInt(event.currentTarget.dataset.index, 10);
        const riddle = this.itemsValue[index];

        if (!riddle || riddle.type !== 'qr' || !this.hasQrViewModalTarget) return;

        const qrValue = riddle.qrCodeValue;

        if (this.hasQrViewTitleTarget) {
            this.qrViewTitleTarget.textContent = riddle.question;
        }

        const self = this;
        window.QRCode.toCanvas(this.qrViewCanvasTarget, qrValue, {
            width: 240,
            margin: 2,
            errorCorrectionLevel: 'H'
        }, function (error) {
            if (error) console.error(error);
            if (self.hasQrDownloadBtnTarget) {
                self.qrDownloadBtnTarget.href = self.qrViewCanvasTarget.toDataURL('image/png');
                self.qrDownloadBtnTarget.download = `qrcode-enigme-${index + 1}.png`;
            }
        });

        this.qrViewModalTarget.showModal();
    }

    deleteRiddle(event) {
        const index = event.currentTarget.dataset.index;
        let currentItems = [...this.itemsValue];
        const riddle = currentItems[index];
        if (riddle.photoKey) {
            this.photoFiles.delete(riddle.photoKey);
        }
        currentItems.splice(index, 1);
        this.itemsValue = currentItems;
    }

    previewPlacePhoto() {
        const file = this.placePhotoTarget.files[0];

        if (!file) {
            this.photoPreviewContainerTarget.classList.add('hidden');
            this.photoPreviewTarget.removeAttribute('src');
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Veuillez sélectionner une image JPEG, PNG ou WEBP.');
            this.placePhotoTarget.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Votre image ne doit pas dépasser 2 Mo.');
            this.placePhotoTarget.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = (event) => {
            this.photoPreviewTarget.src = event.target.result;
            this.photoPreviewContainerTarget.classList.remove('hidden');
        };

        reader.readAsDataURL(file);
    }

    preparePhotoUploads() {
        // Supprimer les anciens champs générés
        this.huntFormTarget.querySelectorAll('.riddle-photo-upload').forEach(input => {
            input.remove();
        });

        this.photoFiles.forEach((file, photoKey) => {
            const input = document.createElement('input');
            input.type = 'file';
            input.name = `riddle_photos[${photoKey}]`;
            input.classList.add('riddle-photo-upload', 'hidden');

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            input.files = dataTransfer.files;

            this.huntFormTarget.appendChild(input);
        });
    }

    initSortable() {
        if (this.sortableInstance) {
            this.sortableInstance.destroy();
        }
        this.sortableInstance = new Sortable(this.riddlesListTarget, {
            animation: 150,
            handle: '.drag-handle',
            filter: '.no-drag',
            preventOnFilter: false,
            onEnd: (evt) => {
                const oldIdx = evt.oldIndex - 1;
                const newIdx = evt.newIndex - 1;
                if (oldIdx === newIdx || oldIdx < 0 || newIdx < 0)
                    return;
                let currentItems = [...this.itemsValue];
                const [movedItem] = currentItems.splice(oldIdx, 1);
                currentItems.splice(newIdx, 0, movedItem);
                this.itemsValue = currentItems;
            }
        });
    }

    itemsValueChanged() {
        this.riddlesJsonTarget.value = JSON.stringify(this.itemsValue);
        this.riddlesListTarget.innerHTML = `
            <li class="p-4 pb-2 no-drag">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-bold uppercase opacity-60 tracking-wider">Énigmes (${this.itemsValue.length})</span>
                    <button type="button" class="btn btn-secondary gap-3" data-action="click->riddle#openModal">
                        <i class="fa-solid fa-plus"></i> Ajouter une énigme
                    </button>
                </div>
            </li>
        `;

        if (this.itemsValue.length === 0) {
            this.riddlesListTarget.insertAdjacentHTML('beforeend', '<li class="text-center text-sm opacity-60 pb-4 no-drag">Aucune énigme ajoutée</li>');
            return;
        }

        this.itemsValue.forEach((riddle, index) => {
            const typeLabel = riddle.type === 'multiple' ? 'QCM' : (riddle.type === 'qr' ? 'QR Code' : 'Texte');

            const qrButtonHtml = riddle.type === 'qr' ? `
                <button type="button" class="btn btn-sm btn-outline btn-secondary gap-1" data-action="click->riddle#showQrModal" data-index="${index}" title="Afficher le QR Code">
                    <i class="fa-solid fa-qrcode"></i>
                    <span class="hidden sm:inline">Afficher le QR code</span>
                </button>
            ` : '';

            const html = `
                <li class="list-row flex justify-between items-center bg-base-200 p-4 mx-4 mb-2 rounded-xl shadow-sm transition-all" data-id="${index}">
                    <div class="flex items-center gap-3">
                        <span class="drag-handle cursor-grab active:cursor-grabbing text-base-content/40 hover:text-base-content px-1">
                            <i class="fa-solid fa-grip-vertical"></i>
                        </span>
                        <div class="flex items-center gap-2">
                            <span class="badge badge-neutral font-bold">${index + 1}</span>
                            <span class="badge badge-primary">${typeLabel}</span>
                            <span class="font-bold text-base-content">${riddle.question}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        ${qrButtonHtml}
                        <button type="button" class="btn btn-sm btn-ghost text-primary" data-action="click->riddle#openModal" data-index="${index}" title="Modifier">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-ghost text-error" data-action="click->riddle#deleteRiddle" data-index="${index}" title="Supprimer">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </li>
            `;
            this.riddlesListTarget.insertAdjacentHTML('beforeend', html);
        });
        this.initSortable();
    }
}
