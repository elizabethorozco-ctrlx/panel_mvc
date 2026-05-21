<div class="container mt-4">

    <h2>Panel de usuarios MVC</h2>

    <section id="crear-usuario" class="mt-4">

        <h4>Crear usuario</h4>

        <hr>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('user/add') ?>" method="post">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="correo" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="contrasena" class="form-control" required>
            </div>

            <br>

            <button type="submit" class="btn btn-primary">
                Guardar usuario
            </button>
        </form>

    </section>
</div>