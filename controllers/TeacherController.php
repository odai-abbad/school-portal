<?php
include "models/TeacherModel.php";

class TeacherController{
    private $model;
    public function __construct(){
        $this->model = new TeacherModel();
    }

    public function handle(){
        $action = $_GET['action'] ?? 'list';
        $id = $_GET['id'] ?? null;
        $errors = []; 

        if($action === 'add'){
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $first_name = trim($_POST['first_name']);
                $last_name  = trim($_POST['last_name']);
                $email      = trim($_POST['email']);

                // Validation
                if($first_name === '') $errors[] = "First name is required.";
                if($last_name === '')  $errors[] = "Last name is required.";
                if($email === '')       $errors[] = "Email is required.";
                elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";

                if(empty($errors)){
                    $this->model->insert($first_name, $last_name, $email);
                    header("Location: index.php?table=teachers");
                    exit;
                }
                else {
    
                    $teacher = [
                        'first_name' => $first_name,
                        'last_name'  => $last_name,
                        'email'      => $email
                    ];
                }
            }
            include __DIR__ . '/../views/teachers_form.php';
        }

        elseif($action === 'edit' && $id){
            $teacher = $this->model->getById($id);

            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $first_name = trim($_POST['first_name']);
                $last_name  = trim($_POST['last_name']);
                $email      = trim($_POST['email']);

                // Validation
                if($first_name === '') $errors[] = "First name is required.";
                if($last_name === '')  $errors[] = "Last name is required.";
                if($email === '')       $errors[] = "Email is required.";
                elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";

                if(empty($errors)){
                    $this->model->update($id, $first_name, $last_name, $email);
                    header("Location: index.php?table=teachers");
                    exit;
                }
            }
            include __DIR__ . '/../views/teachers_form.php';
        }

        elseif($action === 'delete' && $id){
            $this->model->delete($id);
            header("Location: index.php?table=teachers");
            exit;
        }

         else if ($action === 'restore' && $id) {
            $this->model->restore($id);
            header("Location: index.php?table=teachers&action=archived");
            exit;
        }

        else if ($action === 'archived') {
            $teachers = $this->model->getArchived();
            include __DIR__ . '/../views/teachers_archived.php';
        }

        else{
            $teachers = $this->model->getAll();
            include __DIR__ . '/../views/teachers_list.php';
        }
    }
}
?>
