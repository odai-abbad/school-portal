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
<h2><?php echo isset($course) ? 'Edit' : 'Add'; ?> Course</h2>

<form method="POST">
    <div class="mb-2">
       Course Name: <select class="form-select" aria-label="course_name" name="name">
    <option value="Mathematics" <?= ($courses['name'] ?? '') == 'Mathematics' ? 'selected' : '' ?>>Mathematics</option>
    <option value="Physics" <?= ($course['name'] ?? '') == 'Physics' ? 'selected' : '' ?>>Physics</option>
    <option value="English" <?= ($course['name'] ?? '') == 'English' ? 'selected' : '' ?>>English</option>
    <option value="History" <?= ($course['name'] ?? '') == 'History' ? 'selected' : '' ?>>History</option>
    <option value="Chemistry" <?= ($course['name'] ?? '') == 'Chemistry' ? 'selected' : '' ?>>Chemistry</option>
    </select>
    </div> 
    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>