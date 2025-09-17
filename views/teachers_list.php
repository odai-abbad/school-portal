<div class="m-4">
<h2>Teachers</h2>
<a href="index.php?table=teachers&action=archived" class="btn btn-warning mb-2">View Archived Teachers</a>
<a href="index.php?table=teachers&action=add" class="btn btn-primary mb-2">Add Teacher</a>

<div style="overflow-x:auto;">
<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Actions</th>
</tr>
<?php foreach ($teachers as $t): ?>
<tr>
    <td><?php echo $t['id']; ?></td>
    <td><?php echo $t['first_name']; ?></td>
    <td><?php echo $t['last_name']; ?></td>
    <td><?php echo $t['email']; ?></td>
    <td>
        <a href="index.php?table=teachers&action=edit&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="index.php?table=teachers&action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>
