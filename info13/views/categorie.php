<div class="container">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <h3 class="col-md-8">Liste des categories</h3>
                <div class="col-md-4 text-end">
                    <a href="?page=categorie&type=add" class="btn btn-success">Ajouter</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categories as $c): ?>
                    <tr>
                        <td><?=  $c["image"] ?></td>
                        <td><?= $c['nom'] ?></td>
                        <td>
                            <a href="" class="btn btn-outline-info"><i class="fa fa-edit"></i></a>
                            <a href="" class="btn btn-outline-danger"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>