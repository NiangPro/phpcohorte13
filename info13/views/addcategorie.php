<div class="container col-md-8">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <h3 class="col-md-8">Formulaire d'ajout categorie</h3>
                <div class="col-md-4 text-end">

                    <a href="?page=categorie" class="btn btn-warning">Retour</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="">Nom</label>
                    <input type="text" name="nom" required class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Image</label>
                    <input type="file" name="image" required class="form-control">
                </div>
                <button type="submit" name="ajouter" class="btn btn-success mt-3">Ajouter</button>
            </form>
        </div>
    </div>
</div>