<?php

namespace Chargebee\Enums;

enum PreferenceGroup : string { 
    case UNBILLED_CHARGES = "unbilled_charges";
    case UPDATE_SUBSCRIPTIONS = "update_subscriptions";
    case BACKDATING_SUBSCRIPTIONS_AND_INVOICES = "backdating_subscriptions_and_invoices";
    case SUBSCRIPTION_REACTIVATION = "subscription_reactivation";
    case TRIAL_END_ACTIONS = "trial_end_actions";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>