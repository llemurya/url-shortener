<?php
namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

trait HasUrlCache
{
    protected int $cacheDays = 7;

    protected function rememberUrl(string $url, callable $callback): bool
    {
        $key = $this->cacheKey($url);

        if (Cache::has($key)) {
            return (bool)Cache::get($key);
        }

        $result = $callback();

        Cache::put($key, (int)$result, now()->addDays($this->cacheDays));

        return $result;
    }

    protected function cacheKey(string $url): string
    {
        return $this->cachePrefix . md5(Str::lower(trim($url)));
    }
}
