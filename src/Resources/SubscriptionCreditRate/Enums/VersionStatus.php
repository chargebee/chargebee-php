<?php

namespace Chargebee\Resources\SubscriptionCreditRate\Enums;

enum VersionStatus : string { 
    case SCHEDULED = "scheduled";
    case CURRENT = "current";
    case SUPERSEDED = "superseded";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>