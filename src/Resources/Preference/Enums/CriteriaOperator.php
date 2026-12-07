<?php

namespace Chargebee\Resources\Preference\Enums;

enum CriteriaOperator : string { 
    case IS = "is";
    case IN = "in";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>