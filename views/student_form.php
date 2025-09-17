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
<h2><?php echo isset($student) ? 'Edit' : 'Add'; ?> Student</h2>

<form method="post">
    <div class="mb-2">
        First Name: <input type="text" name="first_name" class="form-control" value="<?php echo $student['first_name'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Last Name: <input type="text" name="last_name" class="form-control" value="<?php echo $student['last_name'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Email: <input type="email" name="email" class="form-control" value="<?php echo $student['email'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Gender: <select class="form-select" aria-label="gender" name="gender">
        <option value="male" <?= ($student['gender'] ?? '') == 'male' ? 'selected' : '' ?>>Male</option>
        <option value="female" <?= ($student['gender'] ?? '') == 'female' ? 'selected' : '' ?>>Female</option>
    </select>
    </div>
    <div class="mb-2">
        Birth Date: <input type="date" name="birth_date" class="form-control" value="<?php echo $student['birth_date'] ?? ''; ?>">
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>