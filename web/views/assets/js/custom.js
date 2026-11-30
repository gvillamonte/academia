/* ============================================================================
   Funciones Interactivas — Portal Web Academia CIP
   ============================================================================ */

function toggleForm(formType) {
    if (formType === 'login') {
        $('.login-form').removeClass('hidden');
        $('.forgot-password-form, .register-form').addClass('hidden');
    } else if (formType === 'registration') {
        $('.register-form').removeClass('hidden');
        $('.login-form, .forgot-password-form').addClass('hidden');
    } else if (formType === 'forgot_password') {
        $('.forgot-password-form').removeClass('hidden');
        $('.login-form, .register-form').addClass('hidden');
    }
}

// Alias por compatibilidad
function toggoleForm(formType) {
    toggleForm(formType);
}

function addToCart(courseId, redirectAfter) {
    $.ajax({
        url: '/ajax/cart.ajax.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'add', course_id: courseId },
        success: function (res) {
            if (res && typeof res.count !== 'undefined') {
                $('#cart_items .number').text(res.count);
            }
            if (typeof toastr !== 'undefined' && res && res.message) {
                if (res.added) {
                    toastr.success(res.message, 'Carrito de compras');
                } else {
                    toastr.info(res.message, 'Carrito de compras');
                }
            }
            if (redirectAfter) {
                window.location.href = '/checkout';
            } else {
                setTimeout(function () {
                    window.location.reload();
                }, 650);
            }
        },
        error: function () {
            if (typeof toastr !== 'undefined') {
                toastr.error('No se pudo agregar el curso al carrito.', 'Error');
            }
        }
    });
}

function removeFromCart(courseId) {
    $.ajax({
        url: '/ajax/cart.ajax.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'remove', course_id: courseId },
        success: function (res) {
            if (typeof toastr !== 'undefined' && res && res.message) {
                toastr.info(res.message, 'Carrito de compras');
            }
            window.location.reload();
        }
    });
}

function handleCartItems(el) {
    var courseId = $(el).data('course-id') || $(el).attr('id');
    addToCart(courseId, false);
}

function handleBuyNow(el) {
    var courseId = $(el).data('course-id') || String($(el).attr('id') || '').replace('course_', '');
    addToCart(courseId, true);
}

$(document).ready(function () {
    if (typeof toastr !== 'undefined') {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-bottom-right',
            timeOut: '3000'
        };
    }

    if ($('.dd').length && typeof $.fn.nestable === 'function') {
        $('.dd').nestable({ maxDepth: 1 });
    }

    if ($('.tagsInput').length && typeof $.fn.tagsinput === 'function') {
        $('.tagsInput').tagsinput();
    }
});
