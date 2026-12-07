<?php

namespace Chargebee\Resources\Applicability\Enums;

enum Operator : string { 
    case IS = "is";
    case IN = "in";
    case CONTAINS = "contains";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>