<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">

    <section class="welcome-section">

        <div>
            <p class="eyebrow">STUDENT RECORDS</p>

            <h1>Manage your students.</h1>

            <p class="welcome-text">
                Register, search, update, and manage student information.
            </p>
        </div>

        <div class="student-summary">
            <span>Total registered students</span>
            <strong>
                <?= e($totalStudents) ?>
            </strong>
        </div>

    </section>

    <?php if (is_array($flashMessage)): ?>

        <div class="alert alert-<?= e($flashMessage['type'] ?? 'info') ?>">
            <?= e($flashMessage['message'] ?? '') ?>
        </div>

    <?php endif; ?>

    <?php if ($pageError !== null): ?>

        <div class="alert alert-error">
            <?= e($pageError) ?>
        </div>

    <?php endif; ?>

    <?php if ($errors !== []): ?>

        <div class="alert alert-error">

            <strong>Please correct the following:</strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li>
                        <?= e($error) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        </div>

    <?php endif; ?>

    <section class="workspace-grid">

        <?php require __DIR__ . '/form.php'; ?>

        <?php require __DIR__ . '/list.php'; ?>

    </section>

</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>