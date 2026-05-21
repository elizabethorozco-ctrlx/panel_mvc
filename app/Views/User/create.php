<div class="create-user-page">

    <div class="create-user-box">

        <h2>Crear usuario</h2>

        <hr>

        <form action="<?= base_url('user/add') ?>" method="post">

            <div class="form-group-custom">
                <label>Nombre</label>
                <input 
                    type="text" 
                    name="nombre" 
                    placeholder="Ingrese el nombre completo"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Correo electrónico</label>
                <input 
                    type="email" 
                    name="correo" 
                    placeholder="ejemplo@correo.com"
                    required
                >
            </div>

            <div class="form-group-custom">
                <label>Contraseña</label>
                <input 
                    type="password" 
                    name="contrasena" 
                    placeholder="Mínimo 6 caracteres"
                    required
                >
            </div>

            <button type="submit" class="btn-guardar">
                Guardar usuario
            </button>

            <p class="nota">
                Todos los campos son obligatorios.
            </p>

        </form>

    </div>

</div>

<style>
    body {
        background: linear-gradient(135deg, #2d445c, #7b4f4f);
        min-height: 100vh;
    }

    .create-user-page {
        min-height: calc(100vh - 70px);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 15px 5px;
    }

    .create-user-box {
        width: 100%;
        max-width: 600px;
        background: rgba(45, 68, 92, 0.78);
        padding: 45px;
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.35);
        color: white;
    }

    .create-user-box h2 {
        text-align: center;
        font-size: 34px;
        font-weight: 400;
        margin-bottom: 25px;
    }

    .create-user-box hr {
        border: none;
        border-top: 1px solid rgba(255,255,255,0.25);
        margin-bottom: 35px;
    }

    .form-group-custom {
        margin-bottom: 26px;
    }

    .form-group-custom label {
        display: block;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .form-group-custom input {
        width: 100%;
        height: 52px;
        border-radius: 9px;
        border: 1px solid rgba(255,255,255,0.25);
        background: rgba(255,255,255,0.12);
        color: white;
        padding: 0 18px;
        font-size: 16px;
        outline: none;
    }

    .form-group-custom input::placeholder {
        color: rgba(255,255,255,0.65);
    }

    .form-group-custom input:focus {
        border-color: #4da3ff;
        box-shadow: 0 0 0 3px rgba(77,163,255,0.25);
    }

    .btn-guardar {
        width: 100%;
        height: 58px;
        border: none;
        border-radius: 9px;
        background: #2f86f6;
        color: white;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 15px;
        box-shadow: 0 6px 14px rgba(0,0,0,0.25);
    }

    .btn-guardar:hover {
        background: #1f73dc;
    }

    .nota {
        text-align: center;
        margin-top: 25px;
        color: rgba(255,255,255,0.8);
        font-size: 16px;
    }
</style>