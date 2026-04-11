import './bootstrap';
import './function';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('modal', {
    active: null,
    data: {},   // 🔥 jangan null

    open(name, data = {}) {
        this.active = name
        this.data = data ?? {}
    },

    close() {
        this.active = null
        this.data = {}
    }
})

Alpine.start();
