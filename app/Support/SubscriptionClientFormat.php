<?php

namespace App\Support;

use App\Protocols\ClashMeta;
use App\Protocols\General;
use App\Protocols\Shadowrocket;

class SubscriptionClientFormat
{
    public static function preferredProtocolClassName(string $flag): ?string
    {
        $flag = strtolower($flag);

        if (str_contains($flag, 'v2rayn')) {
            return General::class;
        }

        if (str_contains($flag, 'shadowrocket')) {
            return Shadowrocket::class;
        }

        if (str_contains($flag, 'karing') || str_contains($flag, 'clash')) {
            return ClashMeta::class;
        }

        return null;
    }
}
