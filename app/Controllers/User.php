<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
{
    if (!session()->get('logueado')) {
        return redirect()->to(base_url('login'));
    }

    return redirect()->to(base_url('user/list'));
}

        public function create()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('login'));
        }

        echo view('header');
        echo view('User/create');
        echo view('footer');
    }

        public function list()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('login'));
        }

        $model = new UserModel();

        $data['users'] = $model->get();

        echo view('header');
        echo view('User/list', $data);
        echo view('footer');
    }
    public function add()
    {
        $model = new UserModel();

    if ($this->request->is('post')) {

        $correo = $this->request->getPost('correo');

        $existe = $model->where('correo', $correo)->first();

        if ($existe) {
           return redirect()->to(base_url('user/create'))->with('error', 'Este correo ya está registrado.');
        }

        $model->save([
            'nombre'     => $this->request->getPost('nombre'),
            'correo'     => $correo,
            'contrasena' => password_hash($this->request->getPost('contrasena'), PASSWORD_DEFAULT)
        ]);
    }

    return redirect()->to(base_url('user/create'))->with('success', 'Usuario guardado correctamente.');
    }

    public function edit($id)
    {
        $model = new UserModel();

        if ($this->request->getMethod() === 'post' &&
            $this->validate([
                'nombre' => 'required',
                'correo' => 'required',
                'contrasena' => 'permit_empty'  
            ])) {

            $data = [
                'id' => $this->request->getPost('id'),
                'nombre' => $this->request->getPost('nombre'),
                'correo' => $this->request->getPost('correo')
            ];

            if ($this->request->getPost('contrasena') != '') {
                $data['contrasena'] = password_hash($this->request->getPost('contrasena'), PASSWORD_DEFAULT);
            }

            $model->save($data);

            return redirect()->to(base_url('user/list'));
        } else {    
            $data['user'] = $model->get($id);

            echo view('header');
            echo view('User/edit', $data);
            echo view('footer');
        }
    }

    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);

        return redirect()->to(base_url('user/list'));
    }
    
}