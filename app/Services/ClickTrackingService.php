<?php
namespace App\Services;

use App\Models\LinkClick;
use App\Models\ShortLink;
use Illuminate\Http\Request;

class ClickTrackingService
{
    public function track(ShortLink $link, Request $request): void
    {
        LinkClick::create([
            'short_link_id' => $link->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'browser' => $this->detectBrowser($request->userAgent()),
            'referrer_url' => $request->headers->get('referer'),
            'traffic_medium' => $this->detectTrafficMedium($request),
        ]);
    }

    protected function detectBrowser(?string $agent): ?string
    {
        if (!$agent) return null;

        if (str_contains($agent, 'Chrome')) return 'Chrome';
        if (str_contains($agent, 'Firefox')) return 'Firefox';
        if (str_contains($agent, 'Safari')) return 'Safari';

        return 'Other';
    }

    protected function detectTrafficMedium(Request $request): ?string
    {
        $ref = $request->headers->get('referer');

        if (!$ref) return 'Direct';

        if (str_contains($ref, 'facebook.com')) return 'Social';
        if (str_contains($ref, 'google.')) return 'Organic';

        return 'Referral';
    }
}
