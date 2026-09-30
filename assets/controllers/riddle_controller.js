import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'riddlesJson',
        'riddlesList',
        'riddleModal',
        'riddleType'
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
    }

    openModal(event) {
        const index = event.currentTarget.dataset.index;
        const form = this.riddleModalTarget.querySelector('form');

        form.reset();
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
            }
        } else {
            this.editIndexValue = -1;
            this.riddleTypeTarget.value = 'textfield';
        }

        this.changeType();
        this.riddleModalTarget.showModal();
    }

    changeType() {
        const type = this.riddleTypeTarget.value;
        const textBlock = this.element.querySelector('.textfield_block');
        const multipleBlock = this.element.querySelector('.multiple_block');

        textBlock.classList.add('hidden');
        multipleBlock.classList.add('hidden');

        if (type === 'textfield') {
            textBlock.classList.remove('hidden');
        } else if (type === 'multiple') {
            multipleBlock.classList.remove('hidden');
        }
    }

    addChoice(event, label = '', isTrue = false) {
        const container = this.element.querySelector('#multiple_answers_container');
        const checkedAttr = isTrue ? 'checked' : '';

        const choiceHTML = `
            <div class="flex gap-3 mb-2 qcm-choice-row items-center bg-base-100 p-2 pl-4 rounded-xl border-2 border-secondary/30 shadow-sm focus-within:border-secondary transition">
                <input type="text" class="w-full bg-transparent border-none focus:outline-none focus:ring-0 text-base-content qcm-label font-bold placeholder-base-content/40" placeholder="Nouvelle proposition..." value="${label}" required>

                <div class="flex items-center gap-2 border-l-2 border-base-200 pl-3">
                    <label class="cursor-pointer label flex gap-2">
                        <span class="label-text font-bold text-xs uppercase opacity-70">Correct</span>
                        <input type="checkbox" class="checkbox checkbox-success border-2 qcm-is-true" ${checkedAttr}>
                    </label>
                    <button type="button" class="btn btn-error btn-sm btn-circle btn-ghost text-error" onclick="this.closest('.qcm-choice-row').remove()" title="Supprimer la proposition">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', choiceHTML);
    }


}
