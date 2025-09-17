<?php if(!empty($errors)): // Validation ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="m-4">
<h2><?php echo ($_GET['action'] ?? '') === 'edit' ? 'Edit' : 'Add'; ?> Mark</h2>


<form method="post">
    <div class="mb-2">
        Student_Id: <input type="number" min="1" name="student_id" class="form-control" value="<?php echo $mark['student_id'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Course Id: <input type="number" min="1" name="course_id" class="form-control" value="<?php echo $mark['course_id'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Mark: <input type="number" name="mark" min="0" max="100" step="0.5"
         class="form-control" value="<?php echo $mark['mark'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Exam Type: <select class="form-select" aria-label="exam_type" name="exam_type">
    <option value="quiz" <?= ($mark['exam_type'] ?? '') == 'quiz' ? 'selected' : '' ?>>Quiz</option>
    <option value="midterm" <?= ($mark['exam_type'] ?? '') == 'midterm' ? 'selected' : '' ?>>Midterm</option>
    <option value="final" <?= ($mark['exam_type'] ?? '') == 'final' ? 'selected' : '' ?>>Final</option>
</select>
    </select>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>
