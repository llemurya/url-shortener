<?php
namespace App\Services;

use App\Traits\HasUrlCache;
use Illuminate\Support\Facades\Http;

class UrlSafetyChecker
{
    use HasUrlCache;

    protected string $cachePrefix = 'safety_';

    protected string $endpoint = 'https://safebrowsing.googleapis.com/v4/threatMatches:find';

    public function isSafe(string $url): bool
    {
        return $this->rememberUrl($url, fn() => $this->checkWithGoogle($url));
    }

    protected function checkWithGoogle(string $url): bool
    {
        $apiKey = config('services.google_safe_browsing.key');

        if (!$apiKey) {
            return false;
        }

        $response = Http::timeout(5)
            ->retry(2, 200)
            ->post($this->endpoint . '?key=' . $apiKey, [
                'client' => [
                    'clientId'      => config('app.name'),
                    'clientVersion' => '1.0',
                ],
                'threatInfo' => [
                    'threatTypes' => [
                        'MALWARE',
                        'SOCIAL_ENGINEERING',
                        'UNWANTED_SOFTWARE',
                        'POTENTIALLY_HARMFUL_APPLICATION',
                    ],
                    'platformTypes'    => ['ANY_PLATFORM'],
                    'threatEntryTypes' => ['URL'],
                    'threatEntries'    => [
                        ['url' => $url],
                    ],
                ],
            ]);

        if ($response->failed()) {
            return false;
        }

        $data = $response->json();

        if (!empty($data['matches'])) {
            return false;
        }

        return true;
    }
}
