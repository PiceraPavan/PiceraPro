<?php

namespace App\Services;

use App\Models\InstructionField;
use App\Models\InstructionSetting;
use Illuminate\Validation\ValidationException;

class OrderPricingService
{
    private const UNITS = [
        'per_image' => 'image',
        'per_hour' => 'hour',
        'per_minute' => 'minute',
        'per_event' => 'event',
    ];

    public function currencies(): array
    {
        return InstructionSetting::firstOrFail()->currencies;
    }

    public function currency(array $currencies, string $code): array
    {
        foreach ($currencies as $currency) {
            if (($currency['code'] ?? null) === $code) {
                return $currency;
            }
        }

        throw ValidationException::withMessages([
            'currency' => 'Please select a supported currency.',
        ]);
    }

    public function currencyForCountry(array $currencies, ?string $countryCode): array
    {
        $countryCode = strtoupper((string) $countryCode);

        if (in_array($countryCode, ['IN', 'INDIA', 'INR'], true)) {
            foreach ($currencies as $currency) {
                if (($currency['code'] ?? null) === 'INR') {
                    return $this->currency($currencies, 'INR');
                }
            }
        }

        foreach ($currencies as $currency) {
            if (! empty($currency['is_default'])) {
                return $this->currency($currencies, $currency['code']);
            }
        }

        foreach ($currencies as $currency) {
            if (($currency['code'] ?? null) === 'USD') {
                return $this->currency($currencies, 'USD');
            }
        }

        return $currencies[0] ?? throw ValidationException::withMessages([
            'currency' => 'No currencies are configured.',
        ]);
    }

    public function calculate(
        array $photos,
        array $responses,
        string $currencyCode,
        ?string $rushService,
        array $currencies,
        iterable $fields,
    ): array {
        $currency = $this->currency($currencies, $currencyCode);
        $exchangeRate = (float) $currency['exchange_rate'];
        $lineItems = [];
        $subtotal = 0.0;
        $countedEvents = [];

        foreach ($photos as $photo) {
            $photoId = $photo['id'];
            $answers = $responses[$photoId] ?? [];
            $multiplier = 1.0;

            foreach ($fields as $field) {
                if ($field->scope !== 'photo' || $field->type !== 'checkbox') {
                    continue;
                }

                $selectedValues = (array) ($answers[$field->field_key] ?? []);
                foreach ($field->options ?? [] as $option) {
                    if (\in_array($option['value'] ?? null, $selectedValues, true)) {
                        $multiplier *= (float) ($option['multiplier'] ?? 1);
                    }
                }
            }

            foreach ($fields as $field) {
                if ($field->scope !== 'photo') {
                    continue;
                }

                $answer = $answers[$field->field_key] ?? null;
                $selectedValues = $field->type === 'checkbox' ? (array) $answer : [$answer];

                foreach ($field->options ?? [] as $option) {
                    if (! \in_array($option['value'] ?? null, $selectedValues, true) || ! isset($option['price_usd'])) {
                        continue;
                    }

                    $unit = $option['billing_unit'] ?? 'per_image';
                    $eventKey = $field->field_key.':'.($option['value'] ?? '');
                    if ($unit === 'per_event' && isset($countedEvents[$eventKey])) {
                        continue;
                    }

                    $quantity = match ($unit) {
                        'per_hour', 'per_minute' => (float) ($answers['quantities'][$field->field_key] ?? 0),
                        'per_event' => 1.0,
                        default => 1.0,
                    };

                    if ($quantity <= 0) {
                        continue;
                    }

                    $rate = round((float) $option['price_usd'] * $exchangeRate, 2);
                    $total = round($rate * $quantity * $multiplier, 2);
                    $unitLabel = self::UNITS[$unit] ?? 'image';
                    $name = $field->label.': '.($option['label'] ?? $option['value']);

                    if ($multiplier > 1) {
                        $name .= ' ('.$multiplier.'x)';
                    }

                    $lineItems[] = [
                        'name' => $name,
                        'rate' => $rate,
                        'qty' => $quantity,
                        'unit' => $unitLabel,
                        'total' => $total,
                    ];
                    $subtotal += $total;

                    if ($unit === 'per_event') {
                        $countedEvents[$eventKey] = true;
                    }
                }
            }
        }

        $subtotal = round($subtotal, 2);
        $groupedItems = [];
        foreach ($lineItems as $item) {
            $key = implode('|', [$item['name'], $item['rate'], $item['unit']]);
            if (isset($groupedItems[$key])) {
                $groupedItems[$key]['qty'] += $item['qty'];
                $groupedItems[$key]['total'] = round($groupedItems[$key]['total'] + $item['total'], 2);
            } else {
                $groupedItems[$key] = $item;
            }
        }

        $rushPercent = match ($rushService) {
            '36' => 50,
            '24' => 75,
            default => 0,
        };
        $total = round($subtotal + ($subtotal * $rushPercent / 100), 2);

        return [
            'currency' => $currency,
            'line_items' => array_values($groupedItems),
            'subtotal' => $subtotal,
            'rush_percent' => $rushPercent,
            'total' => $total,
        ];
    }

    public function activePhotoFields(): array
    {
        return InstructionField::where('is_active', true)
            ->where('scope', 'photo')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->all();
    }
}
