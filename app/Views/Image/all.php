<div class="container mt-4">

    <h2>Administrador de imágenes</h2>

    <hr>

    <form action="<?= base_url('image/upload') ?>" method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label>Seleccionar imagen</label>
            <input type="file" name="imagen" class="form-control" required>
        </div>

        <br>

        <div class="form-group">
            <label>Categoría</label>
            <input type="text" name="categoria" class="form-control">
        </div>

        <br>

        <button type="submit" class="btn btn-success">
            Subir imagen
        </button>

    </form>

    <hr>

    <div class="row">

        <?php foreach($imagenes as $img): ?>

            <div class="col-md-4">

                <div class="card mb-4">

                    <img src="<?= base_url($img['ruta']) ?>"
                         class="card-img-top"
                         style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5><?= $img['nombre_original'] ?></h5>

                        <p>
                            Categoría:
                            <?= $img['categoria'] ?>
                        </p>

                        <a href="<?= base_url('image/delete/' . $img['id']) ?>"
                           class="btn btn-danger"
                           onclick="return confirm('¿Eliminar imagen?')">

                           Borrar
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>