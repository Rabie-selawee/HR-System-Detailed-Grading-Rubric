<?php
include '../config/db.php';

if(isset($_GET['id'], $_GET['action'])){
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action == 'approve'){
        $status = 'Approved';
    } elseif($action == 'reject'){
        $status = 'Rejected';
    } else {
        exit("Invalid action");
    }

    $stmt = $conn->prepare("UPDATE leaves SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);

    if($stmt->execute()){
        header("Location: ../views/view_leaves.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    exit("ID or action not specified");
}
?>
