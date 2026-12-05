<?php

if ($_GET != null) {
    $id = $_GET['id'];

    // Downvote the record

    header('Location: index.php?msg=downvoted');
}