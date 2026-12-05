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
    <h1>Αξιολόγηση καθηγητών - Σελίδα διαχειριστή</h1>
    <?php
    if ($msg != null) {
        if ($msg === 'deleted') {
            echo '<h2>Ο καθηγητής έχει διαγραφεί</h2>';
        } else if ($msg === 'added') {
            echo '<h2>Ο καθηγητής έχει προστεθεί</h2>';
        }
    }
    ?>
    <table border="1">
        <tr>
            <th>Ονοματεπώνυμο</th>
            <th>Email</th>
            <th>Ενέργειες</th>
        </tr>
        <tr>
            <td>Ανδρέας Μακρής</td>
            <td>a.makris@ihu.gr</td>
            <td><a href="delete.php?id=1">Διαγραφή</a></td>
        </tr>
        <tr>
            <td>Βασίλειος Στεφανίδης</td>
            <td>v.stefanidis@ihu.gr</td>
            <td><a href="delete.php?id=2">Διαγραφή</a></td>
        </tr>
        <tr>
            <td>Παναγιώτης Διαμαντόπουλος</td>
            <td>p.diamantopoulos@ihu.gr</td>
            <td><a href="delete.php?id=3">Διαγραφή</a></td>
        </tr>
        <tr>
            <td>Χρήστος Βασιλείου</td>
            <td>c.vasileiou@ihu.gr</td>
            <td><a href="delete.php?id=4">Διαγραφή</a></td>
        </tr>
        <tr>
            <td>Ευάγγελος Νικολάου</td>
            <td>e.nikolaou@ihu.gr</td>
            <td><a href="delete.php?id=5">Διαγραφή</a></td>
        </tr>
    </table>

    <h3>Προσθήκη νέου καθηγητή</h3>
    <form action="add-professor.php" method="post">
        <p>Ονοματεπώνυμο: <input type="text" name="fullname"></p>
        <p>Email: <input type="email" name="emailAddress"></p>
        <p>Εργαστήριο:
            <select name="lab">
                <option value="informatics">Πληροφορικής</option>
                <option value="telecommunications">Τηλεπικοινωνιών και Νέων Τεχνολογιών</option>
                <option value="robotics">Ρομποτικής και Ευφυών Συστημάτων</option>
                <option value="security">Ασφάλειας και Τεχνολογίας Δικτύων</option>
            </select>
        </p>
        <p><input type="submit" id="submitbutton"></p>
    </form>

</body>

</html>