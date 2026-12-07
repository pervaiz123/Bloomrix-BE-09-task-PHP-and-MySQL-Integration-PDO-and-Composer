<section class="panel form-panel">

    <div class="panel-heading">

        <div>
            <p class="eyebrow">
                <?= $isEditing ? 'STUDENT RECORD' : 'NEW REGISTRATION' ?>
            </p>

            <h2>
                <?= $isEditing ? 'Edit student' : 'Register a student' ?>
            </h2>
        </div>

        <span class="heading-icon">
            <?= $isEditing ? '✎' : '+' ?>
        </span>

    </div>

    <form method="POST" action="index.php" class="student-form">

        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">

        <?php if ($isEditing): ?>

            <input type="hidden" name="student_id" value="<?= e($editingStudent['student_id']) ?>">

        <?php endif; ?>

        <div class="form-row">

            <div class="form-group">

                <label for="first_name">First name</label>

                <input type="text" id="first_name" name="first_name" maxlength="60" placeholder="Enter first name"
                    value="<?= e($formData['first_name'] ?? '') ?>" required>

            </div>

            <div class="form-group">

                <label for="last_name">Last name</label>

                <input type="text" id="last_name" name="last_name" maxlength="60" placeholder="Enter last name"
                    value="<?= e($formData['last_name'] ?? '') ?>" required>

            </div>

        </div>

        <div class="form-group">

            <label for="email">Email address</label>

            <input type="email" id="email" name="email" maxlength="254" placeholder="student@example.com"
                value="<?= e($formData['email'] ?? '') ?>" required>

        </div>

        <div class="form-row">

            <div class="form-group">

                <label for="phone">Phone number</label>

                <input type="tel" id="phone" name="phone" maxlength="25" placeholder="03XXXXXXXXX"
                    value="<?= e($formData['phone'] ?? '') ?>">

            </div>

            <div class="form-group">

                <label for="date_of_birth">Date of birth</label>

                <input type="date" id="date_of_birth" name="date_of_birth" max="<?= e(date('Y-m-d')) ?>"
                    value="<?= e($formData['date_of_birth'] ?? '') ?>">

            </div>

        </div>

        <div class="form-group">

            <label for="address">Address</label>

            <textarea id="address" name="address" rows="4" maxlength="1000"
                placeholder="Enter student address"><?= e($formData['address'] ?? '') ?></textarea>

        </div>

        <button type="submit" class="button button-primary button-full">
            <?= $isEditing ? 'Save Changes' : 'Register Student' ?>
        </button>

        <?php if ($isEditing): ?>

            <a href="index.php" class="cancel-link">
                Cancel editing
            </a>

        <?php endif; ?>

    </form>

</section>