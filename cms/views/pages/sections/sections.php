<?php

$alert = CrudController::handleSections();
$courses = CrudController::listTable('courses?orderBy=title_course&orderMode=ASC');
$sections = CrudController::listTable('relations?rel=sections,courses&type=section,course&orderBy=id_section&orderMode=DESC');

$editSec = null;
if (!empty($_GET['edit'])) {
    foreach ($sections as $s) {
        if ((int) $s->id_section === (int) $_GET['edit']) {
            $editSec = $s;
            break;
        }
    }
}

$filterCourse = (int) ($_GET['course'] ?? 0);
$visibleSections = $filterCourse > 0
    ? array_values(array_filter($sections, static fn ($s) => (int) ($s->id_course_section ?? 0) === $filterCourse))
    : $sections;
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
                <i class="fas <?php echo $editSec ? 'fa-edit' : 'fa-plus-circle'; ?> mr-2"></i>
                <?php echo $editSec ? 'Editar Sección' : 'Nueva Sección / Módulo'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/sections">
                    <input type="hidden" name="crud_action" value="<?php echo $editSec ? 'update_section' : 'create_section'; ?>">
                    <?php if ($editSec): ?>
                        <input type="hidden" name="id_section" value="<?php echo (int) $editSec->id_section; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="font-weight-bold">Curso *</label>
                        <select name="id_course_section" class="form-control" required>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo (int) $c->id_course; ?>"
                                    <?php echo (int) ($editSec->id_course_section ?? $filterCourse) === (int) $c->id_course ? 'selected' : ''; ?>>
                                    <?php echo CmsTemplateController::h($c->title_course); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Título de la sección *</label>
                        <input type="text" name="title_section" class="form-control" required
                               value="<?php echo CmsTemplateController::h($editSec->title_section ?? ''); ?>"
                               placeholder="Ej. Módulo 1: Introducción">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Descripción</label>
                        <textarea name="description_section" class="form-control" rows="3"><?php echo CmsTemplateController::h($editSec->description_section ?? ''); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Orden</label>
                            <input type="number" min="1" name="order_section" class="form-control"
                                   value="<?php echo (int) ($editSec->order_section ?? 1); ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold">Estado</label>
                            <select name="status_section" class="form-control">
                                <option value="1" <?php echo ((int) ($editSec->status_section ?? 1)) === 1 ? 'selected' : ''; ?>>Activa</option>
                                <option value="0" <?php echo isset($editSec) && (int) $editSec->status_section === 0 ? 'selected' : ''; ?>>Oculta</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editSec ? 'Guardar cambios' : 'Crear sección'; ?>
                    </button>
                    <?php if ($editSec): ?>
                        <a href="/sections" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <span><i class="fas fa-layer-group mr-2"></i>Secciones de Cursos (<?php echo count($visibleSections); ?>)</span>
                <form method="get" action="/sections" class="form-inline mt-2 mt-md-0">
                    <select name="course" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="0">Todos los cursos</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?php echo (int) $c->id_course; ?>" <?php echo $filterCourse === (int) $c->id_course ? 'selected' : ''; ?>>
                                <?php echo CmsTemplateController::h($c->title_course); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Sección</th>
                            <th>Curso</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visibleSections as $sec): ?>
                            <tr>
                                <td><span class="badge badge-cip-yellow">#<?php echo (int) $sec->order_section; ?></span></td>
                                <td>
                                    <strong><?php echo CmsTemplateController::h($sec->title_section); ?></strong>
                                    <?php if (!empty($sec->description_section)): ?>
                                        <div class="small text-muted"><?php echo CmsTemplateController::h($sec->description_section); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="small"><?php echo CmsTemplateController::h($sec->title_course ?? ''); ?></td>
                                <td>
                                    <span class="badge <?php echo (int) ($sec->status_section ?? 1) === 1 ? 'badge-success' : 'badge-secondary'; ?>">
                                        <?php echo (int) ($sec->status_section ?? 1) === 1 ? 'Activa' : 'Oculta'; ?>
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/sections?edit=<?php echo (int) $sec->id_section; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/sections" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta sección?');">
                                        <input type="hidden" name="crud_action" value="delete_section">
                                        <input type="hidden" name="id_section" value="<?php echo (int) $sec->id_section; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($visibleSections)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay secciones registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
