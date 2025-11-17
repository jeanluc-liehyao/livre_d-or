<?php
include "includes/header.php";
include "includes/bdd.php";

if (!isset($_SESSION['id'])) {
    header("Location: connexion.php");
    exit();
}

$message = "";

if ($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (!empty($login) && !empty($password) && !empty($confirm)) {

        if ($password == $confirm) {

            // vérifier login unique sauf le sien
            $check = $conn->prepare("SELECT * FROM utilisateurs WHERE login = ? AND id != ?");
            $check->execute([$login, $_SESSION['id']]);

            if ($check->rowCount() == 0) {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $update = $conn->prepare("UPDATE utilisateurs SET login=?, password=? WHERE id=?");
                $update->execute([$login, $hash, $_SESSION['id']]);

                $_SESSION['login'] = $login;
                $message = "Profil mis à jour !";

            } else {
                $message = "Ce login est déjà pris.";
            }
        } else {
            $message = "Mots de passe différents.";
        }
    } else {
        $message = "Tous les champs sont obligatoires.";
    }
}
?>

<h1>Modifier mon profil</h1>

<form method="POST">
    <input type="text" name="login" value="<?php echo $_SESSION['login']; ?>"><br>
    <input type="password" name="password" placeholder="Nouveau mot de passe"><br>
    <input type="password" name="confirm" placeholder="Confirmez"><br>
    <button type="submit">Modifier</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>

<?php include "includes/footer.php"; ?>
