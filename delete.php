<?php

if ($_GET != null) {
    $id = $_GET['id'];

    // Delete the record

    header('Location: admin.php?msg=deleted');
}