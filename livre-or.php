<?php
include "includes/header.php";
include "includes/bdd.php";

$req = $conn->query("
SELECT commentaires.*, utilisateurs.login 
FROM commentaires 
JOIN utilisateurs ON commentaires.id_utilisateur = utilisateurs.id 
ORDER BY date DESC
"); 
$comments = $req->fetchAll();
?>

<h1>Livre d’or</h1>

<?php foreach ($comments as $c): ?>
    <div class="comment">
        <p>
            <strong>Posté le 
                <?php echo date("d/m/Y", strtotime($c['date'])); ?>
                par <?php echo htmlspecialchars($c['login']); ?>
            </strong>
        </p>
        <p><?php echo nl2br(htmlspecialchars($c['commentaire'])); ?></p>
        <hr>
    </div>
<?php endforeach; ?>

<?php if(isset($_SESSION['id'])): ?>
    <a href="commentaire.php">Ajouter un commentaire</a>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
