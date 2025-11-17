<?php
include "includes/header.php";
include "includes/bdd.php";

$message = "";

if ($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (!empty($login) && !empty($password) && !empty($confirm)) {

        if ($password == $confirm) {

            // vérifier si login déjà utilisé
            $check = $conn->prepare("SELECT * FROM utilisateurs WHERE login = ?");
            $check->execute([$login]);

            if ($check->rowCount() == 0) {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $insert = $conn->prepare("INSERT INTO utilisateurs (login, password) VALUES (?, ?)");
                $insert->execute([$login, $hash]);

                header("Location: connexion.php");
                exit();
            } else {
                $message = "Login déjà utilisé.";
            }
        } else {
            $message = "Les mots de passe ne correspondent pas.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<h1>Inscription</h1>

<form method="POST">
    <input type="text" name="login" placeholder="Login"><br>
    <input type="password" name="password" placeholder="Mot de passe"><br>
    <input type="password" name="confirm" placeholder="Confirmez le mot de passe"><br>
    <button type="submit">S'inscrire</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>

<?php include "includes/footer.php"; ?>
