<section>
    <h2><?= ($realm ?? '') === 'witches' ? 'Sepulcro de las Brujas' : 'Santuario de las Chicas Mágicas' ?></h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">
        <!-- TODO [FASE 4]: Renderizar tarjetas de personajes o brujas con efectos paper-cutout -->
        Estructura base lista. Implementa el listado dinámico aquí.
    </p>

    <div class="card-grid">
        <div class="magical-card">
            <h3>[Nombre del Personaje / Bruja]</h3>
            <p style="color: var(--text-muted); margin: 0.5rem 0;">Ejemplo de tarjeta de cascarón.</p>
            <span class="btn-magical">Ver Perfil</span>
        </div>
    </div>
</section>
