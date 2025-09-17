<?php
include "models/MarkModel.php";

class MarkController{
    private $model;
    public function __construct(){
        $this->model=new MarkModel();
    }

    public function handle(){
        $action=$_GET['action'] ?? 'list';
        $id=$_GET['id'] ?? null;

        if($action === 'add'){
            $errors = [];
            $mark = [];

            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $student_id = $_POST['student_id'] ?? '';
                $course_id  = $_POST['course_id'] ?? '';
                $mark_value = $_POST['mark'] ?? '';
                $exam_type  = $_POST['exam_type'] ?? '';

                // VALIDATION
                if($student_id === '' || !is_numeric($student_id)) $errors[] = "Student ID is required and must be a number.";
                if($course_id === '' || !is_numeric($course_id)) $errors[] = "Course ID is required and must be a number.";
                if($mark_value === '' || !is_numeric($mark_value) || $mark_value < 0 || $mark_value > 100) $errors[] = "Mark is required and must be between 0 and 100.";
                if(!in_array($exam_type, ['quiz','midterm','final'])) $errors[] = "Exam type must be quiz, midterm, or final.";

                if(empty($errors)){
                    $this->model->insert($student_id, $course_id, $mark_value, $exam_type);
                    header("Location: index.php?table=mark");
                    exit;
                } else {
                    $mark = $_POST; 
                }
            }

            include __DIR__ . '/../views/mark_form.php';
        }

        elseif($action === 'delete' && $id){
            $this->model->delete($id);
            header("Location: index.php?table=mark");
            exit;
        }

        else if ($action === 'restore' && $id) {
            $this->model->restore($id);
            header("Location: index.php?table=mark&action=archived");
            exit;
        }

        else if ($action === 'archived') {
            $marks = $this->model->getArchived();
            include __DIR__ . '/../views/mark_archived.php';
        }

        elseif($action === 'edit' && $id){
            $mark=$this->model->getById($id);
            $errors = [];

            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $student_id = $_POST['student_id'] ?? '';
                $course_id  = $_POST['course_id'] ?? '';
                $mark_value = $_POST['mark'] ?? '';
                $exam_type  = $_POST['exam_type'] ?? '';

                // VALIDATION
                if($student_id === '' || !is_numeric($student_id)) $errors[] = "Student ID is required and must be a number.";
                if($course_id === '' || !is_numeric($course_id)) $errors[] = "Course ID is required and must be a number.";
                if($mark_value === '' || !is_numeric($mark_value) || $mark_value < 0 || $mark_value > 100) $errors[] = "Mark is required and must be between 0 and 100.";
                if(!in_array($exam_type, ['quiz','midterm','final'])) $errors[] = "Exam type must be quiz, midterm, or final.";

                if(empty($errors)){
                    $this->model->update($id, $student_id, $course_id, $mark_value, $exam_type);
                    header("Location: index.php?table=mark");
                    exit;
                } else {
                    $mark = $_POST; 
                }
            }

            include __DIR__ . '/../views/mark_form.php';
        }

        else{
            $marks=$this->model->getAll();
            include __DIR__ . '/../views/mark_list.php';
        }
    }
}
?>
