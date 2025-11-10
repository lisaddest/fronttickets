<div class="container-fluid py-4">
    <!-- Formulario para nuevo reporte -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="fas fa-plus-circle me-2"></i>
                Nuevo Reporte de Reparación de Tablet
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="/admin/tablets">
                <div class="mb-3">
                    <label for="numero_inventario" class="form-label">Número de Inventario *</label>
                    <input type="text" class="form-control" id="numero_inventario" name="numero_inventario" 
                           placeholder="Ej: TAB-001" required>
                </div>
                
                <div class="mb-3">
                    <label for="diagnostico" class="form-label">Diagnóstico del Dispositivo *</label>
                    <textarea class="form-control" id="diagnostico" name="diagnostico" rows="4" 
                              placeholder="Describe el problema encontrado en el dispositivo..." required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="recomendaciones" class="form-label">Recomendaciones *</label>
                    <textarea class="form-control" id="recomendaciones" name="recomendaciones" rows="4" 
                              placeholder="Describe las recomendaciones para el uso del dispositivo..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save me-1"></i> Guardar Reporte
                </button>
            </form>
        </div>
    </div>
    
    <!-- Lista de reportes -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>
                Reportes de Tablets
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($reports)): ?>
            <p class="text-muted text-center py-4">No hay reportes de tablets registrados</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Número de Inventario</th>
                            <th>Diagnóstico</th>
                            <th>Recomendaciones</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($report['numero_inventario']); ?></strong>
                            </td>
                            <td>
                                <div style="max-width: 250px;">
                                    <?php echo htmlspecialchars(substr($report['diagnostico'], 0, 80)); ?>
                                    <?php if (strlen($report['diagnostico']) > 80): ?>...<?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 250px;">
                                    <?php echo htmlspecialchars(substr($report['recomendaciones'], 0, 80)); ?>
                                    <?php if (strlen($report['recomendaciones']) > 80): ?>...<?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($report['created_at'])); ?></td>
                            <td>
                                <a href="/admin/tablets/download-word/<?php echo $report['id']; ?>" 
                                   class="btn btn-primary btn-sm" title="Descargar Word">
                                    <i class="fas fa-file-word"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
