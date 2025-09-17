<?php
include "models/StudentModel.php";

class StudentController{
    private $model;
    public function __construct(){
        $this->model=new StudentModel();
    }

    public function handle(){
        $action=$_GET['action'] ?? 'list';
        $id=$_GET['id'] ?? null;

        if($action === 'add'){
            if($_SERVER['REQUEST_METHOD'] === 'POST'){

                $first_name = trim($_POST['first_name']);
                $last_name  = trim($_POST['last_name']);
                $email      = trim($_POST['email']);
                $gender     = $_POST['gender'] ?? '';
                $birth_date = $_POST['birth_date'] ?? '';

                $errors = [];

                // Validation
                if($first_name === '') $errors[] = "First name is required.";
                if($last_name === '')  $errors[] = "Last name is required.";
                if($email === '')      $errors[] = "Email is required.";
                elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
                if(!in_array($gender, ['male','female'])) $errors[] = "Gender must be male or female.";
                if($birth_date === '') $errors[] = "Birth date is required.";


                if(empty($errors)){
       
            $this->model->insert($first_name, $last_name, $email, $gender, $birth_date);
        header("Location: index.php?table=student");
        exit;
    } else {
        $student = [
            'first_name' => $first_name,
            'last_name'  => $last_name,
            'email'      => $email,
            'gender'     => $gender,
            'birth_date' => $birth_date
        ];
    }}
            include __DIR__ . '/../views/student_form.php';
        }

        elseif($action === 'delete' && $id){
            $this->model->delete($id);
            header("Location: index.php?table=student");
            exit;
        }

        else if ($action === 'restore' && $id) {
            $this->model->restore($id);
            header("Location: index.php?table=student&action=archived");
            exit;
        }

        else if ($action === 'archived') {
            $students = $this->model->getArchived();
            include __DIR__ . '/../views/student_archived.php';
        }

        elseif($action === 'edit' && $id){
            $student=$this->model->getById($id);
            if($_SERVER['REQUEST_METHOD'] === 'POST'){

                $first_name = trim($_POST['first_name']);
                $last_name  = trim($_POST['last_name']);
                $email      = trim($_POST['email']);
                $gender     = $_POST['gender'] ?? '';
                $birth_date = $_POST['birth_date'] ?? '';

                $errors = [];

                // Validation
                if($first_name === '') $errors[] = "First name is required.";
                if($last_name === '')  $errors[] = "Last name is required.";
                if($email === '')      $errors[] = "Email is required.";
                elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
                if(!in_array($gender, ['male','female'])) $errors[] = "Gender must be male or female.";
                if($birth_date === '') $errors[] = "Birth date is required.";


                if(empty($errors)){
       
            $this->model->update($first_name, $last_name, $email, $gender, $birth_date);
        header("Location: index.php?table=student");
        exit;
    } else {
        $student = [
            'first_name' => $first_name,
            'last_name'  => $last_name,
            'email'      => $email,
            'gender'     => $gender,
            'birth_date' => $birth_date
        ];
    }}



            include __DIR__ . '/../views/student_form.php';
        }

        else{
            $students=$this->model->getAll();
            include __DIR__ . '/../views/student_list.php';
        }
    }
}
?>