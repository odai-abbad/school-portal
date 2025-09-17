<div class="m-4">
<h2>Archived Marks</h2>
<a href="index.php?table=mark" class="btn btn-primary mb-3">Back to Marks</a>

<?php if (!empty($marks)): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Course</th>
                <th>Mark</th>
                <th>Exam Type</th>
                <th>Deleted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($marks as $mark): ?>
            <tr>
                <td><?= htmlspecialchars($mark['id']) ?></td>
                <td><?= htmlspecialchars($mark['student_name']) ?></td>
                <td><?= htmlspecialchars($mark['course_name']) ?></td>
                <td><?= htmlspecialchars($mark['mark']) ?></td>
                <td><?= htmlspecialchars($mark['exam_type']) ?></td>
                <td><?= htmlspecialchars($mark['deleted_at']) ?></td>
                <td>
                    <a href="index.php?table=mark&action=restore&id=<?= $mark['id'] ?>" 
                       class="btn btn-success btn-sm">Restore</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No archived marks found.</p>
<?php endif; ?>
</div>
