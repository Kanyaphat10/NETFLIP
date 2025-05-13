<?php
$conn = mysqli_connect("localhost", "root", "", "crud");

if(isset($_POST['submit'])){
    if($_POST['submit'] == "add"){
        add();
    }
    elseif($_POST["submit"] == "edit"){
        edit();
    }
    else{

        delete();
    }
    
}

function add(){
    global $conn;
    $name = $_POST['name'];
    $filename = $_POST['file']['name'];
    $tmpName = $_POST['file']['tmp_name'];

    $newfilename = uniqid() . "-"> $filename;
    move_uploaded_file($tmpName, 'uploads/' . '$newfilename');
    mysqli_query($conn, $query);

    echo "<script> alert('User Added Successfully); document.location.href = 'test4.php;</script>";
}

function edit(){
    
}

function delete(){
    
}
?>