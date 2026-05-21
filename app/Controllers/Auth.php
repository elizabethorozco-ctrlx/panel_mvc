<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        $data['correo_recordado'] = $this->request->getCookie('correo_recordado');

        echo view('header_login');
        echo view('Auth/login', $data);
        echo view('footer');
    }

    public function acceder()
    {
        $model = new UserModel();

        $correo = $this->request->getPost('correo');
        $contrasena = $this->request->getPost('contrasena');
        $recordar = $this->request->getPost('recordar');

        $usuario = $model->where('correo', $correo)->first();

        if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
            session()->set([
                'usuario_id' => $usuario['id'],
                'usuario_nombre' => $usuario['nombre'],
                'usuario_correo' => $usuario['correo'],
                'rol' => $usuario['rol'],
                'logueado' => true
            ]);

            if ($recordar) {
                setcookie('correo_recordado', $correo, time() + 86400 * 7, '/');
            } else {
                setcookie('correo_recordado', '', time() - 3600, '/');
            }

           return redirect()->to(base_url('user/list'));
        }

        return redirect()->to(base_url('login'))->with('error', 'Correo o contraseña incorrectos');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}