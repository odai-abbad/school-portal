<?php
include "config.php";

class TeacherModel{
    private $conn;
    public function __construct(){
        global $conn;
        $this->conn = $conn;
    }
 
    public function getById($id){
        $id = mysqli_real_escape_string($this->conn, $id);
        $sql = "SELECT * FROM teacher WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }


    public function getAll(){
        $sql="select * from teacher WHERE deleted_at IS NULL ORDER BY id ASC";
        $teachers=[];
        $result=mysqli_query($this->conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $teachers[]=$row;
        }
        return $teachers;
    }

    public function insert($first_name,$last_name,$email){
        $first_name = mysqli_real_escape_string($this->conn, $first_name);
        $last_name = mysqli_real_escape_string($this->conn, $last_name);
        $email = mysqli_real_escape_string($this->conn, $email);
        $sql="insert into teacher (first_name, last_name, email) values('$first_name','$last_name','$email')";
        mysqli_query($this->conn,$sql);
    }

    public function delete($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE teacher SET deleted_at = NOW() WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function update($id,$first_name,$last_name,$email){
        $id = mysqli_real_escape_string($this->conn, $id);
        $first_name = mysqli_real_escape_string($this->conn, $first_name);
        $last_name = mysqli_real_escape_string($this->conn, $last_name);
        $email = mysqli_real_escape_string($this->conn, $email);
        $sql="update teacher 
             SET first_name='$first_name', last_name='$last_name', email='$email' 
             WHERE id='$id'";
        mysqli_query($this->conn,$sql);
    }

    public function restore($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE teacher SET deleted_at = NULL WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function getArchived(){
        $sql = "SELECT * FROM teacher WHERE deleted_at IS NOT NULL ORDER BY id ASC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

}
?>