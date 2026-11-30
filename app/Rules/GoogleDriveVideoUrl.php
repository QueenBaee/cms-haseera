<?php

declare(strict_types=1);

namespace App\Rules;

use App\Support\VideoEmbed;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class GoogleDriveVideoUrl implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || VideoEmbed::extractGoogleDriveFileId($value) === null) {
            $fail('The :attribute must be a valid Google Drive file URL.');
        }
    }
}
