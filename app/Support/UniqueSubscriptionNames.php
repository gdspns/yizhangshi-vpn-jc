<?php

namespace App\Support;

class UniqueSubscriptionNames
{
    /** @param array<int, array<string, mixed>> $servers */
    public static function forClashMeta(array $servers, array $config, string $appName): array
    {
        $reserved = ['DIRECT', 'REJECT', 'GLOBAL', 'PASS'];
        foreach ($config['proxy-groups'] ?? [] as $group) {
            $reserved[] = str_replace('$app_name', $appName, (string) ($group['name'] ?? ''));
        }
        foreach ($config['proxies'] ?? [] as $proxy) {
            $reserved[] = (string) ($proxy['name'] ?? '');
        }

        return self::normalize($servers, $reserved);
    }

    /** @param array<int, array<string, mixed>> $servers */
    public static function normalize(array $servers, array $reserved = []): array
    {
        $used = array_fill_keys(array_map('strtolower', $reserved), true);

        foreach ($servers as &$server) {
            $base = trim((string) ($server['name'] ?? '')) ?: 'Node';
            $name = $base;
            $number = 2;
            while (isset($used[strtolower($name)])) {
                $name = $base . ' (' . $number++ . ')';
            }
            $server['name'] = $name;
            $used[strtolower($name)] = true;
        }
        unset($server);

        return $servers;
    }
}
