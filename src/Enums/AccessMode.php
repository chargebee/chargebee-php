<?php

namespace Chargebee\Enums;

enum AccessMode : string { 
    case READ_WRITE = "read_write";
    case READ_ONLY = "read_only";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>