<?php

namespace Chargebee\Resources\CreditRate\Enums;

enum ScheduledCreditRateChangeOption : string { 
    case GRANDFATHERED = "grandfathered";
    case END_OF_TERM = "end_of_term";
    case IMMEDIATELY = "immediately";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>