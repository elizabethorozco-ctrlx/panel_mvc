<?php

namespace App\Controllers;

use App\Models\ImagenModel;

class Image extends BaseController
{
    public function index()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('login'));
        }

        $imagenModel = new ImagenModel();

        if (session()->get('rol') == 'administrador') {

            $imagenes = $imagenModel
                ->select('imagenes.*, usuarios.nombre')
                ->join('usuarios', 'usuarios.id = imagenes.usuario_id')
                ->findAll();

        } else {

            $imagenes = $imagenModel
                ->where('usuario_id', session()->get('usuario_id'))
                ->findAll();
        }

        return view('imagenes/galeria', [
            'imagenes' => $imagenes
        ]);
    }

    public function subir()
    {
        $archivo = $this->request->getFile('imagen');

        if ($archivo && $archivo->isValid() && !$archivo->hasMoved()) {

            $nuevoNombre = $archivo->getRandomName();

            $archivo->move(
                ROOTPATH . 'public/uploads/imagenes',
                $nuevoNombre
            );

            $imagenModel = new ImagenModel();

            $imagenModel->insert([
                'usuario_id' => session()->get('usuario_id'),
                'nombre_original' => $archivo->getClientName(),
                'nombre_archivo' => $nuevoNombre,
                'ruta' => 'uploads/imagenes/' . $nuevoNombre
            ]);
        }

        return redirect()->to(base_url('imagenes'));
    }

    public function borrar($id)
    {
        $imagenModel = new ImagenModel();

        $imagen = $imagenModel->find($id);

        if (!$imagen) {
            return redirect()->to(base_url('imagenes'));
        }

        if (
            session()->get('rol') == 'administrador'
            ||
            $imagen['usuario_id'] == session()->get('usuario_id')
        ) {

            $ruta = ROOTPATH . 'public/' . $imagen['ruta'];

            if (file_exists($ruta)) {
                unlink($ruta);
            }

            $imagenModel->delete($id);
        }

        return redirect()->to(base_url('imagenes'));
    }
}