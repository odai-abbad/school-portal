<div class="m-4">
    <h1>Archived Courses</h1>
    <a href="index.php?table=course" class="btn btn-secondary mb-3">Back to Courses</a>

    <?php if(empty($courses)): ?>
        <p>No archived courses found.</p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Deleted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($courses as $course): ?>
                <tr>
                    <td><?= $course['id'] ?></td>
                    <td><?= htmlspecialchars($course['name']) ?></td>
                    <td><?= $course['deleted_at'] ?></td>
                    <td>
                        <a href="index.php?table=course&action=restore&id=<?= $course['id'] ?>" 
                           class="btn btn-success btn-sm">Restore</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
