<?php

namespace App\Services;

use App\Models\InferenceRule;

class BackwardChainingEngine
{
    private const HYPOTHESES = ['fraud', 'suspicious', 'normal'];

    public function analyze(array $transaction): array
    {
        $allActiveRules = InferenceRule::active()
            ->orderByDesc('confidence_weight')
            ->get();

        $trace = [];
        $order = 0;

        foreach (self::HYPOTHESES as $hypothesis) {
            $rules = $allActiveRules->where('hypothesis', $hypothesis)->values();

            foreach ($rules as $rule) {
                $order++;
                $evaluated = $this->evaluateRule($rule->conditions, $transaction);
                $matched   = !in_array(false, array_column($evaluated, 'passed'), true);

                $trace[] = [
                    'hypothesis'           => $hypothesis,
                    'rule_id'              => $rule->id,
                    'rule_name'            => $rule->name,
                    'rule_matched'         => $matched,
                    'conditions_evaluated' => $evaluated,
                    'order_checked'        => $order,
                ];

                if ($matched) {
                    return [
                        'status'           => $hypothesis,
                        'confidence_score' => min(100, round($rule->confidence_weight, 2)),
                        'trace'            => $trace,
                    ];
                }
            }
        }

        return [
            'status'           => 'normal',
            'confidence_score' => 70.00,
            'trace'            => $trace,
        ];
    }

    private function evaluateRule(array $conditions, array $transaction): array
    {
        $results = [];
        foreach ($conditions as $condition) {
            $field    = $condition['field']    ?? '';
            $operator = $condition['operator'] ?? '==';
            $value    = $condition['value']    ?? '';
            $actual   = $transaction[$field]   ?? null;

            $results[] = [
                'field'    => $field,
                'operator' => $operator,
                'value'    => $value,
                'actual'   => $actual,
                'passed'   => $this->evaluateCondition($actual, $operator, $value),
            ];
        }
        return $results;
    }

    private function evaluateCondition(mixed $actual, string $operator, mixed $value): bool
    {
        if ($actual === null) return false;

        return match($operator) {
            '>'        => $this->compare($actual, $value) > 0,
            '<'        => $this->compare($actual, $value) < 0,
            '>='       => $this->compare($actual, $value) >= 0,
            '<='       => $this->compare($actual, $value) <= 0,
            '=='       => (string) $actual === (string) $value,
            '!='       => (string) $actual !== (string) $value,
            'contains' => str_contains(strtolower((string) $actual), strtolower((string) $value)),
            'in'       => in_array((string) $actual, array_map('trim', is_array($value) ? $value : explode(',', (string) $value)), true),
            'not_in'   => !in_array((string) $actual, array_map('trim', is_array($value) ? $value : explode(',', (string) $value)), true),
            default    => false,
        };
    }

    /**
     * Smart comparison that detects time-format strings (HH:MM)
     * and uses string comparison for them, otherwise numeric comparison.
     */
    private function compare(mixed $actual, mixed $value): int
    {
        $actualStr = (string) $actual;
        $valueStr  = (string) $value;

        // Detect HH:MM time format — use string comparison (lexicographically correct)
        if (preg_match('/^\d{1,2}:\d{2}$/', $actualStr) && preg_match('/^\d{1,2}:\d{2}$/', $valueStr)) {
            // Normalise to HH:MM so "5:00" becomes "05:00"
            $actualNorm = str_pad($actualStr, 5, '0', STR_PAD_LEFT);
            $valueNorm  = str_pad($valueStr,  5, '0', STR_PAD_LEFT);

            return strcmp($actualNorm, $valueNorm);
        }

        // Default: numeric comparison
        $diff = (float) $actual - (float) $value;
        return ($diff > 0) ? 1 : (($diff < 0) ? -1 : 0);
    }
}
