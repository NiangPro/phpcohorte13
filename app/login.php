<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
    <?php 
        session_start();
        if(isset($_POST["login"])){
            extract($_POST);
            if($email == "admin@gmail.com" && $mdp == "admin"){
                $_SESSION["user"] = [
                    "prenom" => "Malick",
                    "email" => "admin@gmail.com",
                    "mdp" => "admin",
                    "tel" => "785767574",
                ];
                header("Location: profil.php");
            }else{
                $erreur = "Identifiants incorrects";
            }
        }

    ?>
    <div class="container col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center">Connexion</h3>
            </div>
            <div class="card-body">
                <?php if(isset($erreur)): ?>
                    <div class="alert alert-danger">
                        <?=  $erreur ?>
                    </div>
                  <?php endif; ?>  
                <form action="" method="post">
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Mot de passe</label>
                        <input type="password" name="mdp" class="form-control">
                    </div>
                    <button name="login" class="btn btn-outline-success mt-3">Se connecter</button>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>