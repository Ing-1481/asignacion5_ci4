<?php
namespace App\Controllers;

use App\Models\ProductoModel;

class Productos extends BaseController
{
    public function index()
    {
        $model = new ProductoModel();
        $data['productos'] = $model->findAll();

        return view('productos/index', $data);
    }

    public function crear()
    {
        return view('productos/crear');
    }

    public function guardar()
    {
        $model = new ProductoModel();

        $model->save([
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
        ]);

        // Mensaje flash al guardar
        session()->setFlashdata('success', '✅ Producto creado correctamente.');
        return redirect()->to('/productos');
    }

    public function editar($id)
    {
        $model = new ProductoModel();
        $data['producto'] = $model->find($id);

        return view('productos/editar', $data);
    }

    public function actualizar($id)
    {
        $model = new ProductoModel();

        $model->update($id, [
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
        ]);

        // Mensaje flash al actualizar
        session()->setFlashdata('success', '✏ Producto actualizado correctamente.');
        return redirect()->to('/productos');
    }

    public function eliminar($id)
    {
        $model = new ProductoModel();
        $model->delete($id);

        // Mensaje flash al eliminar
        session()->setFlashdata('danger', '🗑 Producto eliminado.');
        return redirect()->to('/productos');
    }
}

