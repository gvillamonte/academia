<?php

$alert = CrudController::handleCourses();
$categories = CrudController::listTable('categories?orderBy=name_category&orderMode=ASC');
$subcategories = CrudController::listTable('subcategories?orderBy=name_subcategory&orderMode=ASC');
$instructors = CrudController::listTable('instructors?orderBy=name_instructor&orderMode=ASC');
$courses = CrudController::listTable('relations?rel=courses,categories&type=course,category&orderBy=id_course&orderMode=DESC');

$subcatMap = [];
foreach ($subcategories as $sc) {
    $subcatMap[(int) $sc->id_subcategory] = $sc->name_subcategory;
}

$editCourse = null;
if (!empty($_GET['edit'])) {
    foreach ($courses as $c) {
        if ((int) $c->id_course === (int) $_GET['edit']) {
            $editCourse = $c;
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

<div class="card card-cip mb-4">
    <div class="card-header">
        <i class="fas <?php echo $editCourse ? 'fa-edit' : 'fa-plus-circle'; ?> mr-2"></i>
        <?php echo $editCourse ? 'Editar Curso #' . (int) $editCourse->id_course : 'Publicar Nuevo Curso'; ?>
    </div>
    <div class="card-body">
        <form method="post" action="/courses">
            <input type="hidden" name="crud_action" value="<?php echo $editCourse ? 'update_course' : 'create_course'; ?>">
            <?php if ($editCourse): ?>
                <input type="hidden" name="id_course" value="<?php echo (int) $editCourse->id_course; ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group col-md-5">
                    <label class="font-weight-bold">Título del curso *</label>
                    <input type="text" name="title_course" class="form-control" required
                           value="<?php echo CmsTemplateController::h($editCourse->title_course ?? ''); ?>"
                           placeholder="Ej. Diseño de Puentes con CSI Bridge">
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold">Categoría *</label>
                    <select name="id_category_course" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo (int) $cat->id_category; ?>"
                                <?php echo (int) ($editCourse->id_category_course ?? 0) === (int) $cat->id_category ? 'selected' : ''; ?>>
                                <?php echo CmsTemplateController::h($cat->name_category); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Subcategoría</label>
                    <select name="id_subcategory_course" class="form-control">
                        <option value="0">— Ninguna —</option>
                        <?php foreach ($subcategories as $sc): ?>
                            <option value="<?php echo (int) $sc->id_subcategory; ?>"
                                <?php echo (int) ($editCourse->id_subcategory_course ?? 0) === (int) $sc->id_subcategory ? 'selected' : ''; ?>>
                                <?php echo CmsTemplateController::h($sc->name_subcategory); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Nivel</label>
                    <select name="level_course" class="form-control">
                        <?php foreach (['Principiante', 'Intermedio', 'Avanzado'] as $lvl): ?>
                            <option value="<?php echo $lvl; ?>" <?php echo ($editCourse->level_course ?? 'Principiante') === $lvl ? 'selected' : ''; ?>>
                                <?php echo $lvl; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Instructor asignado</label>
                    <select name="id_instructor_course" class="form-control">
                        <option value="0">— Seleccionar instructor —</option>
                        <?php foreach ($instructors as $inst): ?>
                            <option value="<?php echo (int) $inst->id_instructor; ?>"
                                <?php echo (int) ($editCourse->id_instructor_course ?? 0) === (int) $inst->id_instructor ? 'selected' : ''; ?>>
                                <?php echo CmsTemplateController::h(trim(($inst->name_instructor ?? '') . ' ' . ($inst->lastname_instructor ?? ''))); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="instructor_course" value="<?php echo CmsTemplateController::h($editCourse->instructor_course ?? 'Docente CIP'); ?>">
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Precio (S/)</label>
                    <input type="number" step="0.01" min="0" name="price_course" class="form-control"
                           value="<?php echo CmsTemplateController::h((string) ($editCourse->price_course ?? '150.00')); ?>">
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Precio Oferta (S/)</label>
                    <input type="number" step="0.01" min="0" name="discount_price_course" class="form-control"
                           value="<?php echo CmsTemplateController::h((string) ($editCourse->discount_price_course ?? '')); ?>"
                           placeholder="Opcional">
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Duración</label>
                    <input type="text" name="duration_course" class="form-control"
                           value="<?php echo CmsTemplateController::h($editCourse->duration_course ?? '12:00:00'); ?>">
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Estado</label>
                    <select name="status_course" class="form-control">
                        <option value="1" <?php echo ((int) ($editCourse->status_course ?? 1)) === 1 ? 'selected' : ''; ?>>Publicado</option>
                        <option value="0" <?php echo isset($editCourse) && (int) $editCourse->status_course === 0 ? 'selected' : ''; ?>>Oculto</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Subtítulo / Resumen corto</label>
                    <input type="text" name="subtitle_course" class="form-control"
                           value="<?php echo CmsTemplateController::h($editCourse->subtitle_course ?? ''); ?>">
                </div>
                <div class="form-group col-md-4">
                    <label class="font-weight-bold">Imagen miniatura</label>
                    <input type="text" name="image_course" class="form-control"
                           value="<?php echo CmsTemplateController::h($editCourse->image_course ?? '/views/assets/img/course_thumbnail_default_12.jpg'); ?>">
                </div>
                <div class="form-group col-md-2">
                    <label class="font-weight-bold">Slug URL</label>
                    <input type="text" name="url_course" class="form-control"
                           value="<?php echo CmsTemplateController::h($editCourse->url_course ?? ''); ?>" placeholder="Auto">
                </div>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Descripción completa</label>
                <textarea name="description_course" class="form-control" rows="2"><?php echo CmsTemplateController::h($editCourse->description_course ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Lo que aprenderá (separado por |)</label>
                    <input type="text" name="what_learn_course" class="form-control"
                           value="<?php echo CmsTemplateController::h($editCourse->what_learn_course ?? ''); ?>"
                           placeholder="Objetivo 1|Objetivo 2|Objetivo 3">
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Requisitos (separado por |)</label>
                    <input type="text" name="requirements_course" class="form-control"
                           value="<?php echo CmsTemplateController::h($editCourse->requirements_course ?? ''); ?>"
                           placeholder="Requisito 1|Requisito 2">
                </div>
            </div>

            <button type="submit" class="btn btn-cip">
                <i class="fas fa-save mr-1"></i> <?php echo $editCourse ? 'Actualizar curso' : 'Guardar y publicar curso'; ?>
            </button>
            <?php if ($editCourse): ?>
                <a href="/courses" class="btn btn-outline-secondary ml-2">Cancelar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card card-cip">
    <div class="card-header">
        <i class="fas fa-book mr-2"></i>Catálogo de Cursos en Base de Datos (<?php echo count($courses); ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Curso</th>
                    <th>Categoría</th>
                    <th>Docente</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                    <tr>
                        <td><?php echo (int) $c->id_course; ?></td>
                        <td>
                            <strong><?php echo CmsTemplateController::h($c->title_course); ?></strong>
                            <div class="small text-muted">
                                <a href="<?php echo CmsTemplateController::h(CmsConfig::webUrl() . '/course/' . urlencode($c->url_course)); ?>" target="_blank">
                                    Ver en Portal Web <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-cip"><?php echo CmsTemplateController::h($c->name_category ?? ''); ?></span>
                            <?php if (!empty($c->id_subcategory_course) && isset($subcatMap[(int) $c->id_subcategory_course])): ?>
                                <div class="small text-muted mt-1"><?php echo CmsTemplateController::h($subcatMap[(int) $c->id_subcategory_course]); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?php echo CmsTemplateController::h($c->instructor_course); ?></td>
                        <td>
                            <strong>S/ <?php echo number_format((float) ($c->discount_price_course ?? $c->price_course), 2); ?></strong>
                        </td>
                        <td>
                            <span class="badge <?php echo (int) $c->status_course === 1 ? 'badge-success' : 'badge-secondary'; ?>">
                                <?php echo (int) $c->status_course === 1 ? 'Publicado' : 'Oculto'; ?>
                            </span>
                        </td>
                        <td class="text-right text-nowrap">
                            <a href="/courses?edit=<?php echo (int) $c->id_course; ?>" class="btn btn-sm btn-outline-cip mr-1" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="post" action="/courses" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este curso y sus lecciones?');">
                                <input type="hidden" name="crud_action" value="delete_course">
                                <input type="hidden" name="id_course" value="<?php echo (int) $c->id_course; ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($courses)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No hay cursos registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
