<section class="panel list-panel">

    <div class="panel-heading">

        <div>
            <p class="eyebrow">STUDENT DIRECTORY</p>
            <h2>Registered students</h2>
        </div>

        <span class="count-badge">
            <?= e(count($students)) ?>
        </span>

    </div>

    <form method="GET" action="index.php" class="search-form">

        <input type="search" name="q" value="<?= e($searchTerm) ?>"
            placeholder="Search name, email, or admission number" aria-label="Search students">

        <button type="submit" class="button button-primary">
            Search
        </button>

        <?php if ($searchTerm !== ''): ?>

            <a href="index.php" class="clear-link">
                Clear
            </a>

        <?php endif; ?>

    </form>

    <?php if ($students === []): ?>

        <div class="empty-state">

            <div class="empty-icon">S</div>

            <h3>No students found</h3>

            <p>
                <?= $searchTerm !== ''
                    ? 'Try another name, email, or admission number.'
                    : 'Register your first student using the form.' ?>
            </p>

        </div>

    <?php else: ?>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Admission number</th>
                        <th>Student name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($students as $student): ?>

                        <tr>

                            <td class="admission-cell">
                                <?= e($student['admission_number']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= e(
                                        $student['first_name']
                                        . ' '
                                        . $student['last_name']
                                    ) ?>
                                </strong>
                            </td>

                            <td><?= e($student['email']) ?></td>

                            <td><?= e($student['phone'] ?? '—') ?></td>

                            <td>
                                <?= e(
                                    date(
                                        'M j, Y',
                                        strtotime($student['created_at'])
                                    )
                                ) ?>
                            </td>

                            <td>

                                <div class="action-group">

                                    <a href="index.php?edit=<?= e($student['student_id']) ?>" class="button button-edit">
                                        Edit
                                    </a>

                                    <form method="POST" action="index.php"
                                        onsubmit="return confirm('Are you sure you want to delete this student?');">

                                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                                        <input type="hidden" name="action" value="delete">

                                        <input type="hidden" name="student_id" value="<?= e($student['student_id']) ?>">

                                        <button type="submit" class="button button-delete">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>