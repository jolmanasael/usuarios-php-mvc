<?php if (isset($flash) && $flash): ?>
    <div class="alert alert-<?php echo $flash['type']; ?>">
        <?php echo $flash['message']; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="header-actions">
        <div class="card-header" style="border: none; margin: 0; padding: 0;">
            <h2 class="card-title">Lista de Usuarios</h2>
        </div>
        <a href="?controller=user&action=create" class="btn btn-success">+ Nuevo Usuario</a>
    </div>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem;">
                            No hay usuarios registrados. <a href="?controller=user&action=create">Crear el primero</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="?controller=user&action=show&id=<?php echo $user['id']; ?>" class="btn btn-info btn-sm">Ver</a>
                                    <a href="?controller=user&action=edit&id=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                    <form method="POST" action="?controller=user&action=delete&id=<?php echo $user['id']; ?>" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                        <input type="hidden" name="_csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
