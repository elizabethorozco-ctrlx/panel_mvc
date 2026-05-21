<style>
body{
    background: linear-gradient(135deg, #2d445c, #7b4f4f);
    min-height:100vh;
    font-family: 'Segoe UI', sans-serif;
}

.edit-user-page{
    min-height: calc(100vh - 80px);
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:20px 20px;
}

.edit-user-box{
    width:100%;
    max-width:650px;
    background: rgba(45, 68, 92, 0.88);
    border-radius:18px;
    padding:28px 45px;
    box-shadow:0 12px 35px rgba(0,0,0,0.35);
    color:white;
}

.edit-user-box h2{
    text-align:center;
    font-size:34px;
    font-weight:400;
    margin-bottom:18px;
}

.edit-user-box hr{
    border:none;
    border-top:1px solid rgba(255,255,255,0.25);
    margin-bottom:35px;
}

.form-group-edit{
    margin-bottom:16px;
}

.form-group-edit label{
    display:block;
    font-size:20px;
    font-weight:bold;
    margin-bottom:10px;
}

.form-group-edit input{
    width:100%;
    height:46px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.30);
    background: rgba(255,255,255,0.12);
    color:white;
    padding:0 18px;
    font-size:18px;
    outline:none;
}

.form-group-edit input:focus{
    border-color:#4da3ff;
    box-shadow:0 0 0 3px rgba(77,163,255,0.25);
}

.help-text{
    color:rgba(255,255,255,0.75);
    font-size:15px;
    margin-top:8px;
}

.buttons-edit{
    display:flex;
    gap:12px;
    margin-top:22px;
}

.btn-actualizar{
    flex:1;
    background:#2f86f6;
    color:white;
    border:none;
    padding:16px;
    border-radius:10px;
    font-size:19px;
    font-weight:bold;
    cursor:pointer;
}

.btn-cancelar{
    flex:1;
    background:#6c757d;
    color:white;
    text-align:center;
    padding:16px;
    border-radius:10px;
    font-size:19px;
    font-weight:bold;
    text-decoration:none;
}

.btn-actualizar:hover{
    background:#1f73dc;
}

.btn-cancelar:hover{
    background:#5a6268;
    color:white;
    text-decoration:none;
}
</style>

<div class="edit-user-page">

    <div class="edit-user-box">

        <h2>Editar usuario</h2>

        <hr>

        <form action="<?= base_url('user/edit/' . $user['id']) ?>" method="post">

            <input type="hidden" name="id" value="<?= $user['id'] ?>">

            <div class="form-group-edit">
                <label>Nombre</label>
                <input 
                    type="text" 
                    name="nombre" 
                    value="<?= $user['nombre'] ?>" 
                    required
                >
            </div>

            <div class="form-group-edit">
                <label>Correo electrónico</label>
                <input 
                    type="email" 
                    name="correo" 
                    value="<?= $user['correo'] ?>" 
                    required
                >
            </div>

            <div class="form-group-edit">
                <label>Nueva contraseña</label>
                <input 
                    type="password" 
                    name="contrasena"
                    placeholder="Dejar vacío si no desea cambiar"
                >
                <p class="help-text">
                    Dejar vacío si no se desea cambiar.
                </p>
            </div>

            <div class="buttons-edit">

                <button type="submit" class="btn-actualizar">
                    Actualizar
                </button>

                <a href="<?= base_url('user/list') ?>" class="btn-cancelar">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>