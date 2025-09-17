<div class="m-4">
<h2>Students</h2>
<a href="index.php?table=student&action=archived" class="btn btn-warning mb-2">View Archived Students</a>
<a href="index.php?table=student&action=add" class="btn btn-primary mb-2">Add Student</a>
<div style="overflow-x:auto;">
<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Gender</th>
    <th>Birth Date</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>
<?php foreach ($students as $s): ?>
<tr>
    <td><?php echo $s['id']; ?></td>
    <td><?php echo $s['first_name']; ?></td>
    <td><?php echo $s['last_name']; ?></td>
    <td><?php echo $s['email']; ?></td>
    <td><?php echo $s['gender']; ?></td>
    <td><?php echo $s['birth_date']; ?></td>
    <td><?php echo $s['created_at']; ?></td>
    <td>
        <a href="index.php?table=student&action=edit&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="index.php?table=student&action=delete&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>
