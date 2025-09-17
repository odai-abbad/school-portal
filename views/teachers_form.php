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
<h2><?php echo isset($teacher) ? 'Edit' : 'Add'; ?> Teacher</h2>

<form method="post">
    <div class="mb-2">
        First Name: <input type="text" name="first_name" class="form-control" value="<?php echo $teacher['first_name'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Last Name: <input type="text" name="last_name" class="form-control" value="<?php echo $teacher['last_name'] ?? ''; ?>">
    </div>
    <div class="mb-2">
        Email: <input type="email" name="email" class="form-control" value="<?php echo $teacher['email'] ?? ''; ?>">
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>