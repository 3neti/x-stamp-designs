<?php

declare(strict_types=1);

namespace LBHurtado\XStampDesigns;

final class PayCodeStampContract
{
    /** @var list<string> */
    public const REQUIRED_SLOTS = [
        'brand',
        'amount',
        'recipient',
        'purpose',
        'expiry',
        'instructions',
    ];

    /** @return list<string> */
    public static function requiredSlots(): array
    {
        return self::REQUIRED_SLOTS;
    }

    /** @return array<string, string> */
    public static function sampleSlots(): array
    {
        return [
            'brand' => 'Pay Code',
            'amount' => '₱1,000.00',
            'recipient' => 'For Amelia',
            'purpose' => 'A thoughtful sample payment.',
            'expiry' => 'Valid for 3 days',
            'instructions' => 'Scan to claim securely.',
        ];
    }
}
