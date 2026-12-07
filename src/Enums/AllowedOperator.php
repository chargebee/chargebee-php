<?php

namespace Chargebee\Enums;

enum AllowedOperator : string { 
    case IS = "is";
    case IN = "in";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>