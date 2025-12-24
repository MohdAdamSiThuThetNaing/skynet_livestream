export default {
    USER_REQUEST: (state) => {
        state.status = 'loading';
    },
    USER_SUCCESS: (state, resp) => {
        state.status = 'success';
        Vue.set(state, 'profile', resp);
    },
    USER_ERROR: (state) => {
        state.status = 'error';
    },
    USER_BALANCE_AMOUNT: (state, balance_amount) => {
        state.profile.balance_amount = balance_amount;
    },
    USER_BALANCE_MATCH: (state, balance_match) => {
        state.profile.balance_amount = balance_match;
    },
    USER_BALANCE_REPLAY: (state, balance_replay) => {
        state.profile.balance_replay = balance_replay;
    },
    USER_SUBSCRIBE: (state, subscribe) => {
        state.profile.subscribe = subscribe;
    },
    USER_PHONE: (state, phone) => {
        state.phone = phone;
    },
    REDEEM_MATCH: (state, match) => {
        state.redeem_match = match;
    },
    SET_SUBSCRIPTION: (state, subscription) => {
        state.subscription = subscription;
    },
    RESET_SUBSCRIPTION: (state) => {
        state.subscription = {
            id: null,
            price: 0,
            name: '',
            match_id: null,
        };
    }
}
