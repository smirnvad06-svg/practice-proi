<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreditsController extends Controller
{
    private const SESSION_KEY = 'credits_form';

    private const FIELDS = [
        'purpose',
        'amount',
        'currency',
        'term',
        'rate',
        'penalty',
        'category',
        'total_cost',
        'down_payment',
        'collateral_item',
        'storage_location',
        'collateral_owner',
    ];

    public function index(Request $request)
    {
        if ($request->boolean('reset')) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()->route('credits');
        }

        $data = array_fill_keys(self::FIELDS, '');
        $guarantors = [''];

        if ($request->isMethod('post')) {
            $data = array_merge($data, $request->only(self::FIELDS));
            $guarantors = $this->normalizeGuarantors($request->input('guarantors'));

            if ($request->boolean('save')) {
                $request->session()->put(self::SESSION_KEY, array_merge($data, [
                    'guarantors' => $guarantors,
                ]));

                return redirect()->route('credits')->with('saved', true);
            }
        } elseif ($request->session()->has(self::SESSION_KEY)) {
            $saved = $request->session()->get(self::SESSION_KEY, []);
            $data = array_merge($data, array_intersect_key($saved, array_flip(self::FIELDS)));
            $guarantors = $this->guarantorsFromSaved($saved);
        }

        $calc = $request->isMethod('post') && $request->has('recalculate')
            ? $this->calculate($data)
            : null;

        return view('credits', compact('data', 'calc', 'guarantors'));
    }

    private function normalizeGuarantors($input): array
    {
        if (! is_array($input)) {
            return [''];
        }

        $guarantors = array_values(array_map('strval', $input));

        return $guarantors ?: [''];
    }

    private function guarantorsFromSaved(array $saved): array
    {
        if (! empty($saved['guarantors']) && is_array($saved['guarantors'])) {
            return $this->normalizeGuarantors($saved['guarantors']);
        }

        if (! empty($saved['guarantor'])) {
            return [(string) $saved['guarantor']];
        }

        return [''];
    }

    private function toFloat($value): float
    {
        if ($value === '' || $value === null) {
            return 0.0;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = str_replace([' ', ','], ['', '.'], (string) $value);

        return (float) $normalized;
    }

    private function calculate(array $data): array
    {
        $amount = $this->toFloat($data['amount']);
        $totalCost = $this->toFloat($data['total_cost']);
        $downPayment = $this->toFloat($data['down_payment']);

        $principal = $amount > 0 ? $amount : max(0, $totalCost - $downPayment);

        $term = max(1, (int) $this->toFloat($data['term']));
        $annualRate = max(0, $this->toFloat($data['rate'])) / 100;
        $monthlyRate = $annualRate / 12;

        if ($principal <= 0) {
            return [
                'psk_percent' => null,
                'total_paid' => null,
                'overpayment' => null,
                'monthly' => null,
            ];
        }

        if ($monthlyRate > 0) {
            $factor = pow(1 + $monthlyRate, $term);
            $monthly = $principal * ($monthlyRate * $factor) / ($factor - 1);
        } else {
            $monthly = $principal / $term;
        }

        $totalPaid = $monthly * $term;
        $overpayment = $totalPaid - $principal;
        $pskPercent = round(($overpayment / $principal) * (12 / $term) * 100, 1);

        return [
            'psk_percent' => $pskPercent,
            'total_paid' => $totalPaid,
            'overpayment' => $overpayment,
            'monthly' => $monthly,
        ];
    }
}
