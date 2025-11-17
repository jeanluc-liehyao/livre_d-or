<?php
include "includes/header.php";
include "includes/bdd.php";

$msg = "";

if ($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $req = $conn->prepare("SELECT * FROM utilisateurs WHERE login = ?");
    $req->execute([$login]);
    $user = $req->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        header("Location: index.php");
        exit();
    } else {
        $msg = "Identifiants incorrects.";
    }
}
?>

<h1>Connexion</h1>

<form method="POST">
    <input type="text" name="login" placeholder="Login"><br>
    <input type="password" name="password" placeholder="Mot de passe"><br>
    <button type="submit">Se connecter</button>
</form>

<p style="color:red;"><?php echo $msg; ?></p>

<?php include "includes/footer.php"; ?>
