<?php

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;

            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && (empty($value) && $value !== '0')) {
                    $this->addError($field, "حقل {$field} مطلوب ولا يمكن تركه فارغاً.");
                } elseif ($rule === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "الصيغة المدخلة في {$field} ليست بريداً إلكترونياً صحيحاً.");
                } elseif (str_starts_with($rule, 'min:') && !empty($value)) {
                    $min = (int) explode(':', $rule)[1];
                    if (mb_strlen($value) < $min) {
                        $this->addError($field, "يجب ألا يقل طول {$field} عن {$min} أحرف.");
                    }
                } elseif (str_starts_with($rule, 'max:') && !empty($value)) {
                    $max = (int) explode(':', $rule)[1];
                    if (mb_strlen($value) > $max) {
                        $this->addError($field, "يجب ألا يتجاوز طول {$field} عن {$max} أحرف.");
                    }
                } elseif ($rule === 'numeric' && !empty($value) && !is_numeric($value)) {
                    $this->addError($field, "يجب أن يكون حقل {$field} عبارة عن رقم.");
                }
            }
        }

        return empty($this->errors);
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getFirstError(): ?string
    {
        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0] ?? null;
        }
        return null;
    }
}