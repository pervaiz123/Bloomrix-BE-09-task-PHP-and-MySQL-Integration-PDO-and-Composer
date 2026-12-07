<?php

declare(strict_types=1);

use BloomRix\BE09\Exceptions\StudentValidationException;
use BloomRix\BE09\Security\Csrf;
use PDOException;
use Throwable;

// Configure secure session handling before starting the session.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('BE09_STUDENT_SESSION');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

// Escape values before displaying them in HTML.
function e(mixed $value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Read string input safely.
function inputString(array $source, string $key): string
{
    $value = $source[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

// Store a temporary message in the session.
function setFlashMessage(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message,
    ];
}

// Redirect after a successfully processed POST request.
function redirectToIndex(): never
{
    header('Location: index.php', true, 303);
    exit;
}

// Allow only GET and POST requests.
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (!in_array($requestMethod, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Method not allowed.');
}

// Load Composer, environment settings, database, and business logic.
$services = require dirname(__DIR__) . '/app/bootstrap.php';

$studentService = $services['students'];

// Retrieve the latest one-time message.
$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

// Initialize page state.
$errors = [];

$pageError = null;

$searchTerm = inputString($_GET, 'q');

$editingId = null;
$editingStudent = null;

$formData = [
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'phone' => '',
    'date_of_birth' => '',
    'address' => '',
];

$csrfToken = Csrf::token();

/**
 * Handle all form submissions.
 */
if ($requestMethod === 'POST') {
    // Verify the CSRF token before processing any action.
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        setFlashMessage(
            'error',
            'Your session expired or the request was invalid. Please try again.'
        );

        redirectToIndex();
    }

    $action = strtolower(inputString($_POST, 'action'));

    if ($action === 'create' || $action === 'update') {
        $formData = [
            'first_name' => inputString($_POST, 'first_name'),
            'last_name' => inputString($_POST, 'last_name'),
            'email' => inputString($_POST, 'email'),
            'phone' => inputString($_POST, 'phone'),
            'date_of_birth' => inputString($_POST, 'date_of_birth'),
            'address' => inputString($_POST, 'address'),
        ];

        if ($action === 'update') {
            $studentIdInput = inputString($_POST, 'student_id');

            if (
                $studentIdInput === ''
                || !ctype_digit($studentIdInput)
            ) {
                $errors[] = 'A valid student record must be selected.';
            } else {
                $editingId = (int) $studentIdInput;
            }
        }

        if ($errors === []) {
            try {
                if ($action === 'create') {
                    $studentService->create($formData);

                    setFlashMessage(
                        'success',
                        'Student registered successfully.'
                    );
                } else {
                    $studentService->update(
                        $editingId,
                        $formData
                    );

                    setFlashMessage(
                        'success',
                        'Student information updated successfully.'
                    );
                }

                redirectToIndex();
            } catch (StudentValidationException $exception) {
                $errors = $exception->getErrors();
            } catch (PDOException $exception) {
                error_log($exception->getMessage());

                if (
                    (string) $exception->getCode() === '23000'
                ) {
                    $errors[] = 'This email address or student information is already registered.';
                } else {
                    $errors[] = 'A database error occurred. Please try again.';
                }
            } catch (Throwable $exception) {
                error_log($exception->getMessage());

                $errors[] = 'Unable to save the student record. Please try again.';
            }
        }
    } elseif ($action === 'delete') {
        $studentIdInput = inputString($_POST, 'student_id');

        if (
            $studentIdInput === ''
            || !ctype_digit($studentIdInput)
        ) {
            setFlashMessage(
                'error',
                'A valid student record must be selected.'
            );

            redirectToIndex();
        }

        try {
            $deleted = $studentService->delete(
                (int) $studentIdInput
            );

            setFlashMessage(
                $deleted ? 'success' : 'error',
                $deleted
                ? 'Student deleted successfully.'
                : 'The selected student could not be found.'
            );
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            setFlashMessage(
                'error',
                'A database error occurred while deleting the student.'
            );
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            setFlashMessage(
                'error',
                'Unable to delete the student record.'
            );
        }

        redirectToIndex();
    } else {
        setFlashMessage(
            'error',
            'Invalid request. Please try again.'
        );

        redirectToIndex();
    }
}

// Load the selected student for editing.
if (
    $requestMethod === 'GET'
    && isset($_GET['edit'])
) {
    $editInput = $_GET['edit'];

    if (
        !is_string($editInput)
        || !ctype_digit($editInput)
        || (int) $editInput <= 0
    ) {
        setFlashMessage(
            'error',
            'The requested student record is invalid.'
        );

        redirectToIndex();
    }

    $editingId = (int) $editInput;
}

if ($editingId !== null) {
    try {
        $editingStudent = $studentService->findById($editingId);

        if ($editingStudent === null) {
            setFlashMessage(
                'error',
                'The requested student could not be found.'
            );

            redirectToIndex();
        }

        // Populate the form only when opening the edit page.
        if ($requestMethod === 'GET') {
            $formData = [
                'first_name' => $editingStudent['first_name'],
                'last_name' => $editingStudent['last_name'],
                'email' => $editingStudent['email'],
                'phone' => $editingStudent['phone'] ?? '',
                'date_of_birth' => $editingStudent['date_of_birth'] ?? '',
                'address' => $editingStudent['address'] ?? '',
            ];
        }
    } catch (Throwable $exception) {
        error_log($exception->getMessage());

        $pageError = 'Unable to retrieve the selected student record.';
        $editingId = null;
        $editingStudent = null;
    }
}

// Retrieve students and summary information.
$students = [];
$totalStudents = 0;

try {
    $students = $searchTerm !== ''
        ? $studentService->search($searchTerm)
        : $studentService->all();

    $totalStudents = $studentService->count();
} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $pageError = $pageError
        ?? 'Unable to load student records. Check your database configuration and connection.';
}

$isEditing = $editingId !== null;

$pageTitle = $isEditing
    ? 'Edit Student'
    : 'Student Management';

// Display the application.
require dirname(__DIR__) . '/views/students/index.php';