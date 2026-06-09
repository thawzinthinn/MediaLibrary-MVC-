<?php

namespace App\Http\Requests;

use App\inc\Database;

abstract class BaseRequest
{
    protected array $data;
    protected array $errors = [];

    public function __construct()
    {
        $this->data = array_map('trim', $_POST);
        $this->prepareForValidation();
    }

    protected function prepareForValidation(): void
    {
    }

    // each request defines rules
    abstract public function rules(): array;

    public function validate(): bool
    {
        foreach ($this->rules() as $field => $rules) {

            $value = $this->data[$field] ?? null;

            // REQUIRED
            if (($rules['required'] ?? false) && empty($value)) {
                $this->errors[$field] = "$field is required";
                continue;
            }

            // MIN LENGTH
            if (isset($rules['min']) && strlen($value) < $rules['min']) {
                $this->errors[$field] = "$field must be at least {$rules['min']} characters";
            }

            // EMAIL VALIDATION
            if (($rules['email'] ?? false)) {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "Invalid email format";
                }
            }

            // UNIQUE VALUE CHECK
            if (isset($rules['unique']) && !empty($value)) {
                $table = $rules['unique'];

                try {
                    $stmt = Database::getConnection()->prepare(
                        "SELECT COUNT(*) FROM `{$table}` WHERE `{$field}` = :value"
                    );
                    $stmt->execute(['value' => $value]);
                    $count = (int) $stmt->fetchColumn();

                    if ($count > 0) {
                        $this->errors[$field] = "$field already exists";
                    }
                } catch (\PDOException $e) {
                    $this->errors[$field] = "Unable to validate $field uniqueness";
                }
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function data(): array
    {
        return $this->data;
    }
}