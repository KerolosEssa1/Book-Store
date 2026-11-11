<?php

class Validator
{
    private array $errors = [];


    public function __construct(
        private array $data,
        private array $rules
    ) {}

    // -------------------- Validate --------------------
    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->rules as $field => $rules) {
            $value = $this->data[$field] ?? null;

            foreach (explode('|', $rules) as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                $error = $this->check($name, $param, $value, $field);

                if ($error !== null) {
                    $this->errors[$field] = $error;
                    break;
                }
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function message(array $labels): string
    {
        $field = array_key_first($this->errors);

        return 'يرجى التحقق من ' . ($labels[$field] ?? 'البيانات المدخلة') . '.';
    }

    public function error(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    // -------------------- Rules --------------------
    public function check(string $rule, ?string $param, mixed $value, string $field): ?string
    {

        $empty = is_array($value)
            ? ($value['error'] ?? null) === UPLOAD_ERR_NO_FILE
            : trim((string) $value) === '';

        if ($rule !== 'required' && $empty) {
            return null;
        }


        return match ($rule) {
            'required' => $empty ? "$field is required" : null,
            'email'    => !filter_var($value, FILTER_VALIDATE_EMAIL) ? "$field must be a valid email" : null,
            'min'      => mb_strlen((string) $value) < (int) $param ? "$field must be at least $param characters" : null,
            'max'      => mb_strlen((string) $value) > (int) $param ? "$field must not exceed $param characters" : null,
            'numeric'  => filter_var($value, FILTER_VALIDATE_FLOAT) === false ? "$field must be a number" : null,
            'integer'  => filter_var($value, FILTER_VALIDATE_INT) === false ? "$field must be a whole number" : null,

            'gte'      => (float) $value < (float) $param ? "$field must be $param or more" : null,
            'same'     => $value !== ($this->data[$param] ?? null) ? "$field must match $param" : null,
            'image'    => $this->checkImage($value, $field),
            default    => throw new InvalidArgumentException("Unknown rule: $rule"),
        };
    }


    // -----------------validate image--------------------------------------
    public function checkImage(mixed $file, string $field, int $maxMb = 2): ?string
    {
        if (!is_array($file) || ($file['error'] ?? null) !== UPLOAD_ERR_OK) {
            return "$field upload failed";
        }
        if ($file['size'] > $maxMb * 1024 * 1024) {
            return "$field must be smaller than {$maxMb}MB";
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return "$field must be a JPG, PNG or WEBP image";
        }

        return null;
    }
}