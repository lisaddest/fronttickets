<div class="container-fluid py-4">
    <!-- Formulario para nuevo reporte -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fas fa-plus-circle me-2"></i>
                Nuevo Reporte de Actividad Semanal
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="/admin/activities">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha" class="form-label">Fecha *</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="area" class="form-label">Área *</label>
                        <select class="form-select" id="area" name="area" required>
                            <option value="">Selecciona el área</option>
                            <option value="desarrollo_tecnologico">Desarrollo Tecnológico</option>
                            <option value="sistemas">Sistemas</option>
                            <option value="mantenimiento">Mantenimiento</option>
                            <option value="pcm">PCM</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="reporte" class="form-label">Reporte *</label>
                    <textarea class="form-control" id="reporte" name="reporte" rows="4" 
                              placeholder="Describe las actividades realizadas durante la semana..." required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="resultados" class="form-label">Resultados/Observaciones *</label>
                    <textarea class="form-control" id="resultados" name="resultados" rows="4" 
                              placeholder="Describe los resultados obtenidos y observaciones importantes..." required></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Guardar Reporte
                </button>
            </form>
        </div>
    </div>
    
    <!-- Lista de reportes -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>
                Reportes de Actividades
            </h5>
            <a href="/admin/activities/download-excel" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Descargar Excel
            </a>
        </div>
        <div class="card-body">
            <?php if (empty($reports)): ?>
            <p class="text-muted text-center py-4">No hay reportes de actividades registrados</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Área</th>
                            <th>Reporte</th>
                            <th>Resultados/Observaciones</th>
                            <th>Fecha Creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($report['fecha'])); ?></td>
                            <td>
                                <span class="badge bg-primary">
                                    <?php echo str_replace('_', ' ', ucwords($report['area'])); ?>
                                </span>
                            </td>
                            <td>
                                <div style="max-width: 300px;">
                                    <?php echo htmlspecialchars(substr($report['reporte'], 0, 100)); ?>
                                    <?php if (strlen($report['reporte']) > 100): ?>...<?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 300px;">
                                    <?php echo htmlspecialchars(substr($report['resultados'], 0, 100)); ?>
                                    <?php if (strlen($report['resultados']) > 100): ?>...<?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($report['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Establecer fecha actual por defecto
document.getElementById('fecha').valueAsDate = new Date();
</script>
