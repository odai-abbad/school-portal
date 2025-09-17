<div class="m-4">
<h2>Marks</h2>
 <a href="index.php?table=mark&action=archived" class="btn btn-warning mb-2">View Archived Marks</a>
<a href="index.php?table=mark&action=add" class="btn btn-primary mb-2">Add Mark</a>
<div style="overflow-x:auto;">
<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Course Name</th>
    <th>Mark</th>
    <th>Exam Type</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>
<?php foreach ($marks as $m): ?>
<tr>
    <td><?php echo $m['id']; ?></td>
    <td><?php echo $m['student_name']; ?></td>
    <td><?php echo $m['course_name']; ?></td>
    <td><?php echo $m['mark']; ?></td>
    <td><?php echo $m['exam_type']; ?></td>
    <td><?php echo $m['created_at']; ?></td>
    <td>
        <a href="index.php?table=mark&action=edit&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="index.php?table=mark&action=delete&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>
