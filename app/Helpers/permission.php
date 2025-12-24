<?php

function can_sidebar($permission)
{
    return auth()->user()->can($permission);
}

/**
 * Permissions Keys
 */
const
ROLE_MANAGEMENT = 'role-manage',
USER_MANAGEMENT = 'user-manage',
USER_MENU = 'user-menu',
MEMBER_USER_MANAGEMENT = 'member-user-manage',
BILL_MANAGEMENT = 'bill-manage',
MATCH_MANAGEMENT = 'match-manage',
ATHLETE_MATCH_MANAGEMENT = 'athlete-match-manage',
TEAM_MANAGEMENT = 'team-manage',
PARTNER_MANAGEMENT = 'partner-manage',
SUPPORT_MANAGEMENT = 'support-manage',
TERMS_AND_CONDITIONS_MANAGEMENT = 'terms-and-conditions-manage',
PRIVACY_POLICY_MANAGEMENT = 'privacy-policy-manage',
NOTIFICATION_MANAGEMENT = 'notification-manage',
SLIDER_MANAGEMENT = 'slider-manage',
ADS_MANAGEMENT = 'ads-manage',
VIDEOS_MANAGEMENT = 'videos-manage',
REPORT_MENU = 'report_menu',
POST_MANAGEMENT = 'post-manage',
PAYMENT_REPORT_VIEW = 'payment-report-view',
SUBSCRIBE_REPORT_VIEW = 'subscribe-report-view',
PRICE_FOR_SUBSCRIPTION_MANAGEMENT = 'price-for-subscription-manage';
