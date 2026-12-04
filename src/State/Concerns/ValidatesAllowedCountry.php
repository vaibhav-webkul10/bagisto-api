<?php

namespace Webkul\BagistoApi\State\Concerns;

use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\Customer\Rules\AllowedCountry;

trait ValidatesAllowedCountry
{
    /**
     * Return the rules limiting a country to the channel's allowed ones, none before Bagisto 2.5.2.
     */
    protected function allowedCountryRules(?string $channelCode = null): array
    {
        return class_exists(AllowedCountry::class)
            ? [new AllowedCountry($channelCode)]
            : [];
    }

    /**
     * Refuse a country the channel does not allow.
     */
    protected function assertAllowedCountry(?string $country, ?string $channelCode = null): void
    {
        $validator = Validator::make(['country' => $country], ['country' => $this->allowedCountryRules($channelCode)]);

        if ($validator->fails()) {
            throw new InvalidInputException($validator->errors()->first(), 422);
        }
    }
}
