import { Controller } from '@hotwired/stimulus';

/*
* The following line makes this controller "lazy": it won't be downloaded until needed
* See https://symfony.com/bundles/StimulusBundle/current/index.html#lazy-stimulus-controllers
*/

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static targets = ['buttonText', 'radio', 'modal']

    initialize() {
        // Called once when the controller is first instantiated (per element)

        // Here you can initialize variables, create scoped callables for event
        // listeners, instantiate external libraries, etc.
        // this._fooBar = this.fooBar.bind(this)
    }

    connect() {
        this.updateName();

        if (this.hasModalTarget) {
            this.modalTarget.addEventListener('cancel', (e) => e.preventDefault());

            const hasSelectedTeam = this.radioTargets.some(radio => radio.checked);
            if (!hasSelectedTeam) {
                this.modalTarget.showModal();
            }
        }
    }

    updateName() {
        if (!this.hasButtonTextTarget) return;

        const selectedRadio = this.radioTargets.find(radio => radio.checked);

        if (selectedRadio) {
            const teamName = selectedRadio.closest('label').querySelector('.team-name').textContent;
            this.buttonTextTarget.textContent = teamName;
        }
    }

    disconnect() {
        // Called anytime its element is disconnected from the DOM
        // (on page change, when it's removed from or moved in the DOM, etc.)

        // Here you should remove all event listeners added in "connect()"
        // this.fooTarget.removeEventListener('click', this._fooBar)
    }
}
