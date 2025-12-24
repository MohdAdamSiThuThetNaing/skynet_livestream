import Vue from 'vue';
import App from './components/App.vue';
import router from './routes';
import i18n from './lang/ui';
import store from './store';
import helper from './utils';
import './validators'
import './bootstrap';
import './toast';
import VueClipboard from 'vue-clipboard2'

window.Vue = Vue;

if (process.env.MIX_APP_ENV === 'production') {
    Vue.config.devtools = false;
    Vue.config.debug = false;
    Vue.config.silent = true;
}

Vue.config.errorHandler = function (err, vm, info) {
    console.error(err);
};

Vue.prototype.$http = axios.create();

Vue.use(VueClipboard);

Vue.mixin(helper);

new Vue({
    el: '#root',

    router,

    i18n,

    store,

    beforeCreate() {
        this.$store.commit('INITIALISE_SETTING_STORE');

        if (this.$store.getters.isAuthenticated) {
            this.$store.dispatch('userRequest');
        }
    },

    render: h => h(App)
});
