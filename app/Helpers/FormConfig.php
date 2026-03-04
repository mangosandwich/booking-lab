<?php

namespace App\Helpers;

class FormConfig
{
    public static function normalize(array $data): array
    {
        if (isset($data['children']) && is_array($data['children'])) {
            $children = [];
            foreach ($data['children'] as $child) {
                $children[] = self::normalize($child);
            }
            $data['children'] = $children;
        }

        if (isset($data['items']) && is_array($data['items'])) {
            $items = [];
            foreach ($data['items'] as $item) {
                $item['is_required'] = isset($item['is_required'])
                    ? ($item['is_required'] == "1" || $item['is_required'] === true)
                    : false;

                if (isset($item['options']) && is_array($item['options'])) {
                    $raw = array_values($item['options']);
                    $normalized = [];
                    $len = count($raw);

                    for ($j = 0; $j < $len; $j++) {
                        $cur = $raw[$j];
                        $hasValue = array_key_exists('value', $cur) && $cur['value'] !== null && $cur['value'] !== '';
                        $hasText  = array_key_exists('text', $cur)  && $cur['text']  !== null && $cur['text']  !== '';

                        if ($hasValue && $hasText) {
                            $normalized[] = [
                                'value' => (string)$cur['value'],
                                'text'  => (string)$cur['text'],
                            ];
                            continue;
                        }

                        $next = $raw[$j + 1] ?? null;
                        $nextHasValue = $next !== null && array_key_exists('value', $next) && $next['value'] !== null && $next['value'] !== '';
                        $nextHasText  = $next !== null && array_key_exists('text', $next)  && $next['text']  !== null && $next['text']  !== '';

                        if ($hasValue && !$hasText && $next !== null && $nextHasText && !$nextHasValue) {
                            $normalized[] = [
                                'value' => (string)$cur['value'],
                                'text'  => (string)$next['text'],
                            ];
                            $j++; 
                            continue;
                        }

                        if ($hasText && !$hasValue && $next !== null && $nextHasValue && !$nextHasText) {
                            $normalized[] = [
                                'value' => (string)$next['value'],
                                'text'  => (string)$cur['text'],
                            ];
                            $j++; 
                            continue;
                        }

                        if ($hasValue && !$hasText) {
                            $normalized[] = [
                                'value' => (string)$cur['value'],
                                'text'  => ucfirst((string)$cur['value']),
                            ];
                        } elseif ($hasText && !$hasValue) {
                            $generatedValue = strtolower(preg_replace('/\s+/', '_', trim((string)$cur['text'])));
                            $normalized[] = [
                                'value' => $generatedValue,
                                'text'  => (string)$cur['text'],
                            ];
                        }
                    }

                    $seen = [];
                    $final = [];
                    foreach ($normalized as $o) {
                        $key = ($o['value'] ?? '') . '||' . ($o['text'] ?? '');
                        if (!isset($seen[$key])) {
                            $seen[$key] = true;
                            $final[] = $o;
                        }
                    }

                    $item['options'] = $final;
                }

                $items[] = self::normalize($item);
            }
            $data['items'] = $items;
        }

        return $data;
    }

    public static function fromJson(string $json): array
    {
        $decoded = json_decode($json, true);
        return self::normalize($decoded);
    }
}
