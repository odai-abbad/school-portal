<?php
include "config.php";

class StudentModel{
    private $conn;
    public function __construct(){
        global $conn;
        $this->conn = $conn;
    }

    public function getById($id){
        $id = mysqli_real_escape_string($this->conn, $id);
        $sql = "SELECT * FROM student WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }


    public function getAll(){
        $sql="select * from student WHERE deleted_at IS NULL ORDER BY id ASC";
        $students=[];
        $result=mysqli_query($this->conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $students[]=$row;
        }
        return $students;
    }

    public function insert($first_name,$last_name,$email,$gender,$birth_date){
        $first_name = mysqli_real_escape_string($this->conn, $first_name);
        $last_name = mysqli_real_escape_string($this->conn, $last_name);
        $email = mysqli_real_escape_string($this->conn, $email);
        $gender = mysqli_real_escape_string($this->conn, $gender);
        $birth_date = mysqli_real_escape_string($this->conn, $birth_date);
        $sql="insert into student (first_name, last_name, email, gender, birth_dat e)
        values('$first_name','$last_name','$email',
        '$gender','$birth_date')";
        mysqli_query($this->conn,$sql);
    }

    public function delete($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE student SET deleted_at = NOW() WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function update($id,$first_name,$last_name,$email,$gender,$birth_date){
        $first_name = mysqli_real_escape_string($this->conn, $first_name);
        $last_name = mysqli_real_escape_string($this->conn, $last_name);
        $email = mysqli_real_escape_string($this->conn, $email);
        $gender = mysqli_real_escape_string($this->conn, $gender);
        $birth_date = mysqli_real_escape_string($this->conn, $birth_date);
        $sql="update student 
             SET first_name='$first_name', last_name='$last_name', email='$email'
             ,gender='$gender', birth_date='$birth_date' 
             WHERE id='$id'";
        mysqli_query($this->conn,$sql);
    }

    public function restore($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE student SET deleted_at = NULL WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function getArchived(){
        $sql = "SELECT * FROM student WHERE deleted_at IS NOT NULL ORDER BY id ASC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

}
?>