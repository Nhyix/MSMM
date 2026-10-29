<div style="max-width: 400px; margin: 4rem auto; background: var(--bg-card); padding: 2rem; border-radius: 8px; border: 1px solid var(--bg-card-border);">
    <h2 style="text-align: center; margin-bottom: 1.5rem;">Iniciar Sesión</h2>
    <!-- TODO [FASE 3]: Implementar formulario de login con validación CSRF -->
    <form action="index.php?action=authenticate" method="POST">
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem;">Usuario:</label>
            <input type="text" name="username" style="width: 100%; padding: 0.5rem; background: #000; border: 1px solid var(--bg-card-border); color: #fff;" required>
        </div>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem;">Contraseña:</label>
            <input type="password" name="password" style="width: 100%; padding: 0.5rem; background: #000; border: 1px solid var(--bg-card-border); color: #fff;" required>
        </div>
        <button type="submit" class="btn-magical" style="width: 100%; justify-content: center;">Entrar al Códice</button>
    </form>
</div>
