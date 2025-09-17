<?php
include 'views/partials/nav.php';
include 'controllers/CourseController.php'; 
include 'controllers/MarkController.php'; 
include 'controllers/StudentController.php'; 
include 'controllers/TeacherController.php'; 

$c_controller = new CourseController();
$m_controller = new MarkController();
$s_controller = new StudentController();
$t_controller = new TeacherController();

$table = $_GET['table'] ?? null; 

if($table === null){
    echo "<div class='m-5'>";
echo "<h1 class='mb-4'>Welcome to School Management System</h1>";
echo "<p>Please choose a table:</p>";
echo "<div class='row text-center'>";

echo "<div class='col-sm-12 col-md-6 col-lg-3'><a href='index.php?table=teachers' class='btn btn-primary w-100 p-3 my-1'>Teachers</a></div>";
echo "<div class='col-sm-12 col-md-6 col-lg-3'><a href='index.php?table=student' class='btn btn-warning w-100 p-3 my-1'>Students</a></div>";
echo "<div class='ccol-sm-12 col-md-6 col-lg-3'><a href='index.php?table=course' class='btn btn-danger w-100 p-3 my-1'>Courses</a></div>";
echo "<div class='col-sm-12 col-md-6 col-lg-3'><a href='index.php?table=mark' class='btn btn-dark w-100 p-3 my-1'>Marks</a></div>";

echo "</div>";
echo "</div>";

} else {
    switch($table){
        case 'teachers':
            $t_controller->handle();
            break;
        case 'student':
            $s_controller->handle();
            break;
        case 'course':
            $c_controller->handle();
            break;
        case 'mark':
            $m_controller->handle();
            break;
        default:
            echo "Table not found";
    }
}
?>
