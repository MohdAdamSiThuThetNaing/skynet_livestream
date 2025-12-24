import Vue from 'vue'
import VueI18n from 'vue-i18n';
import en from './en.json';
import my from './my.json';

Vue.use(VueI18n);

const i18n = new VueI18n({
    locale: localStorage.getItem('skynetplus.userLang') ? localStorage.getItem('skynetplus.userLang') : 'my', // set locale
    messages: {en,my},
});

Vue.prototype.$locale = {
    change(lang) {
        VueI18n.locale = lang
    },
    current() {
        return VueI18n.locale
    }
};

export default i18n
