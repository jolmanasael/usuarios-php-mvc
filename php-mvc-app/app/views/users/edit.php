<div class="card">
    <div class="card-header">
        <h2 class="card-title">Editar Usuario</h2>
    </div>
    
    <form method="POST" action="?controller=user&action=update">
        <input type="hidden" name="_csrf_token" value="<?php echo $csrf_token; ?>">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
        
        <div class="form-group">
            <label class="form-label" for="name">Nombre completo</label>
            <input type="text" 
                   class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                   id="name" 
                   name="name" 
                   value="<?php echo htmlspecialchars($user['name']); ?>"
                   placeholder="Ingresa el nombre completo">
            <?php if (isset($errors['name'])): ?>
                <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="email">Teléfono</label>
            <input type="tel" 
                   class="form-control <?php echo isset($errors['tel']) ? 'is-invalid' : ''; ?>" 
                   id="tel" 
                   name="tel" 
                   value="<?php echo htmlspecialchars($user['tel']); ?>"
                   placeholder="7777-7777">
            <?php if (isset($errors['tel'])): ?>
                <div class="invalid-feedback"><?php echo $errors['tel']; ?></div>
            <?php endif; ?>
        </div>
         <div class="form-group">
            <label class="form-label" for="email">Correo electrónico</label>
            <input type="email" 
                   class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                   id="email" 
                   name="email" 
                   value="<?php echo htmlspecialchars($user['email']); ?>"
                   placeholder="usuario@ejemplo.com">
            <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="password">Contraseña (dejar en blanco para mantener la actual)</label>
            <input type="password" 
                   class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                   id="password" 
                   name="password"
                   placeholder="Nueva contraseña (opcional)">
            <?php if (isset($errors['password'])): ?>
                <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-success">Actualizar Usuario</button>
            <a href="?controller=user&action=index" class="btn btn-primary">Cancelar</a>
        </div>
    </form>
</div>
