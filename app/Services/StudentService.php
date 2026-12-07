<?php

declare(strict_types=1);

namespace BloomRix\BE09\Services;

use BloomRix\BE09\Exceptions\StudentValidationException;
use BloomRix\BE09\Repositories\StudentRepository;
use DateTimeImmutable;
use RuntimeException;

final class StudentService
{
    public function __construct(
        private readonly StudentRepository $students
    ) {
    }

    /**
     * Retrieve all students.
     */
    public function all(): array
    {
        return $this->students->all();
    }

    /**
     * Search student records.
     */
    public function search(string $term): array
    {
        $term = trim($term);

        if ($term === '') {
            return $this->all();
        }

        return $this->students->search($term);
    }

    /**
     * Find a student by ID.
     */
    public function findById(int $studentId): ?array
    {
        if ($studentId <= 0) {
            return null;
        }

        return $this->students->findById($studentId);
    }

    /**
     * Return the total number of students.
     */
    public function count(): int
    {
        return $this->students->count();
    }

    /**
     * Register a new student.
     */
    public function create(array $input): array
    {
        $data = $this->validate($input);

        $data['admission_number'] = sprintf(
            'BE09-%s-%s',
            date('Y'),
            strtoupper(bin2hex(random_bytes(4)))
        );

        return $this->students->create($data);
    }

    /**
     * Update an existing student.
     */
    public function update(int $studentId, array $input): array
    {
        if ($studentId <= 0) {
            throw new StudentValidationException([
                'A valid student record must be selected.',
            ]);
        }

        if ($this->students->findById($studentId) === null) {
            throw new RuntimeException(
                'The selected student does not exist.'
            );
        }

        $data = $this->validate($input);

        return $this->students->update($studentId, $data);
    }

    /**
     * Delete a student.
     */
    public function delete(int $studentId): bool
    {
        if ($studentId <= 0) {
            return false;
        }

        return $this->students->delete($studentId);
    }

    /**
     * Read a string field without accepting unexpected input types.
     */
    private function inputString(array $input, string $key): string
    {
        $value = $input[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    /**
     * Count characters while supporting UTF-8.
     */
    private function length(string $value): int
    {
        return function_exists('mb_strlen')
            ? mb_strlen($value, 'UTF-8')
            : strlen($value);
    }

    /**
     * Normalize and validate submitted student information.
     */
    private function validate(array $input): array
    {
        $errors = [];

        $firstName = trim(
            str_replace("\0", '', $this->inputString($input, 'first_name'))
        );

        $lastName = trim(
            str_replace("\0", '', $this->inputString($input, 'last_name'))
        );

        $email = strtolower(
            trim(str_replace("\0", '', $this->inputString($input, 'email')))
        );

        $phone = trim(
            str_replace("\0", '', $this->inputString($input, 'phone'))
        );

        $dateOfBirth = trim(
            $this->inputString($input, 'date_of_birth')
        );

        $address = trim(
            str_replace("\0", '', $this->inputString($input, 'address'))
        );

        $firstName = preg_replace('/\s+/u', ' ', $firstName)
            ?? $firstName;

        $lastName = preg_replace('/\s+/u', ' ', $lastName)
            ?? $lastName;

        // Validate first name.
        if ($firstName === '') {
            $errors[] = 'First name is required.';
        } elseif (
            $this->length($firstName) > 60
            || strlen($firstName) > 240
        ) {
            $errors[] = 'First name cannot exceed 60 characters.';
        }

        // Validate last name.
        if ($lastName === '') {
            $errors[] = 'Last name is required.';
        } elseif (
            $this->length($lastName) > 60
            || strlen($lastName) > 240
        ) {
            $errors[] = 'Last name cannot exceed 60 characters.';
        }

        // Validate email address.
        if ($email === '') {
            $errors[] = 'Email address is required.';
        } elseif (
            strlen($email) > 254
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Validate optional phone number.
        if (
            $phone !== ''
            && (
                strlen($phone) > 25
                || !preg_match('/^[0-9+\-()\s]{7,25}$/', $phone)
            )
        ) {
            $errors[] = 'Please enter a valid phone number.';
        }

        // Validate optional date of birth.
        if ($dateOfBirth !== '') {
            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $dateOfBirth
            );

            $dateErrors = DateTimeImmutable::getLastErrors();

            $validDate = (
                $date !== false
                && (
                    $dateErrors === false
                    || (
                        $dateErrors['warning_count'] === 0
                        && $dateErrors['error_count'] === 0
                    )
                )
                && $date->format('Y-m-d') === $dateOfBirth
                && $date <= new DateTimeImmutable('today')
            );

            if (!$validDate) {
                $errors[] = 'Please enter a valid date of birth.';
            }
        }

        // Validate optional address.
        if (
            $this->length($address) > 1000
            || strlen($address) > 4000
        ) {
            $errors[] = 'Address cannot exceed 1000 characters.';
        }

        if ($errors !== []) {
            throw new StudentValidationException($errors);
        }

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'date_of_birth' => $dateOfBirth !== ''
                ? $dateOfBirth
                : null,
            'address' => $address !== '' ? $address : null,
        ];
    }
}