<?php 
    if (isset($_POST["envoyer"])) {
        extract($_POST);
        $erreurs = [];

        $message =trim($message);

        if (empty(trim($nom))) {
            $erreurs[] = "Le nom est obligatoire";
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $erreurs[] = "Veuillez entrer un adresse mail valide";
        }else if(strlen($message)< 10){
            $erreurs[] = "Le message doit comporte au minimum 10 caracteres";
        }else{
            $success = "Votre message a ete bien pris en compte";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

</head>
<body>
    <div class="container">
        <div class="card-">
            <div class="card-header">
                <h3>Formulaire de contact</h3>
            </div>
            <div class="card-body">
                <?php if(isset($erreurs) && count($erreurs) > 0): ?>
                <div class="alert alert-danger">
                    <?php foreach($erreurs as $er): ?>
                    <p><?= $er ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?php if(isset($success)): ?>
                <div class="alert alert-success">
                    <p><?php echo $success; ?></p>
                </div>
                <?php endif; ?>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="">Nom</label>
                        <input type="text" name="nom" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Message</label>
                        <textarea name="message" id="" class="form-control"></textarea>
                    </div>
                    <button type="submit" name="envoyer" class="btn btn-success mt-3">Envoyer</button>
                </form>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>