export default {
    setThemeMode: (context, mode) => {
        context.commit('SET_THEME_MODE', mode);
    },
    toggleThemeMode: (context) => {
        context.commit('TOGGLE_THEME_MODE');
    },
    setLang:(context, lang) => {
        context.commit('SET_LANG', lang);
    },
    setDrawMenu: (context, is_active) => {
        context.commit('SET_DRAWER_MENU', is_active);
    },
    setClickSearch: (context, is_active) => {
        context.commit('SET_CLICK_SEARCH', is_active);
    },
    toggleSearchBox: (context) => {
        context.commit('TOGGLE_SEARCH_BOX');
    }
    ,toggleDrawMenu: (context) => {
        context.commit('TOGGLE_DRAWER_MENU');
    },
    toggleProfileMenu: (context) => {
        context.commit('TOGGLE_PROFILE_MENU');
    },
    setModal: (context, data) => {
        context.commit('SET_MODAL', data);
    },
    setIsShowModal: (context, data) => {
        context.commit('SET_IS_SHOW_MODAL', data);
    },
    setVerifyType: (context, data) => {
        context.commit('SET_VERIFY_TYPE', data);
    },
    setResetOtp: (context, data) => {
        context.commit('SET_RESET_OTP', data);
    },
    setMoMoneyQrCode: (context, qr_code) => {
        context.commit('SET_MO_MONEY_QR', qr_code);
    },
};
