<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel MVC</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<style>
.custom-navbar{
    background: rgba(45, 68, 92, 0.78);
    backdrop-filter: blur(8px);
    box-shadow: 0 3px 12px rgba(0,0,0,0.25);
    padding: 14px 20px;
}

.custom-navbar .navbar-brand{
    color:white !important;
    font-size: 22px;
    font-weight: bold;
}

.custom-navbar .nav-link{
    color:white !important;
    font-size:17px;
    margin-right:15px;
    transition:0.3s;
}
.custom-navbar span{
    font-size:17px;
}

.custom-navbar .btn-danger{
    border-radius:8px;
    padding:8px 14px;
    font-size:16px;
}

</style>
<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

    <span class="navbar-brand" style="cursor: default;">
    Panel MVC
    </span>

    <div class="ml-auto d-flex align-items-center">

     <a class="nav-link text-white" href="<?= base_url('user/create') ?>">
      Crear usuario
     </a>

     <a class="nav-link text-white" href="<?= base_url('user/list') ?>">
      Listado de usuarios
     </a>

     <a class="nav-link text-white" href="<?= base_url('imagenes') ?>">
      Imágenes
     </a>

        <?php if (session()->get('logueado')): ?>

            <span class="text-white mx-3">
                Perfil activo: <?= session()->get('usuario_nombre') ?>
            </span>

            <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">
                Cerrar sesión
            </a>

        <?php endif; ?>

    </div>

</nav>

<div class="container mt-4">