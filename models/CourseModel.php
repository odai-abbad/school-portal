<?php
include "config.php";

class CourseModel{
    private $conn;
    public function __construct(){
        global $conn;
        $this->conn = $conn;
    }

    public function getById($id){
    $id = mysqli_real_escape_string($this->conn, $id);
    $sql = "SELECT * FROM course WHERE id='$id'";
    $result = mysqli_query($this->conn, $sql);
    return mysqli_fetch_assoc($result);
    }
    
    public function getAll(){
        $sql="select * from course WHERE deleted_at IS NULL ORDER BY id ASC";
        $courses=[];
        $result=mysqli_query($this->conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $courses[]=$row;
        }
        return $courses;
    }

    public function insert($name){
        $name=mysqli_real_escape_string($this->conn,$name);
        $sql="insert into course (name) values ('$name')";
        mysqli_query($this->conn,$sql);
    }

    public function delete($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE course SET deleted_at = NOW() WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function update($id, $name){
        $id=mysqli_real_escape_string($this->conn,$id);
        $name=mysqli_real_escape_string($this->conn,$name);
        $sql="update course set name='$name' where id='$id'";
        mysqli_query($this->conn,$sql);
    }

    public function restore($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE course SET deleted_at = NULL WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function getArchived(){
        $sql = "SELECT * FROM course WHERE deleted_at IS NOT NULL ORDER BY id ASC";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

}
?>