export default {
    getProfile: state => state.profile,
    isProfileLoaded: state => !!state.profile.name,
    getUserPhone: state => state.phone,
    getRedeemMatch: state => state.redeem_match,
    getSubscription: state => state.subscription,
};
