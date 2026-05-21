<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Galería de imágenes</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #2d445c, #7b4f4f);
        }

        .navbar-galeria {
            width: 100%;
            background: rgba(45, 68, 92, 0.78);
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
            box-shadow: 0 2px 10px rgba(0,0,0,0.25);
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-right a,
        .nav-right span {
            color: white;
            text-decoration: none;
            font-size: 17px;
            font-weight: 500;
        }

        .btn-logout {
            background: #ef3b4d;
            padding: 10px 18px;
            border-radius: 10px;
        }

        .galeria-page {
            padding: 45px;
            display: flex;
            justify-content: center;
        }

        .galeria-box {
            width: 100%;
            max-width: 1400px;
            background: white;
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.35);
        }

        .galeria-box h2 {
            margin-top: 0;
            font-size: 42px;
            color: #2d445c;
            margin-bottom: 30px;
        }

        .subida {
            background: #f4f7fb;
            padding: 30px;
            border-radius: 18px;
            margin-bottom: 35px;
        }

        .subida h3 {
            color: #2d445c;
        }

        .subida form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .subida input[type="file"] {
            background: white;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        .subir {
            background: #2d445c;
            border: none;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        .galeria {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .tarjeta {
            background: #f8f9fc;
            border-radius: 18px;
            padding: 18px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .tarjeta img {
            width: 100%;
            height: 210px;
            object-fit: contain;
            background: white;
            border-radius: 12px;
            cursor: pointer;
        }

        .tarjeta p {
            margin: 14px 0;
            color: #2d445c;
            font-size: 15px;
            word-break: break-word;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
        }

        .eliminar {
            background: #ef3b4d;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            padding: 30px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.85);
            justify-content: center;
            align-items: center;
        }

        .modal img {
            max-width: 90%;
            max-height: 85%;
            border-radius: 15px;
            background: white;
        }

        .cerrar-modal {
            position: absolute;
            top: 20px;
            right: 35px;
            color: white;
            font-size: 45px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="navbar-galeria">
    <div class="logo">Panel MVC</div>

    <div class="nav-right">
        <a href="<?= base_url('user/create') ?>">Crear usuario</a>
        <a href="<?= base_url('user/list') ?>">Listado de usuarios</a>
        <a href="<?= base_url('imagenes') ?>">Imágenes</a>

        <span>
            Perfil activo: <?= session()->get('usuario_nombre') ?>
        </span>

        <a class="btn-logout" href="<?= base_url('logout') ?>">
            Cerrar sesión
        </a>
    </div>
</div>

<div class="galeria-page">

    <div class="galeria-box">

        <h2>Galería de imágenes</h2>

        <div class="subida">
            <h3>Subir imagen</h3>

            <form action="<?= base_url('imagenes/subir') ?>" method="post" enctype="multipart/form-data">
                <input type="file" name="imagen" accept="image/*" required>

                <button class="subir" type="submit">
                    Subir imagen
                </button>
            </form>
        </div>

        <div class="galeria">

            <?php foreach($imagenes as $img): ?>

                <div class="tarjeta">

                    <img 
                        src="<?= base_url($img['ruta']) ?>"
                        onclick="abrirImagen('<?= base_url($img['ruta']) ?>')"
                    >

                    <p><?= $img['nombre_original'] ?></p>

                    <?php if(session()->get('rol') == 'administrador'): ?>
                        <p>
                            Usuario: <?= $img['nombre'] ?? '' ?>
                        </p>
                    <?php endif; ?>

                    <a
                        class="btn eliminar"
                        href="<?= base_url('imagenes/borrar/'.$img['id']) ?>"
                        onclick="return confirm('¿Seguro que deseas eliminar esta imagen?')"
                    >
                        Eliminar
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<div id="modalImagen" class="modal" onclick="cerrarImagen()">
    <span class="cerrar-modal">&times;</span>
    <img id="imagenAmpliada" src="">
</div>

<script>
    function abrirImagen(ruta) {
        document.getElementById('imagenAmpliada').src = ruta;
        document.getElementById('modalImagen').style.display = 'flex';
    }

    function cerrarImagen() {
        document.getElementById('modalImagen').style.display = 'none';
    }
</script>

</body>
</html>