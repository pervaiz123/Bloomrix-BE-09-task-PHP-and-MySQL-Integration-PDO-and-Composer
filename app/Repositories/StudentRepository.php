<?php

declare(strict_types=1);

namespace BloomRix\BE09\Repositories;

use BloomRix\BE09\Database\Database;
use PDO;
use RuntimeException;

final class StudentRepository
{
    public function __construct(
        private readonly Database $database
    ) {
    }

    /**
     * Retrieve all students.
     */
    public function all(): array
    {
        $statement = $this->database
            ->getConnection()
            ->prepare(
                'SELECT
                    student_id,
                    admission_number,
                    first_name,
                    last_name,
                    email,
                    phone,
                    date_of_birth,
                    address,
                    created_at,
                    updated_at
                 FROM students
                 ORDER BY created_at DESC, student_id DESC'
            );

        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * Search students by admission number, name, or email.
     */
    public function search(string $term): array
    {
        $pdo = $this->database->getConnection();

        $statement = $pdo->prepare(
            'SELECT
                student_id,
                admission_number,
                first_name,
                last_name,
                email,
                phone,
                date_of_birth,
                address,
                created_at,
                updated_at
             FROM students
             WHERE admission_number LIKE :admission_number
                OR first_name LIKE :first_name
                OR last_name LIKE :last_name
                OR email LIKE :email
             ORDER BY created_at DESC, student_id DESC'
        );

        $searchTerm = '%' . $term . '%';

        $statement->execute([
            'admission_number' => $searchTerm,
            'first_name' => $searchTerm,
            'last_name' => $searchTerm,
            'email' => $searchTerm,
        ]);

        return $statement->fetchAll();
    }

    /**
     * Find one student by ID.
     */
    public function findById(int $studentId): ?array
    {
        $statement = $this->database
            ->getConnection()
            ->prepare(
                'SELECT
                    student_id,
                    admission_number,
                    first_name,
                    last_name,
                    email,
                    phone,
                    date_of_birth,
                    address,
                    created_at,
                    updated_at
                 FROM students
                 WHERE student_id = :student_id
                 LIMIT 1'
            );

        $statement->execute([
            'student_id' => $studentId,
        ]);

        $student = $statement->fetch();

        return $student === false ? null : $student;
    }

    /**
     * Insert a student and retrieve the saved record atomically.
     */
    public function create(array $data): array
    {
        return $this->database->transaction(
            function (PDO $pdo) use ($data): array {
                $statement = $pdo->prepare(
                    'INSERT INTO students (
                        admission_number,
                        first_name,
                        last_name,
                        email,
                        phone,
                        date_of_birth,
                        address
                    )
                    VALUES (
                        :admission_number,
                        :first_name,
                        :last_name,
                        :email,
                        :phone,
                        :date_of_birth,
                        :address
                    )'
                );

                $statement->execute([
                    'admission_number' => $data['admission_number'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'date_of_birth' => $data['date_of_birth'],
                    'address' => $data['address'],
                ]);

                $studentId = (int) $pdo->lastInsertId();

                $student = $this->findUsingConnection(
                    $pdo,
                    $studentId
                );

                if ($student === null) {
                    throw new RuntimeException(
                        'The registered student could not be retrieved.'
                    );
                }

                return $student;
            }
        );
    }

    /**
     * Update a student and retrieve the updated record atomically.
     */
    public function update(int $studentId, array $data): array
    {
        return $this->database->transaction(
            function (PDO $pdo) use ($studentId, $data): array {
                $statement = $pdo->prepare(
                    'UPDATE students
                     SET
                        first_name = :first_name,
                        last_name = :last_name,
                        email = :email,
                        phone = :phone,
                        date_of_birth = :date_of_birth,
                        address = :address
                     WHERE student_id = :student_id'
                );

                $statement->execute([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'date_of_birth' => $data['date_of_birth'],
                    'address' => $data['address'],
                    'student_id' => $studentId,
                ]);

                $student = $this->findUsingConnection(
                    $pdo,
                    $studentId
                );

                if ($student === null) {
                    throw new RuntimeException(
                        'The student could not be found after updating.'
                    );
                }

                return $student;
            }
        );
    }

    /**
     * Delete a student by ID.
     */
    public function delete(int $studentId): bool
    {
        $statement = $this->database
            ->getConnection()
            ->prepare(
                'DELETE FROM students
                 WHERE student_id = :student_id'
            );

        $statement->execute([
            'student_id' => $studentId,
        ]);

        return $statement->rowCount() > 0;
    }

    /**
     * Count all student records.
     */
    public function count(): int
    {
        $statement = $this->database
            ->getConnection()
            ->prepare(
                'SELECT COUNT(*) FROM students'
            );

        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    /**
     * Retrieve a student using an existing transaction connection.
     */
    private function findUsingConnection(
        PDO $pdo,
        int $studentId
    ): ?array {
        $statement = $pdo->prepare(
            'SELECT
                student_id,
                admission_number,
                first_name,
                last_name,
                email,
                phone,
                date_of_birth,
                address,
                created_at,
                updated_at
             FROM students
             WHERE student_id = :student_id
             LIMIT 1'
        );

        $statement->execute([
            'student_id' => $studentId,
        ]);

        $student = $statement->fetch();

        return $student === false ? null : $student;
    }
}