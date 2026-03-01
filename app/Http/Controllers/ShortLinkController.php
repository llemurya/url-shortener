<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveEmailRequest;
use App\Http\Requests\StoreShortLinkRequest;
use App\Services\ClickTrackingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Services\ShortLinkService;
use App\Models\ShortLink;

class ShortLinkController extends Controller
{
    public function create(): View
    {
        return view('shortlinks.create');
    }

    public function store(StoreShortLinkRequest $request, ShortLinkService $service): RedirectResponse
    {
        $link = $service->create($request->url);

        return redirect()
            ->route('shortlinks.create')
            ->with('short_url', $link->short_url);
    }

    public function redirect(Request $request, string $code, ClickTrackingService $tracker): RedirectResponse
    {
        /** @var ShortLink $link */
        $link = ShortLink::where('short_code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        $tracker->track($link, $request);

        return redirect()->away($link->original_url);
    }

    public function saveEmail(SaveEmailRequest $request): RedirectResponse
    {
        $shortCode = basename($request->short_url);

        ShortLink::where('short_code', $shortCode)
            ->update(['email' => $request->email]);

        return redirect()
            ->route('shortlinks.create')
            ->with('short_url', $request->short_url)
            ->with('email_saved', 'Email saved! We will send you usage statistics.');
    }
}
