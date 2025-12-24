import getters from './getters';
import actions from './actions';
import mutations from './mutations';

const defaultState = {
    theme_mode: 'light',
    is_draw_menu: false,
    is_click_search: false,
    is_profile_menu: false,
    lang: 'en',
    verify_type: null,
    reset_otp: null,
    mo_money_qrcode: "",
    modals : {
        loginModal: null,
        registerModal: null,
        forgotPasswordModal: null,
        registerSuccessModal: null,
        resetSuccessModal: null,
        changePasswordModal: null,
        resetPasswordModal: null,
        verifyOtpModal: null,
        redeemGiftCardModal: null,
        redeemAllGiftCardModal: null,
        redeemSuccessModal: null,
        paymentModal: null,
        moMoneyQrModal: null,
    },
    modal_info: {
        is_show: false,
        name: null,
    }
};

export default {
  state: defaultState,
  getters,
  actions,
  mutations,
};
