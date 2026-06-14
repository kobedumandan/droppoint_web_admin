<?php

namespace App\Services;

class FirestoreFieldDecoder
{
    /**
     * @param  array<string, mixed>  $document  Firestore document with optional "fields" key
     * @return array<string, mixed>
     */
    public static function decodeDocument(array $document): array
    {
        return self::decodeFields($document['fields'] ?? []);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
    public static function decodeFields(array $fields): array
    {
        $out = [];
        foreach ($fields as $key => $value) {
            if (! is_string($key) || ! is_array($value)) {
                continue;
            }
            $out[$key] = self::decodeValue($value);
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $value
     */
    public static function decodeValue(array $value): mixed
    {
        if (array_key_exists('stringValue', $value)) {
            return (string) $value['stringValue'];
        }
        if (array_key_exists('integerValue', $value)) {
            return (int) $value['integerValue'];
        }
        if (array_key_exists('doubleValue', $value)) {
            return (float) $value['doubleValue'];
        }
        if (array_key_exists('booleanValue', $value)) {
            return (bool) $value['booleanValue'];
        }
        if (array_key_exists('timestampValue', $value)) {
            return (string) $value['timestampValue'];
        }
        if (array_key_exists('referenceValue', $value)) {
            return (string) $value['referenceValue'];
        }
        if (array_key_exists('arrayValue', $value)) {
            $values = $value['arrayValue']['values'] ?? [];
            $out = [];
            if (is_array($values)) {
                foreach ($values as $item) {
                    if (is_array($item)) {
                        $out[] = self::decodeValue($item);
                    }
                }
            }

            return $out;
        }
        if (array_key_exists('mapValue', $value)) {
            $fields = $value['mapValue']['fields'] ?? [];

            return is_array($fields) ? self::decodeFields($fields) : [];
        }

        return null;
    }
}
