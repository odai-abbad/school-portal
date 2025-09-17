<?php
include "config.php";

class MarkModel{
    private $conn;
    public function __construct(){
        global $conn;
        $this->conn = $conn;
    }

    public function getById($id){
        $id = mysqli_real_escape_string($this->conn, $id);
        $sql = "SELECT * FROM mark WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function getAll(){
        $sql="select 
        mark.id,
        concat(student.first_name,' ',student.last_name) AS student_name,
        course.name AS course_name,
        mark.mark,mark.exam_type,mark.created_at
        from mark
        JOIN student ON mark.student_id = student.id
        JOIN course ON mark.course_id = course.id
        WHERE mark.deleted_at IS NULL 
        AND student.deleted_at IS NULL 
        AND course.deleted_at IS NULL
        ORDER BY mark.id ASC";
        $marks=[];
        $result=mysqli_query($this->conn,$sql);
        while($row=mysqli_fetch_assoc($result)){
            $marks[]=$row;
        }
        return $marks;
    }

    public function insert($student_id,$course_id,$mark,$exam_type){
        $student_id = mysqli_real_escape_string($this->conn, $student_id);
        $course_id = mysqli_real_escape_string($this->conn, $course_id);
        $mark = mysqli_real_escape_string($this->conn, $mark);
        $exam_type = mysqli_real_escape_string($this->conn, $exam_type);
        $sql="insert into mark (student_id, course_id, mark, exam_type)
        values('$student_id','$course_id','$mark',
        '$exam_type')";
        mysqli_query($this->conn,$sql);
    }

    public function delete($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE mark SET deleted_at = NOW() WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function update($id,$student_id,$course_id,$mark,$exam_type){
        $student_id = mysqli_real_escape_string($this->conn, $student_id);
        $course_id = mysqli_real_escape_string($this->conn, $course_id);
        $mark = mysqli_real_escape_string($this->conn, $mark);
        $exam_type = mysqli_real_escape_string($this->conn, $exam_type);
        $sql="update mark 
             SET student_id='$student_id', course_id='$course_id', mark='$mark'
             ,exam_type='$exam_type' 
             WHERE id='$id'";
        mysqli_query($this->conn,$sql);
    }

    public function restore($id){
        $id=mysqli_real_escape_string($this->conn,$id);
        $sql="UPDATE mark SET deleted_at = NULL WHERE id = '$id'";
        mysqli_query($this->conn,$sql);
    }

    public function getArchived(){
    $sql = "SELECT 
                mark.id,
                CONCAT(student.first_name,' ',student.last_name) AS student_name,
                course.name AS course_name,
                mark.mark,
                mark.exam_type,
                mark.deleted_at
            FROM mark
            JOIN student ON mark.student_id = student.id
            JOIN course ON mark.course_id = course.id
            WHERE mark.deleted_at IS NOT NULL
            ORDER BY mark.id ASC";
    $result = mysqli_query($this->conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

}
?>