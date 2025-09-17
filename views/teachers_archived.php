<div class="m-4">
<h2>Archived Teachers</h2>

<a href="index.php?table=teachers" class="btn btn-primary mb-3">Back to Teachers</a>

<?php if (!empty($teachers)): ?>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Deleted At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($teachers as $teacher): ?>
        <tr>
            <td><?= htmlspecialchars($teacher['id']) ?></td>
            <td><?= htmlspecialchars($teacher['first_name']) ?></td>
            <td><?= htmlspecialchars($teacher['last_name']) ?></td>
            <td><?= htmlspecialchars($teacher['email']) ?></td>
            <td><?= htmlspecialchars($teacher['deleted_at']) ?></td>
            <td>
                <a href="index.php?table=teachers&action=restore&id=<?= $teacher['id'] ?>" 
                   class="btn btn-success btn-sm">Restore</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No archived teachers found.</p>
<?php endif; ?>
</div>
