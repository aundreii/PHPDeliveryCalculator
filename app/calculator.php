<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function calculateDeliveryQuote(array $post, string $requestMethod): array
{
    $values = [
        'length' => '40',
        'width' => '30',
        'height' => '20',
        'dimension_unit' => 'cm',
        'actual_weight' => '',
        'weight_unit' => 'kg',
        'divisor' => '5000',
        'rate' => '4',
        'currency' => 'USD',
    ];
    $errors = [];
    $quote = null;

    if ($requestMethod === 'POST') {
        foreach (array_keys($values) as $key) {
            if (!array_key_exists($key, $post)) {
                if ($key !== 'actual_weight') {
                    $errors[$key] = 'This field is required.';
                }
            } elseif (!is_string($post[$key])) {
                $errors[$key] = 'Enter a valid value.';
            } else {
                $values[$key] = trim($post[$key]);
            }
        }

        foreach (['length', 'width', 'height', 'divisor', 'rate'] as $key) {
            if (!is_numeric($values[$key]) || !is_finite((float) $values[$key])) {
                $errors[$key] = 'Enter a valid number.';
            } elseif ((float) $values[$key] <= 0 && $key !== 'rate') {
                $errors[$key] = 'This value must be greater than zero.';
            } elseif ($key === 'rate' && (float) $values[$key] < 0) {
                $errors[$key] = 'Rate cannot be negative.';
            }
        }

        if ($values['actual_weight'] !== '') {
            if (!is_numeric($values['actual_weight']) || !is_finite((float) $values['actual_weight'])) {
                $errors['actual_weight'] = 'Enter a valid number or leave actual weight blank.';
            } elseif ((float) $values['actual_weight'] <= 0) {
                $errors['actual_weight'] = 'Actual weight must be greater than zero.';
            }
        }

        if (!in_array($values['dimension_unit'], ['cm', 'in'], true)) {
            $errors['dimension_unit'] = 'Choose cm or in.';
        }
        if (!in_array($values['weight_unit'], ['kg', 'lb'], true)) {
            $errors['weight_unit'] = 'Choose kg or lb.';
        }
        if (!in_array($values['currency'], ['USD', 'CAD', 'AUD', 'EUR', 'GBP', 'INR', 'PHP'], true)) {
            $errors['currency'] = 'Choose a supported currency.';
        }

        if ($errors === []) {
            $dimensionFactor = $values['dimension_unit'] === 'in' ? 2.54 : 1;
            $lengthCm = (float) $values['length'] * $dimensionFactor;
            $widthCm = (float) $values['width'] * $dimensionFactor;
            $heightCm = (float) $values['height'] * $dimensionFactor;
            $volumetricWeight = ($lengthCm * $widthCm * $heightCm) / (float) $values['divisor'];

            $actualWeightKg = null;
            if ($values['actual_weight'] !== '') {
                $actualWeightKg = (float) $values['actual_weight'];
                if ($values['weight_unit'] === 'lb') {
                    $actualWeightKg *= 0.45359237;
                }
            }

            $chargeableWeight = $actualWeightKg === null
                ? $volumetricWeight
                : max($volumetricWeight, $actualWeightKg);

            $deliveryCost = $chargeableWeight * (float) $values['rate'];
            if (!is_finite($volumetricWeight) || !is_finite($chargeableWeight)) {
                $errors['length'] = 'Measurements are too large to calculate.';
            } elseif (!is_finite($deliveryCost)) {
                $errors['rate'] = 'Rate is too large to calculate.';
            } else {
                $quote = [
                    'volumetric_weight' => $volumetricWeight,
                    'actual_weight' => $actualWeightKg,
                    'chargeable_weight' => $chargeableWeight,
                    'delivery_cost' => $deliveryCost,
                ];
            }
        }
    }

    return [
        'values' => $values,
        'errors' => $errors,
        'quote' => $quote,
    ];
}
