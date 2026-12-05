<?php

if ($_GET != null) {
    $id = $_GET['id'];

    // Upvote the record

    header('Location: index.php?msg=upvoted');
}