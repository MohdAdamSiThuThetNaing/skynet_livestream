export const phone = {
    getMessage() {
        return 'Only plus-sign(beginning), numbers, dash, space allowed.';
    },
    validate(value) {
        return /^(\+?)[\d\s-]+$/.test(value);
    }
};
