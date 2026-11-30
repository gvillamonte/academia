<?php

$alert = CrudController::handleOrders();
$orders = CrudController::listTable('relations?rel=orders,users&type=order,user&orderBy=id_order&orderMode=DESC');
$sales = CrudController::listTable('relations?rel=sales,courses,users&type=sale,course,user&orderBy=id_sale&orderMode=DESC');

$totalPaid = 0.0;
foreach ($orders as $o) {
    if (strtoupper((string) ($o->status_order ?? '')) === 'PAID') {
        $totalPaid += (float) ($o->total_order ?? 0);
    }
}
?>

<?php if ($alert): ?>
    <div class="alert alert-<?php echo CmsTemplateController::h($alert['type']); ?> alert-dismissible fade show">
        <?php echo CmsTemplateController::h($alert['text']); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo count($orders); ?></div>
                    <div class="kpi-label">Órdenes registradas</div>
                </div>
                <div class="kpi-icon"><i class="fas fa-receipt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo count($sales); ?></div>
                    <div class="kpi-label">Ventas de cursos</div>
                </div>
                <div class="kpi-icon"><i class="fas fa-shopping-bag"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value">S/ <?php echo number_format($totalPaid, 2); ?></div>
                    <div class="kpi-label">Total cobrado (PAID)</div>
                </div>
                <div class="kpi-icon"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card card-cip mb-4">
    <div class="card-header">
        <i class="fas fa-receipt mr-2"></i>Órdenes de Compra (<?php echo count($orders); ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Referencia</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Fecha / Pago</th>
                    <th>Estado</th>
                    <th class="text-right">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $ord): ?>
                    <tr>
                        <td>
                            <strong><code><?php echo CmsTemplateController::h($ord->reference_order); ?></code></strong>
                            <?php if (!empty($ord->id_pay_order)): ?>
                                <div class="small text-muted">ID Pago: <?php echo CmsTemplateController::h($ord->id_pay_order); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="small">
                            <strong><?php echo CmsTemplateController::h(trim(($ord->name_user ?? '') . ' ' . ($ord->lastname_user ?? ''))); ?></strong>
                            <div class="text-muted"><?php echo CmsTemplateController::h($ord->email_user ?? ''); ?></div>
                        </td>
                        <td><strong>S/ <?php echo number_format((float) ($ord->total_order ?? 0), 2); ?></strong></td>
                        <td class="small"><?php echo CmsTemplateController::h($ord->date_order ?? $ord->date_created_order ?? ''); ?></td>
                        <td>
                            <form method="post" action="/orders" class="form-inline">
                                <input type="hidden" name="crud_action" value="update_order">
                                <input type="hidden" name="id_order" value="<?php echo (int) $ord->id_order; ?>">
                                <select name="status_order" class="form-control form-control-sm mr-1">
                                    <?php foreach (['PAID', 'PENDING', 'CANCELLED'] as $st): ?>
                                        <option value="<?php echo $st; ?>" <?php echo strtoupper((string) ($ord->status_order ?? '')) === $st ? 'selected' : ''; ?>>
                                            <?php echo $st; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-cip" title="Actualizar">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        </td>
                        <td class="text-right">
                            <form method="post" action="/orders" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta orden?');">
                                <input type="hidden" name="crud_action" value="delete_order">
                                <input type="hidden" name="id_order" value="<?php echo (int) $ord->id_order; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay órdenes registradas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card card-cip">
    <div class="card-header">
        <i class="fas fa-shopping-bag mr-2"></i>Detalle de Ventas por Curso (<?php echo count($sales); ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>Curso</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sales as $sl): ?>
                    <tr>
                        <td><?php echo (int) $sl->id_sale; ?></td>
                        <td class="small">
                            <strong><?php echo CmsTemplateController::h(trim(($sl->name_user ?? '') . ' ' . ($sl->lastname_user ?? ''))); ?></strong>
                            <div class="text-muted"><?php echo CmsTemplateController::h($sl->email_user ?? ''); ?></div>
                        </td>
                        <td class="small"><?php echo CmsTemplateController::h($sl->title_course ?? ''); ?></td>
                        <td><strong>S/ <?php echo number_format((float) ($sl->price_sale ?? 0), 2); ?></strong></td>
                        <td>
                            <span class="badge <?php echo strtoupper((string) ($sl->status_sale ?? '')) === 'PAID' ? 'badge-success' : 'badge-warning'; ?>">
                                <?php echo CmsTemplateController::h($sl->status_sale ?? ''); ?>
                            </span>
                        </td>
                        <td class="small"><?php echo CmsTemplateController::h($sl->date_created_sale ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($sales)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay ventas registradas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
