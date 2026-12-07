<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    /**
     * @param array<string,mixed> $data
     * @param array<string,array{label?:string,rules?:string}> $rules
     * @return array{data:array<string,mixed>,errors:array<string,string>}
     */
    public static function validate(array $data, array $rules): array
    {
        $clean = [];
        $errors = [];

        foreach ($rules as $field => $definition) {
            $label = $definition['label'] ?? ucfirst(str_replace('_', ' ', $field));
            $ruleList = array_filter(explode('|', $definition['rules'] ?? ''));
            $value = $data[$field] ?? null;

            if (is_string($value)) {
                $value = trim($value);
            }

            $isEmpty = $value === null || $value === '';
            $isRequired = in_array('required', $ruleList, true);
            $isNumericField = in_array('integer', $ruleList, true) || in_array('numeric', $ruleList, true);

            if ($isEmpty) {
                if ($isRequired) {
                    $errors[$field] = $label . ' wajib diisi.';
                }
                $clean[$field] = $value === '' ? null : $value;
                continue;
            }

            foreach ($ruleList as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                switch ($name) {
                    case 'required':
                        break;
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field] = 'Format ' . strtolower($label) . ' tidak valid.';
                        }
                        break;
                    case 'phone':
                        $digits = preg_replace('/\D+/', '', (string) $value);
                        if (strlen((string) $digits) < 8 || strlen((string) $digits) > 16) {
                            $errors[$field] = $label . ' harus berupa nomor telepon yang valid.';
                        }
                        break;
                    case 'integer':
                        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                            $errors[$field] = $label . ' harus berupa angka bulat.';
                        }
                        break;
                    case 'numeric':
                        if (!is_numeric($value)) {
                            $errors[$field] = $label . ' harus berupa angka.';
                        }
                        break;
                    case 'min':
                        if ($isNumericField && is_numeric($value)) {
                            if ((float) $value < (float) $param) {
                                $errors[$field] = $label . ' minimal ' . $param . '.';
                            }
                        } elseif (mb_strlen((string) $value) < (int) $param) {
                            $errors[$field] = $label . ' minimal ' . $param . ' karakter.';
                        }
                        break;
                    case 'max':
                        if ($isNumericField && is_numeric($value)) {
                            if ((float) $value > (float) $param) {
                                $errors[$field] = $label . ' maksimal ' . $param . '.';
                            }
                        } elseif (mb_strlen((string) $value) > (int) $param) {
                            $errors[$field] = $label . ' maksimal ' . $param . ' karakter.';
                        }
                        break;
                    case 'date':
                        $dt = \DateTime::createFromFormat('Y-m-d', (string) $value);
                        if (!$dt || $dt->format('Y-m-d') !== $value) {
                            $errors[$field] = $label . ' harus berupa tanggal yang valid.';
                        }
                        break;
                    case 'time':
                        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string) $value)) {
                            $errors[$field] = $label . ' harus berupa jam yang valid (HH:MM).';
                        }
                        break;
                    case 'date_after':
                        if (strtotime((string) $value) < strtotime((string) $param)) {
                            $errors[$field] = $label . ' tidak boleh sebelum ' . $param . '.';
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', (string) $param);
                        if (!in_array((string) $value, $allowed, true)) {
                            $errors[$field] = $label . ' tidak valid.';
                        }
                        break;
                    case 'slug':
                        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $value)) {
                            $errors[$field] = $label . ' hanya boleh berisi huruf kecil, angka dan tanda hubung.';
                        }
                        break;
                }
                if (isset($errors[$field])) {
                    break;
                }
            }

            $clean[$field] = is_string($value) ? trim($value) : $value;
        }

        return ['data' => $clean, 'errors' => $errors];
    }
}
