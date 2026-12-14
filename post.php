<?php 
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'exam sem2';
$conn = new mysqli($servername, $username, $password, $dbname);


//cors allow
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Access-Control-Allow-Headers: *");

$data = json_decode(file_get_contents('data.json'), true);

if($_SERVER['REQUEST_METHOD']== 'POST'){
    $name = $data['name'];
    $age = $data['age'];
    $insert ="INSERT INTO users(name, age) VALUES('$name', '$age')";
    $sttr=$conn->query($insert);
    if($sttr){
        echo json_encode(['message'=>'Data inserted successfully']);
    }else{
        echo json_encode(['message'=>'Data insertion failed']);
    }

}else if($_SERVER['REQUEST_METHOD']== 'PUT'){
    $id = $data['id'];
    $name = $data['name'];
    $age = $data['age'];
    $update ="UPDATE users SET name='$name', age='$age' WHERE id=$id";
    $sttr=$conn->query($update);
    if($sttr){
        echo json_encode(['message'=>'Data updated successfully']);
    }else{
        echo json_encode(['message'=>'Data update failed']);
    }

}else if($_SERVER['REQUEST_METHOD']== 'DELETE'){
    $id = $data['id'];
    $qry ="DELETE FROM users WHERE id=$id";
    $sttr =$conn->query($qry);
    if($sttr){
        echo json_encode(['message'=>'Data deleted successfully']);
    }else{
        echo json_encode(['message'=>'Data deletion failed']);
    }

} else {
    $qry = "SELECT * FROM users";
    $sttr = $conn->query($qry);
    $data = [];
    while($row = $sttr->fetch_assoc()){
        $data[] = $row;
    }
    echo json_encode($data);
}

 