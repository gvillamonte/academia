<?php

$alert = CrudController::handleCoupons();
$coupons = CrudController::listTable('coupons?orderBy=id_coupon&orderMode=DESC');

$editCoupon = null;
if (!empty($_GET['edit'])) {
    foreach ($coupons as $cp) {
        if ((int) $cp->id_coupon === (int) $_GET['edit']) {
            $editCoupon = $cp;
            break;
        }
    }
}
?>

<?php if ($alert): ?>
    <div class="alert alert-<?php echo CmsTemplateController::h($alert['type']); ?> alert-dismissible fade show">
        <?php echo CmsTemplateController::h($alert['text']); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas <?php echo $editCoupon ? 'fa-edit' : 'fa-ticket-alt'; ?> mr-2"></i>
                <?php echo $editCoupon ? 'Editar Cupón' : 'Nuevo Cupón de Descuento'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/coupons">
                    <input type="hidden" name="crud_action" value="<?php echo $editCoupon ? 'update_coupon' : 'create_coupon'; ?>">
                    <?php if ($editCoupon): ?>
                        <input type="hidden" name="id_coupon" value="<?php echo (int) $editCoupon->id_coupon; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="font-weight-bold small">Código del cupón *</label>
                        <input type="text" name="code_coupon" class="form-control form-control-sm text-uppercase" required
                               value="<?php echo CmsTemplateController::h($editCoupon->code_coupon ?? ''); ?>"
                               placeholder="Ej. CIP2026">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Descripción</label>
                        <input type="text" name="description_coupon" class="form-control form-control-sm"
                               value="<?php echo CmsTemplateController::h($editCoupon->description_coupon ?? ''); ?>"
                               placeholder="Ej. Descuento institucional por campaña">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Descuento (%) *</label>
                            <input type="number" min="1" max="100" name="discount_percent_coupon" class="form-control form-control-sm" required
                                   value="<?php echo (int) ($editCoupon->discount_percent_coupon ?? 10); ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Máx. usos</label>
                            <input type="number" min="1" name="max_uses_coupon" class="form-control form-control-sm"
                                   value="<?php echo (int) ($editCoupon->max_uses_coupon ?? 100); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Válido desde</label>
                            <input type="date" name="valid_from_coupon" class="form-control form-control-sm"
                                   value="<?php echo CmsTemplateController::h($editCoupon->valid_from_coupon ?? date('Y-m-d')); ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Válido hasta</label>
                            <input type="date" name="valid_until_coupon" class="form-control form-control-sm"
                                   value="<?php echo CmsTemplateController::h($editCoupon->valid_until_coupon ?? date('Y-m-d', strtotime('+3 months'))); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Estado</label>
                        <select name="status_coupon" class="form-control form-control-sm">
                            <option value="1" <?php echo ((int) ($editCoupon->status_coupon ?? 1)) === 1 ? 'selected' : ''; ?>>Activo</option>
                            <option value="0" <?php echo isset($editCoupon) && (int) $editCoupon->status_coupon === 0 ? 'selected' : ''; ?>>Inactivo</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editCoupon ? 'Guardar cambios' : 'Crear cupón'; ?>
                    </button>
                    <?php if ($editCoupon): ?>
                        <a href="/coupons" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-ticket-alt mr-2"></i>Cupones Registrados (<?php echo count($coupons); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descuento</th>
                            <th>Vigencia</th>
                            <th>Usos / Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coupons as $cp): ?>
                            <tr>
                                <td>
                                    <strong><code><?php echo CmsTemplateController::h($cp->code_coupon); ?></code></strong>
                                    <div class="small text-muted"><?php echo CmsTemplateController::h($cp->description_coupon ?? ''); ?></div>
                                </td>
                                <td><span class="badge badge-cip-yellow">-<?php echo (int) $cp->discount_percent_coupon; ?>%</span></td>
                                <td class="small">
                                    <?php echo CmsTemplateController::h($cp->valid_from_coupon ?? '-'); ?>
                                    <div class="text-muted">hasta <?php echo CmsTemplateController::h($cp->valid_until_coupon ?? '-'); ?></div>
                                </td>
                                <td class="small">
                                    <?php echo (int) ($cp->uses_count_coupon ?? 0); ?> / <?php echo (int) ($cp->max_uses_coupon ?? 0); ?>
                                    <div>
                                        <span class="badge <?php echo (int) ($cp->status_coupon ?? 1) === 1 ? 'badge-success' : 'badge-secondary'; ?>">
                                            <?php echo (int) ($cp->status_coupon ?? 1) === 1 ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/coupons?edit=<?php echo (int) $cp->id_coupon; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/coupons" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este cupón?');">
                                        <input type="hidden" name="crud_action" value="delete_coupon">
                                        <input type="hidden" name="id_coupon" value="<?php echo (int) $cp->id_coupon; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($coupons)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay cupones registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
