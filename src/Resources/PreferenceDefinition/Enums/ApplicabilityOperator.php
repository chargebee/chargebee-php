<?php

namespace Chargebee\Resources\PreferenceDefinition\Enums;

enum ApplicabilityOperator : string { 
    case IS = "is";
    case IN = "in";
    case CONTAINS = "contains";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>