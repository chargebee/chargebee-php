<?php

namespace Chargebee\Enums;

enum Operand : string { 
    case REQUEST_SOURCE = "request_source";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>