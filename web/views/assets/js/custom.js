$(document).ready(function() {
    $('.dd').nestable({
          'maxDepth' : 1
       });
       $('#serialization').val(window.JSON.stringify($('.dd').nestable('serialize')));
       $('.tagsInput').tagsInput({
         'width':'100%',
         'interactive':true,
         'delimiter': ',',   // Or a string with a single delimiter. Ex: ';'
         'removeWithBackspace' : true,
         'minChars' : 0,
         'maxChars' : 0, // if not provided there is no limit
         'placeholderColor' : '#666666'
       });
});
$('.dd').on('change', function() {
  var updatedSerialization = window.JSON.stringify($('.dd').nestable('serialize'));
  var url = $('#ajax_url_for_serialization').val();
  $('#serialization').val(updatedSerialization);
  updateSerialization(url, updatedSerialization);
});

function updateSerialization(url, updatedSerialization) {

    // $.ajax(function() {
    //     type : 'POST',
    //     url : url,
    //     data : { updatedSerialization : updatedSerialization },
    //     success : function() {
    //         console.log('updated');
    //     }
    // });

    $.post(url, {updatedSerialization : updatedSerialization}, function(response){
        $('#reload_section').html(response);
    });
}

(function() {
    function showLoginMessage(form, message, type) {
        var alert = form.querySelector('[data-login-message]');
        if (!alert) {
            return;
        }

        alert.classList.remove('d-none', 'alert-success', 'alert-danger');
        alert.classList.add(type === 'success' ? 'alert-success' : 'alert-danger');
        alert.textContent = message;
    }

    window.toggoleForm = function(formType) {
        var selectors = {
            login: '.login-form',
            registration: '.register-form',
            forgot_password: '.forgot-password-form'
        };
        var container = document.querySelector('.user-dashboard-box');
        var target = container && selectors[formType]
            ? container.querySelector(selectors[formType])
            : null;

        if (!target) {
            return true;
        }

        container.querySelectorAll('.user-dashboard-content').forEach(function(form) {
            form.classList.toggle('hidden', form !== target);
        });

        var input = target.querySelector('input');
        if (input) {
            input.focus();
        }

        return false;
    };

    function initializeLoginForms() {
        document.querySelectorAll('.web-login-form').forEach(function(form) {
            form.addEventListener('submit', async function(event) {
                event.preventDefault();

                var emailInput = form.querySelector('input[name="email_user"]');
                var passwordInput = form.querySelector('input[name="password_user"]');
                var submitButton = form.querySelector('[data-login-submit]');
                var email = emailInput.value.trim();
                var password = passwordInput.value;

                if (!email || !emailInput.checkValidity()) {
                    showLoginMessage(form, 'Introduce un correo electrónico válido.', 'error');
                    emailInput.focus();
                    return;
                }

                if (!password.trim()) {
                    showLoginMessage(form, 'Introduce tu contraseña.', 'error');
                    passwordInput.focus();
                    return;
                }

                showLoginMessage(form, '', 'success');
                form.querySelector('[data-login-message]').classList.add('d-none');
                form.setAttribute('aria-busy', 'true');

                var originalLabel = submitButton.textContent;
                submitButton.disabled = true;
                submitButton.textContent = 'Iniciando sesión...';

                try {
                    var response;
                    try {
                        response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                            },
                            body: new URLSearchParams({
                                email_user: email,
                                password_user: password
                            }).toString(),
                            credentials: 'same-origin'
                        });
                    } catch (error) {
                        throw new Error('No se pudo conectar con el servicio de autenticación.');
                    }

                    var result;
                    try {
                        result = await response.json();
                    } catch (error) {
                        throw new Error('La API devolvió una respuesta inválida. Revisa su disponibilidad y la base de datos.');
                    }

                    if (!response.ok || !result || !result.success) {
                        throw new Error(result && result.message
                            ? result.message
                            : 'No se pudo iniciar sesión.');
                    }

                    showLoginMessage(form, result.message, 'success');
                } catch (error) {
                    showLoginMessage(
                        form,
                        error.message || 'No se pudo conectar con el servicio de autenticación.',
                        'error'
                    );
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = originalLabel;
                    form.removeAttribute('aria-busy');
                }
            });
        });

        if (window.location.hash === '#forgot-password') {
            window.toggoleForm('forgot_password');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeLoginForms);
    } else {
        initializeLoginForms();
    }
})();
