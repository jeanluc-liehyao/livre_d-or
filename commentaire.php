<?php
include "includes/header.php";
include "includes/bdd.php";

if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit();
}

$msg = "";

if ($_POST) {
    $commentaire = $_POST['commentaire'];

    if (!empty($commentaire)) {

        $insert = $conn->prepare("INSERT INTO commentaires (commentaire, id_utilisateur, date) VALUES (?, ?, NOW())");
        $insert->execute([$commentaire, $_SESSION['id']]);

        header("Location: livre-or.php");
        exit();

    } else {
        $msg = "Veuillez écrire un commentaire.";
    }
}
?>

<h1>Ajouter un commentaire</h1>

<form method="POST">
    <textarea name="commentaire" placeholder="Votre message"></textarea><br>
    <button type="submit">Envoyer</button>
</form>

<p style="color:red;"><?php echo $msg; ?></p>

<?php include "includes/footer.php"; ?>
