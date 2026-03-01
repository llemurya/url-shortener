<?php
namespace App\Services;

use App\Traits\HasUrlCache;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class UrlModerationService
{
    use HasUrlCache;

    protected string $cachePrefix = 'moderation_';

    public function isAdult(string $url): bool
    {
        return $this->rememberUrl($url, fn() => $this->checkWithSightengine($url));
    }

    protected function checkWithSightengine(string $url): bool
    {
        try {
            $response = Http::asForm()->post('https://api.sightengine.com/1.0/text/check.json', [
                'text' => $url,
                'lang' => 'en',
                'mode' => 'rules',
                'api_user' => config('services.sightengine.user'),
                'api_secret' => config('services.sightengine.secret'),
            ]);

            $data = $response->json();

            $links = $data['link']['matches'] ?? [];
            foreach ($links as $link) {
                if (in_array($link['category'], ['adult', 'malware', 'phishing'])) {
                    return true;
                }
            }

            $profanity = $data['profanity']['matches'] ?? [];
            foreach ($profanity as $match) {
                if ($match['type'] === 'sexual' && $match['intensity'] === 'high') {
                    return true;
                }
            }

            return false;

        } catch (ConnectionException $e) {
            report($e);
            return true;
        }
    }
}
