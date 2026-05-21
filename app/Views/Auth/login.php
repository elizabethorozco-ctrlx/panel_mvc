<div class="login-page">

    <div class="login-box">

        <h2>Acceso de usuario</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/acceder') ?>" method="post">

            <div class="input-group">
                <label>Correo electrónico</label>
                <input 
                    type="email" 
                    name="correo" 
                    value="<?= $correo_recordado ?? '' ?>" 
                    required
                >
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input 
                    type="password" 
                    name="contrasena" 
                    required
                >
            </div>

            <label class="remember">
                <input type="checkbox" name="recordar" value="1">
                Recordar mi correo
            </label>

            <button type="submit">Ingresar</button>

        </form>

    </div>

</div>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #2d445c, #7b4f4f);
        min-height: 100vh;
    }

    .login-page {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-box {
        width: 420px;
        background: #ffffff;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }

    .login-box h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #2d445c;
        font-size: 28px;
    }

    .input-group {
        margin-bottom: 22px;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: bold;
    }

    .input-group input {
        width: 100%;
        padding: 12px;
        border: none;
        border-bottom: 2px solid #ccc;
        outline: none;
        font-size: 15px;
    }

    .input-group input:focus {
        border-bottom-color: #2d445c;
    }

    .remember {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 25px;
        color: #444;
    }

    button {
        width: 100%;
        padding: 13px;
        border: none;
        background: #2d445c;
        color: white;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
    }

    button:hover {
        background: #1f3042;
    }

    .alert-error {
        background: #f8d7da;
        color: #842029;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 20px;
        text-align: center;
    }
</style>