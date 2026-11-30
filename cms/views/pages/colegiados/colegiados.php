<?php

$alert = CrudController::handleColegiados();
$colegiados = CrudController::listTable('colegiados?orderBy=id_colegiado&orderMode=DESC');

$today = date('Y-m-d');
$habilitadosCount = 0;
$inhabilitadosCount = 0;
foreach ($colegiados as $col) {
    $isHab = strtolower((string) ($col->status_colegiado ?? '')) === 'habilitado'
        && !empty($col->valid_until_colegiado)
        && $col->valid_until_colegiado >= $today;
    if ($isHab) {
        $habilitadosCount++;
    } else {
        $inhabilitadosCount++;
    }
}

$filterStatus = trim((string) ($_GET['status'] ?? 'all'));
$searchQ = mb_strtolower(trim((string) ($_GET['q'] ?? '')), 'UTF-8');

$filtered = array_values(array_filter($colegiados, static function ($col) use ($filterStatus, $searchQ, $today) {
    $isHab = strtolower((string) ($col->status_colegiado ?? '')) === 'habilitado'
        && !empty($col->valid_until_colegiado)
        && $col->valid_until_colegiado >= $today;

    if ($filterStatus === 'habilitado' && !$isHab) {
        return false;
    }
    if ($filterStatus === 'inhabilitado' && $isHab) {
        return false;
    }
    if ($searchQ !== '') {
        $hay = mb_strtolower(
            ($col->cip_code_colegiado ?? '') . ' ' .
            ($col->dni_colegiado ?? '') . ' ' .
            ($col->name_colegiado ?? '') . ' ' .
            ($col->lastname_colegiado ?? '') . ' ' .
            ($col->chapter_colegiado ?? '') . ' ' .
            ($col->email_colegiado ?? ''),
            'UTF-8'
        );
        if (mb_strpos($hay, $searchQ) === false) {
            return false;
        }
    }
    return true;
}));
?>

<?php if ($alert): ?>
    <div class="alert alert-<?php echo CmsTemplateController::h($alert['type']); ?> alert-dismissible fade show">
        <?php echo CmsTemplateController::h($alert['text']); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<!-- KPIs del Padrón CIP -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo count($colegiados); ?></div>
                    <div class="kpi-label">Colegiados en padrón</div>
                </div>
                <div class="kpi-icon"><i class="fas fa-id-card"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value text-success"><?php echo $habilitadosCount; ?></div>
                    <div class="kpi-label">Habilitados (20% desc. activo)</div>
                </div>
                <div class="kpi-icon"><i class="fas fa-check-circle text-success"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value text-danger"><?php echo $inhabilitadosCount; ?></div>
                    <div class="kpi-label">Inhabilitados / Pago vencido</div>
                </div>
                <div class="kpi-icon"><i class="fas fa-exclamation-triangle text-danger"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Formulario Nuevo Colegiado -->
    <div class="col-xl-4 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-user-plus mr-2"></i>Registrar Colegiado CIP
            </div>
            <div class="card-body">
                <form method="post" action="/colegiados">
                    <input type="hidden" name="crud_action" value="create_colegiado">

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Código CIP *</label>
                            <input type="text" name="cip_code_colegiado" class="form-control form-control-sm" placeholder="Ej. 20260020" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">DNI *</label>
                            <input type="text" name="dni_colegiado" class="form-control form-control-sm" maxlength="15" placeholder="8 dígitos" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Nombres *</label>
                        <input type="text" name="name_colegiado" class="form-control form-control-sm" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Apellidos *</label>
                        <input type="text" name="lastname_colegiado" class="form-control form-control-sm" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Correo electrónico</label>
                        <input type="email" name="email_colegiado" class="form-control form-control-sm" placeholder="ingeniero@cip.org.pe">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Capítulo / Especialidad</label>
                        <select name="chapter_colegiado" class="form-control form-control-sm">
                            <option value="Ingeniería Civil">Ingeniería Civil</option>
                            <option value="Ingeniería de Sistemas">Ingeniería de Sistemas</option>
                            <option value="Ingeniería Industrial">Ingeniería Industrial</option>
                            <option value="Ingeniería Mecánica">Ingeniería Mecánica</option>
                            <option value="Ingeniería Eléctrica">Ingeniería Eléctrica</option>
                            <option value="Ingeniería Ambiental y Energía">Ingeniería Ambiental y Energía</option>
                            <option value="Gestión de Proyectos">Gestión de Proyectos</option>
                            <option value="BIM y Modelado 3D">BIM y Modelado 3D</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Fecha de último pago *</label>
                            <input type="date" name="last_payment_date_colegiado" class="form-control form-control-sm" value="<?php echo $today; ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Habilitado hasta *</label>
                            <input type="date" name="valid_until_colegiado" class="form-control form-control-sm" value="<?php echo date('Y-m-d', strtotime('+6 months')); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label class="font-weight-bold small">Estado</label>
                            <select name="status_colegiado" class="form-control form-control-sm">
                                <option value="habilitado">Habilitado</option>
                                <option value="inhabilitado">Inhabilitado</option>
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label class="font-weight-bold small">Descuento (%)</label>
                            <input type="number" name="discount_percent_colegiado" class="form-control form-control-sm" value="20" min="0" max="100" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i>Guardar colegiado
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabla Padrón de Colegiados -->
    <div class="col-xl-8 mb-4">
        <div class="card card-cip">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <span><i class="fas fa-address-book mr-2"></i>Padrón de Colegiados CIP (<?php echo count($filtered); ?>)</span>
                <form method="get" action="/colegiados" class="form-inline mt-2 mt-md-0">
                    <input type="text" name="q" class="form-control form-control-sm mr-1" placeholder="Buscar CIP, DNI o nombre..." value="<?php echo CmsTemplateController::h($_GET['q'] ?? ''); ?>">
                    <select name="status" class="form-control form-control-sm mr-1">
                        <option value="all" <?php echo $filterStatus === 'all' ? 'selected' : ''; ?>>Todos</option>
                        <option value="habilitado" <?php echo $filterStatus === 'habilitado' ? 'selected' : ''; ?>>Habilitados</option>
                        <option value="inhabilitado" <?php echo $filterStatus === 'inhabilitado' ? 'selected' : ''; ?>>Inhabilitados</option>
                    </select>
                    <button type="submit" class="btn btn-cip-yellow btn-sm">Filtrar</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead>
                        <tr>
                            <th>CIP / DNI</th>
                            <th>Ingeniero</th>
                            <th>Pago / Vigencia / Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filtered as $col): ?>
                            <?php
                                $isHab = strtolower((string) ($col->status_colegiado ?? '')) === 'habilitado'
                                    && !empty($col->valid_until_colegiado)
                                    && $col->valid_until_colegiado >= $today;
                            ?>
                            <tr>
                                <td class="align-middle">
                                    <strong><?php echo CmsTemplateController::h($col->cip_code_colegiado); ?></strong>
                                    <div class="small text-muted">DNI: <?php echo CmsTemplateController::h($col->dni_colegiado); ?></div>
                                    <span class="badge <?php echo $isHab ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo $isHab ? 'Habilitado -' . (int) ($col->discount_percent_colegiado ?? 20) . '%' : 'Inhabilitado'; ?>
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <strong><?php echo CmsTemplateController::h(trim(($col->name_colegiado ?? '') . ' ' . ($col->lastname_colegiado ?? ''))); ?></strong>
                                    <div class="small text-muted"><?php echo CmsTemplateController::h($col->chapter_colegiado ?? ''); ?></div>
                                    <?php if (!empty($col->email_colegiado)): ?>
                                        <div class="small text-muted"><?php echo CmsTemplateController::h($col->email_colegiado); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <form method="post" action="/colegiados" class="form-inline flex-wrap">
                                        <input type="hidden" name="crud_action" value="update_colegiado">
                                        <input type="hidden" name="id_colegiado" value="<?php echo (int) $col->id_colegiado; ?>">
                                        <input type="date" name="last_payment_date_colegiado" class="form-control form-control-sm mr-1 mb-1" title="Fecha de último pago" value="<?php echo CmsTemplateController::h($col->last_payment_date_colegiado); ?>">
                                        <input type="date" name="valid_until_colegiado" class="form-control form-control-sm mr-1 mb-1" title="Vigente hasta" value="<?php echo CmsTemplateController::h($col->valid_until_colegiado); ?>">
                                        <select name="status_colegiado" class="form-control form-control-sm mr-1 mb-1">
                                            <option value="habilitado" <?php echo ($col->status_colegiado ?? '') === 'habilitado' ? 'selected' : ''; ?>>Habilitado</option>
                                            <option value="inhabilitado" <?php echo ($col->status_colegiado ?? '') === 'inhabilitado' ? 'selected' : ''; ?>>Inhabilitado</option>
                                        </select>
                                        <input type="number" name="discount_percent_colegiado" class="form-control form-control-sm mr-1 mb-1" style="width:62px;" min="0" max="100" title="Descuento %" value="<?php echo (int) ($col->discount_percent_colegiado ?? 20); ?>">
                                        <button type="submit" class="btn btn-sm btn-cip mb-1" title="Guardar cambios">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="align-middle text-right text-nowrap">
                                    <form method="post" action="/colegiados" class="d-inline">
                                        <input type="hidden" name="crud_action" value="renew_payment">
                                        <input type="hidden" name="id_colegiado" value="<?php echo (int) $col->id_colegiado; ?>">
                                        <button type="submit" class="btn btn-sm btn-success" title="Actualizar pago hoy (+6 meses, habilitado -20%)">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </form>
                                    <form method="post" action="/colegiados" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este colegiado del padrón?');">
                                        <input type="hidden" name="crud_action" value="delete_colegiado">
                                        <input type="hidden" name="id_colegiado" value="<?php echo (int) $col->id_colegiado; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($filtered)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No se encontraron colegiados con los filtros seleccionados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
