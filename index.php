<?php
$msg = $_GET != null ? $_GET['msg'] : null;
?>

<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <title>Αξιολόγηση καθηγητών</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Αξιολόγηση καθηγητών - Σελίδα επισκέπτη</h1>
    <?php
    if ($msg != null) {
        if ($msg === 'upvoted') {
            echo '<h2>Η θετική ψήφος έχει καταχωρηθεί</h2>';
        } else if ($msg === 'downvoted') {
            echo '<h2>Ο αρνητική ψήφος έχει καταχωρηθεί</h2>';
        }  
    }
    ?>
    <table border="1">
        <tr>
            <th>Ονοματεπώνυμο</th>
            <th>Email</th>
            <th>Τομέας</th>
            <th colspan="2">Ψήφος</th>
        </tr>
        <tr>
            <td>Ανδρέας Μακρής</td>
            <td>a.makris@ihu.gr</td>
            <td>Πληροφορικής</td>
            <td class="upvote"><a href="upvote.php?id=1">Θετική</a></td>
            <td class="downvote"><a href="downvote.php?id=1">Αρνητική</a></td>
        </tr>
        <tr>
            <td>Βασίλειος Στεφανίδης</td>
            <td>v.stefanidis@ihu.gr</td>
            <td>Τηλεπικοινωνιών και Νέων Τεχνολογιών</td>
            <td class="upvote"><a href="upvote.php?id=2">Θετική</a></td>
            <td class="downvote"><a href="downvote.php?id=2">Αρνητική</a></td>
        </tr>
        <tr>
            <td>Παναγιώτης Διαμαντόπουλος</td>
            <td>p.diamantopoulos@ihu.gr</td>
            <td>Ρομποτικής και Ευφυών Συστημάτων</td>
            <td class="upvote"><a href="upvote.php?id=3">Θετική</a></td>
            <td class="downvote"><a href="downvote.php?id=3">Αρνητική</a></td>
        </tr>
        <tr>
            <td>Χρήστος Βασιλείου</td>
            <td>c.vasileiou@ihu.gr</td>
            <td>Ασφάλειας και Τεχνολογίας Δικτύων</td>
            <td class="upvote"><a href="upvote.php?id=4">Θετική</a></td>
            <td class="downvote"><a href="downvote.php?id=4">Αρνητική</a></td>
        </tr>
        <tr>
            <td>Ευάγγελος Νικολάου</td>
            <td>e.nikolaou@ihu.gr</td>
            <td>Πληροφορικής</td>
            <td class="upvote"><a href="upvote.php?id=5">Θετική</a></td>
            <td class="downvote"><a href="downvote.php?id=5">Αρνητική</a></td>
        </tr>
    </table>
</body>

</html>