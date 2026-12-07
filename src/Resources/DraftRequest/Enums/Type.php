<?php

namespace Chargebee\Resources\DraftRequest\Enums;

enum Type : string { 
    case CHARGEBEE_API = "chargebee_api";
    case TOOL = "tool";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>