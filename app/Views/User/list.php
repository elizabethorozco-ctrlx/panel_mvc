<style>

body{
    background: linear-gradient(135deg, #2d445c, #7b4f4f);
    min-height:100vh;
    font-family: 'Segoe UI', sans-serif;
}

.listado-wrapper{
    display:flex;
    justify-content:center;
    padding:50px 20px;
}

.listado-box{
    width:100%;
    max-width:1200px;
    background: rgba(52, 73, 94, 0.88);
    backdrop-filter: blur(10px);
    border-radius:25px;
    padding:40px;
    box-shadow:0 10px 35px rgba(0,0,0,0.35);
}

.titulo-listado{
    color:white;
    text-align:center;
    font-size:52px;
    margin-bottom:35px;
    font-weight:300;
}

.tabla-usuarios{
    width:100%;
    border-collapse: collapse;
    overflow:hidden;
    border-radius:15px;
}

.tabla-usuarios thead{
    background: rgba(255,255,255,0.15);
}

.tabla-usuarios th{
    color:white;
    padding:18px;
    font-size:18px;
    text-align:left;
}

.tabla-usuarios td{
    background: rgba(255,255,255,0.08);
    color:white;
    padding:18px;
    border-top:1px solid rgba(255,255,255,0.08);
}

.tabla-usuarios tr:hover td{
    background: rgba(255,255,255,0.12);
}

.btn-editar{
    background:#ffc107;
    color:black;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    margin-right:8px;
    font-weight:600;
}

.btn-borrar{
    background:#dc3545;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}

.btn-editar:hover,
.btn-borrar:hover{
    opacity:0.9;
    text-decoration:none;
    color:white;
}

</style>

<div class="listado-wrapper">

    <div class="listado-box">

        <h1 class="titulo-listado">
            Listado de usuarios
        </h1>

        <table class="tabla-usuarios">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                    <th>Opciones</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($users as $item): ?>

                <tr>

                    <td><?= $item['id'] ?></td>

                    <td><?= $item['nombre'] ?></td>

                    <td><?= $item['correo'] ?></td>

                    <td>

                        <a
                            href="<?= base_url('user/edit/'.$item['id']) ?>"
                            class="btn-editar"
                        >
                            Editar
                        </a>

                        <a
                            href="<?= base_url('user/delete/'.$item['id']) ?>"
                            class="btn-borrar"
                            onclick="return confirm('¿Seguro que deseas borrar este usuario?')"
                        >
                            Borrar
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>