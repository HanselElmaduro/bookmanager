<?php

declare(strict_types=1);

final class FormInput
{
    public static function read(array $fields, array $input): array
    {
        $values = [];
        $data = [];
        $errors = [];

        foreach ($fields as $key => $field) {
            $raw = $input[$key] ?? '';
            $value = is_string($raw) ? trim($raw) : '';
            $values[$key] = $value;
            $data[$key] = $value;
            $type = $field['type'] ?? 'text';

            if (!is_string($raw)) {
                $errors[$key] = 'El valor recibido no es válido.';
                continue;
            }

            if ($value === '') {
                if (!empty($field['required'])) {
                    $errors[$key] = 'Completa este campo.';
                } elseif ($type === 'number') {
                    $data[$key] = null;
                }
                continue;
            }

            $length = preg_match_all('/./us', $value);
            if ($length === false) {
                $errors[$key] = 'Ingresa texto válido.';
            } elseif (isset($field['max']) && $length > $field['max']) {
                $errors[$key] = 'Usa hasta ' . $field['max'] . ' caracteres.';
            } elseif (!empty($field['code']) && !preg_match('/^[a-z0-9_-]+$/iD', $value)) {
                $errors[$key] = 'Usa letras, números, guion o guion bajo.';
            } elseif ($type === 'select' && !array_key_exists($value, $field['options'])) {
                $errors[$key] = 'Selecciona una opción de la lista.';
            } elseif ($type === 'number') {
                self::checkNumber($key, $value, $field, $errors);
            } elseif ($type === 'datetime-local') {
                $date = self::parseDate($value);

                if ($date === null) {
                    $errors[$key] = 'Ingresa una fecha y hora válidas.';
                } else {
                    $data[$key] = $date->format('Y-m-d H:i:s');
                }
            }
        }

        return [$values, $data, $errors];
    }

    private static function checkNumber(string $key, string $value, array $field, array &$errors): void
    {
        if ($field['step'] === '1') {
            if (!ctype_digit($value) || (float) $value > 2147483647) {
                $errors[$key] = 'Ingresa un número entero entre 0 y 2,147,483,647.';
            }
            return;
        }

        if (!preg_match('/^(?:[0-9]+(?:\.[0-9]{1,2})?|\.[0-9]{1,2})$/D', $value) || !is_finite((float) $value)) {
            $errors[$key] = 'Ingresa un importe mayor o igual a cero, con hasta 2 decimales.';
        }
    }

    private static function parseDate(string $value): ?DateTimeImmutable
    {
        $formats = ['Y-m-d\TH:i', 'Y-m-d\TH:i:s'];

        foreach ($formats as $format) {
            $date = DateTimeImmutable::createFromFormat('!' . $format, $value);

            if ($date && $date->format($format) === $value && (int) $date->format('Y') >= 1000) {
                return $date;
            }
        }

        return null;
    }
}
