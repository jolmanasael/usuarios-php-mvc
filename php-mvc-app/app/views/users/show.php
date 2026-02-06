<div class="card">
    <div class="card-header">
        <h2 class="card-title">Detalles del Usuario</h2>
    </div>
    
    <div style="margin-bottom: 1.5rem;">
        <div style="margin-bottom: 1rem;">
            <strong style="color: #666; display: block; margin-bottom: 0.25rem;">ID:</strong>
            <span style="font-size: 1.1rem;"><?php echo $user['id']; ?></span>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <strong style="color: #666; display: block; margin-bottom: 0.25rem;">Nombre:</strong>
            <span style="font-size: 1.1rem;"><?php echo htmlspecialchars($user['name']); ?></span>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <strong style="color: #666; display: block; margin-bottom: 0.25rem;">Email:</strong>
            <span style="font-size: 1.1rem;"><?php echo htmlspecialchars($user['email']); ?></span>
        </div>
        
        <div style="margin-bottom: 1rem;">
            <strong style="color: #666; display: block; margin-bottom: 0.25rem;">Fecha de creación:</strong>
            <span style="font-size: 1.1rem;"><?php echo date('d/m/Y H:i:s', strtotime($user['created_at'])); ?></span>
        </div>
        
        <?php if (!empty($user['updated_at'])): ?>
            <div style="margin-bottom: 1rem;">
                <strong style="color: #666; display: block; margin-bottom: 0.25rem;">Última actualización:</strong>
                <span style="font-size: 1.1rem;"><?php echo date('d/m/Y H:i:s', strtotime($user['updated_at'])); ?></span>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <a href="?controller=user&action=edit&id=<?php echo $user['id']; ?>" class="btn btn-warning">Editar</a>
        <a href="?controller=user&action=index" class="btn btn-primary">Volver a la lista</a>
    </div>
</div>
