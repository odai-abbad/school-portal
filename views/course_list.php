<div class="m-4">
    <h2>Courses</h2>
    <a href="index.php?table=course&action=archived" class="btn btn-warning mb-2">View Archived Courses</a>

<a href="index.php?table=course&action=add" class="btn btn-primary mb-2">Add Course</a>
<div style="overflow-x:auto;">
<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Actions</th>
</tr>
<?php foreach ($courses as $c): ?>
<tr>
    <td><?php echo $c['id']; ?></td>
    <td><?php echo $c['name']; ?></td>
    <td>
        <a href="index.php?table=course&action=edit&id=<?php echo $c['id']; ?>" 
        class="btn btn-sm btn-warning">Edit</a>

        <a href="index.php?table=course&action=delete&id=<?php echo $c['id']; ?>" 
        class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>