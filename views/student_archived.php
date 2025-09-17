<div class="m-4">
<h2>Archived Students</h2>

<a href="index.php?table=student" class="btn btn-primary mb-3">Back to Students</a>

<?php if (!empty($students)): ?>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Birth Date</th>
            <th>Deleted At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= htmlspecialchars($student['id']) ?></td>
            <td><?= htmlspecialchars($student['first_name']) ?></td>
            <td><?= htmlspecialchars($student['last_name']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= htmlspecialchars($student['gender']) ?></td>
            <td><?= htmlspecialchars($student['birth_date']) ?></td>
            <td><?= htmlspecialchars($student['deleted_at']) ?></td>
            <td>
                <a href="index.php?table=student&action=restore&id=<?= $student['id'] ?>" class="btn btn-success btn-sm">Restore</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No archived students found.</p>
<?php endif; ?>
</div>
