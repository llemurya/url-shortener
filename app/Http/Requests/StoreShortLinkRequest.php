<?php

namespace App\Http\Requests;

use App\Services\UrlModerationService;
use App\Services\UrlSafetyChecker;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $url
 */
class StoreShortLinkRequest extends FormRequest
{
    public function __construct(
        protected UrlSafetyChecker     $checker,
        protected UrlModerationService $moderator,
    )
    {
        parent::__construct();
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'url'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $url = $this->input('url');

                if (!$this->checker->isSafe($url)) {
                    $validator->errors()->add(
                        'url',
                        'This URL has been flagged as unsafe.'
                    );
                }

                if ($this->moderator->isAdult($url)) {
                    $validator->errors()->add(
                        'url',
                        'This URL has been flagged as adult.'
                    );
                }
            }
        ];
    }
}
