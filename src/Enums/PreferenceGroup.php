<?php

namespace Chargebee\Enums;

enum PreferenceGroup : string { 
    case UNBILLED_CHARGES = "unbilled_charges";
    case UPDATE_SUBSCRIPTIONS = "update_subscriptions";
    case BACKDATING_SUBSCRIPTIONS_AND_INVOICES = "backdating_subscriptions_and_invoices";
    case SUBSCRIPTION_REACTIVATION = "subscription_reactivation";
    case TRIAL_END_ACTIONS = "trial_end_actions";
    case FLEXIBLE_MONTHLY_RECURRING_REVENUE = "flexible_monthly_recurring_revenue";
    case PAUSE_SUBSCRIPTION = "pause_subscription";
    case SUB_CANCELATION = "sub_cancelation";
    case GIFT_SUBSCRIPTION = "gift_subscription";
    case ACCOUNT_HIERARCHY = "account_hierarchy";
    case BILLING_COUPON_PREFERENCES = "billing_coupon_preferences";
    case PRICE_OVERRIDE = "price_override";
    case CONTRACT_TERMS = "contract_terms";
    case CONSOLIDATED_INVOICING = "consolidated_invoicing";
    case ADVANCED_INVOICES = "advanced_invoices";
    case AUTO_ADJUST_LOW_AMOUNT_DUE_INVOICES = "auto_adjust_low_amount_due_invoices";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>