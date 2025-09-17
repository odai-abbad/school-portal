<?php
include "models/CourseModel.php";

class CourseController{
    private $model;
    public function __construct(){
        $this->model=new CourseModel();
    }

    public function handle(){
        $action=$_GET['action'] ?? 'list';
        $id=$_GET['id'] ?? null;

        if($action === 'add'){
             if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $name = trim($_POST['name']);
               
                // Validation
                if($name === '') $errors[] = "Course name is required.";
                if(empty($errors)){
                    $this->model->insert($name);
                    header("Location: index.php?table=course");
                    exit;
                }
                else {
    
                    $course = [
                        'name' => $name,
                    ];
                }
            }
            include __DIR__ . '/../views/course_form.php';
        }

        else if($action === 'delete' && $id){
            $this->model->delete($id);
            header("Location: index.php?table=course");
            exit;
        }

        else if ($action === 'restore' && $id) {
            $this->model->restore($id);
            header("Location: index.php?table=course&action=archived");
            exit;
        }

        else if ($action === 'archived') {
            $courses = $this->model->getArchived();
            include __DIR__ . '/../views/course_archived.php';
        }

        else if($action === 'edit' && $id){
            $course=$this->model->getById($id);
            
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $this->model->update($id,$_POST['name']);
                header("Location: index.php?table=course");
                exit;
            }
            include __DIR__ . '/../views/course_form.php';
        }

        else{
             $courses=$this->model->getAll();
             include __DIR__ . '/../views/course_list.php';
        }

    }
}
?>