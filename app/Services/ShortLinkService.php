<?php
namespace App\Services;

use App\Models\ShortLink;
use Hashids\Hashids;

class ShortLinkService
{
    protected Hashids $hashids;

    public function __construct()
    {
        $this->hashids = new Hashids(config('app.key'), 6);
    }

    public function create(string $originalUrl, ?string $email = null): ShortLink
    {
        $link = ShortLink::create([
            'original_url' => $originalUrl,
            'short_code' => '',
            'email' => $email,
            'is_active' => true,
        ]);

        $link->short_code = $this->hashids->encode($link->id);
        $link->save();

        return $link;
    }
}
