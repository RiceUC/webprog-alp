<?php
    require_once("backend/controller.php");
    session_start();

    $event_id = $_GET['event_id'];

    $conn = my_ConnectDB();

    if (isset($_GET['deleteid'])) {
        $deleteid=$_GET['deleteid'];

        $sql="DELETE FROM `event_applications` WHERE event_application_id=$deleteid";
        $result=mysqli_query($conn, $sql);

        if($result){
            header("Location: list_pendaftar.php?event_id=" . urlencode($event_id) . "&success=deleted");
            exit();
        } else {
            echo "<script type='text/javascript'>alert('Failed to delete applicant.')</script>";
        }
    } else {
        echo "<script type='text/javascript'>alert('No application ID provided.')</script>";
    }
?>