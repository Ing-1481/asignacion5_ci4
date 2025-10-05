<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>
Lista de Productos
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-4">📦 Lista de Productos</h1>

<a href="/productos/crear" class="btn btn-primary mb-3">➕ Nuevo Producto</a>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Precio</th>
      <th>Stock</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($productos)): ?>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?= esc($p['id']) ?></td>
          <td><?= esc($p['nombre']) ?></td>
          <td><?= esc($p['descripcion']) ?></td>
          <td>$<?= esc($p['precio']) ?></td>
          <td><?= esc($p['stock']) ?></td>
          <td>
            <a href="/productos/editar/<?= $p['id'] ?>" class="btn btn-warning btn-sm">✏ Editar</a>
            <a href="/productos/eliminar/<?= $p['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('¿Seguro que deseas eliminar este producto?')">🗑 Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" class="text-center">No hay productos</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>
<?= $this->endSection() ?>


