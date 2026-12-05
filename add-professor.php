<?php

if ($_POST != null) {
    $fullname = $_POST['fullname'];
    $emailAddress = $_POST['emailAddress'];
    $lab = $_POST['lab'];

    // Add the record

    header('Location: admin.php?msg=added');
}