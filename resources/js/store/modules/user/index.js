import getters from './getters';
import actions from './actions';
import mutations from './mutations';

const state = {
    status: '',
    profile: {
        subscribed_weeks: []
    },
    phone: '',
    redeem_match: null,
    subscription: {
        id: null,
        price: 0,
        name: '',
        match_id: null,
    },
    auth_message: null,
};

export default {
    state : state,
    getters,
    actions,
    mutations,
};
