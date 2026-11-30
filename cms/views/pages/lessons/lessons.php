<?php

$alert = CrudController::handleLessons();
$courses = CrudController::listTable('courses?orderBy=title_course&orderMode=ASC');
$sections = CrudController::listTable('sections?orderBy=order_section&orderMode=ASC');
$lessons = CrudController::listTable('relations?rel=lessons,courses&type=lesson,course&orderBy=id_lesson&orderMode=DESC');

$editLes = null;
if (!empty($_GET['edit'])) {
    foreach ($lessons as $l) {
        if ((int) $l->id_lesson === (int) $_GET['edit']) {
            $editLes = $l;
            break;
        }
    }
}

$filterCourse = (int) ($_GET['course'] ?? 0);
$visibleLessons = $filterCourse > 0
    ? array_values(array_filter($lessons, static fn ($l) => (int) ($l->id_course_lesson ?? 0) === $filterCourse))
    : $lessons;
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
                <i class="fas <?php echo $editLes ? 'fa-edit' : 'fa-plus-circle'; ?> mr-2"></i>
                <?php echo $editLes ? 'Editar Lección' : 'Nueva Lección'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/lessons">
                    <input type="hidden" name="crud_action" value="<?php echo $editLes ? 'update_lesson' : 'create_lesson'; ?>">
                    <?php if ($editLes): ?>
                        <input type="hidden" name="id_lesson" value="<?php echo (int) $editLes->id_lesson; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="font-weight-bold small">Curso *</label>
                        <select name="id_course_lesson" class="form-control form-control-sm" required>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo (int) $c->id_course; ?>"
                                    <?php echo (int) ($editLes->id_course_lesson ?? $filterCourse) === (int) $c->id_course ? 'selected' : ''; ?>>
                                    <?php echo CmsTemplateController::h($c->title_course); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Sección / Módulo</label>
                        <select name="id_section_lesson" class="form-control form-control-sm">
                            <option value="0">— Escribir nombre manual abajo —</option>
                            <?php foreach ($sections as $sec): ?>
                                <option value="<?php echo (int) $sec->id_section; ?>"
                                    <?php echo (int) ($editLes->id_section_lesson ?? 0) === (int) $sec->id_section ? 'selected' : ''; ?>>
                                    [Curso #<?php echo (int) $sec->id_course_section; ?>] <?php echo CmsTemplateController::h($sec->title_section); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Nombre de sección (si no eligió arriba)</label>
                        <input type="text" name="section_lesson" class="form-control form-control-sm"
                               value="<?php echo CmsTemplateController::h($editLes->section_lesson ?? ''); ?>"
                               placeholder="Ej. Módulo 1: Fundamentos">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Título de la lección *</label>
                        <input type="text" name="title_lesson" class="form-control form-control-sm" required
                               value="<?php echo CmsTemplateController::h($editLes->title_lesson ?? ''); ?>"
                               placeholder="Ej. Configuración inicial">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-5">
                            <label class="font-weight-bold small">Tipo</label>
                            <select name="type_lesson" class="form-control form-control-sm">
                                <?php foreach (['video' => 'Video', 'lectura' => 'Lectura', 'quiz' => 'Evaluación'] as $k => $lbl): ?>
                                    <option value="<?php echo $k; ?>" <?php echo ($editLes->type_lesson ?? 'video') === $k ? 'selected' : ''; ?>>
                                        <?php echo $lbl; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="font-weight-bold small">Duración</label>
                            <input type="text" name="duration_lesson" class="form-control form-control-sm"
                                   value="<?php echo CmsTemplateController::h($editLes->duration_lesson ?? '00:35:00'); ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="font-weight-bold small">Orden</label>
                            <input type="number" min="1" name="order_lesson" class="form-control form-control-sm"
                                   value="<?php echo (int) ($editLes->order_lesson ?? 1); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">URL del video (opcional)</label>
                        <input type="text" name="video_url_lesson" class="form-control form-control-sm"
                               value="<?php echo CmsTemplateController::h($editLes->video_url_lesson ?? ''); ?>"
                               placeholder="https://...">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Contenido / Notas de clase</label>
                        <textarea name="content_lesson" class="form-control form-control-sm" rows="2"><?php echo CmsTemplateController::h($editLes->content_lesson ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Vista previa gratuita</label>
                        <select name="is_free_lesson" class="form-control form-control-sm">
                            <option value="0" <?php echo (int) ($editLes->is_free_lesson ?? 0) === 0 ? 'selected' : ''; ?>>Solo matriculados</option>
                            <option value="1" <?php echo (int) ($editLes->is_free_lesson ?? 0) === 1 ? 'selected' : ''; ?>>Clase abierta (Gratis)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editLes ? 'Guardar cambios' : 'Agregar lección'; ?>
                    </button>
                    <?php if ($editLes): ?>
                        <a href="/lessons" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <span><i class="fas fa-play-circle mr-2"></i>Lecciones Registradas (<?php echo count($visibleLessons); ?>)</span>
                <form method="get" action="/lessons" class="form-inline mt-2 mt-md-0">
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
                            <th>Curso / Sección</th>
                            <th>Lección</th>
                            <th>Tipo / Duración</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visibleLessons as $les): ?>
                            <tr>
                                <td class="small">
                                    <strong><?php echo CmsTemplateController::h($les->title_course ?? ''); ?></strong>
                                    <div class="text-muted"><?php echo CmsTemplateController::h($les->section_lesson); ?></div>
                                </td>
                                <td>
                                    <strong><?php echo CmsTemplateController::h($les->title_lesson); ?></strong>
                                    <?php if ((int) ($les->is_free_lesson ?? 0) === 1): ?>
                                        <span class="badge badge-cip-yellow ml-1">Gratis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <span class="badge badge-cip"><?php echo CmsTemplateController::h(strtoupper($les->type_lesson ?? 'video')); ?></span>
                                    <div class="text-muted mt-1"><?php echo CmsTemplateController::h($les->duration_lesson); ?></div>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/lessons?edit=<?php echo (int) $les->id_lesson; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/lessons" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta lección?');">
                                        <input type="hidden" name="crud_action" value="delete_lesson">
                                        <input type="hidden" name="id_lesson" value="<?php echo (int) $les->id_lesson; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($visibleLessons)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No hay lecciones registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
