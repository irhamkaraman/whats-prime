<?php

namespace App\Services;

use App\Enums\AutoReplyMatchType;
use App\Models\AutoReplyRule;
use App\Models\Device;
use Illuminate\Support\Str;

class AutoReplyMatcherService
{
    public function findMatchingRule(Device $device, ?string $incomingText): ?AutoReplyRule
    {
        if ($incomingText === null || trim($incomingText) === '') {
            return null;
        }

        $normalizedText = Str::lower(trim($incomingText));

        $rules = $device->autoReplyRules()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        foreach ($rules as $rule) {
            $keyword = Str::lower(trim($rule->keyword));

            if ($keyword === '') {
                continue;
            }

            $matched = match ($rule->match_type) {
                AutoReplyMatchType::Exact => $normalizedText === $keyword,
                AutoReplyMatchType::Contains => str_contains($normalizedText, $keyword),
            };

            if ($matched) {
                return $rule;
            }
        }

        return null;
    }
}
