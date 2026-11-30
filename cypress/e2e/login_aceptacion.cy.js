describe('Pruebas de Aceptacion (UAT) y Sistema E2E — Modulo Login (HE-002 / HE-003)', () => {
  beforeEach(() => {
    // Evitar que scripts heredados de la maqueta (custom.js tagsInput/nestable) aborten la prueba E2E
    cy.on('uncaught:exception', () => false);
  });

  it('UAT-01: navega desde portada hacia /login y muestra titulos claros en espanol', () => {
    cy.visit('/');
    cy.get('[data-cy="nav-login"]').should('be.visible').click();
    cy.url().should('include', '/login');
    cy.title().should('eq', 'Iniciar Sesión | Academia Online');
    cy.contains('Iniciar Sesión — Usuarios Registrados').should('be.visible');
  });

  it('UAT-02: muestra errores de validacion claros y conserva el correo cuando la contrasena es corta', () => {
    cy.visit('/login');
    cy.get('[data-cy="login-email"]').type('alumno.qa@academy.com');
    cy.get('[data-cy="login-password"]').type('123');
    cy.get('[data-cy="login-submit"]').click();

    cy.get('[data-cy="login-alert"]')
      .should('be.visible')
      .and('have.class', 'alert-danger')
      .and('contain', 'La contraseña debe tener al menos 6 caracteres.');
    cy.get('[data-cy="login-email"]').should('have.value', 'alumno.qa@academy.com');
  });

  it('UAT-03: permite iniciar sesion a un estudiante registrado contra api.academy.com y DBAcademiaCip', () => {
    cy.visit('/login');
    cy.get('[data-cy="login-email"]').type('efrain@academy.com');
    cy.get('[data-cy="login-password"]').type('password123');
    cy.get('[data-cy="toggle-password"]').click();
    cy.get('[data-cy="login-password"]').should('have.attr', 'type', 'text');
    cy.get('[data-cy="login-submit"]').click();

    cy.get('[data-cy="login-alert"]')
      .should('be.visible')
      .and('have.class', 'alert-success')
      .and('contain', 'Inicio de sesión exitoso');
  });

  it('UAT-04: alterna al formulario de recuperacion de contrasena (HE-003) y confirma envio', () => {
    cy.visit('/login');
    cy.get('[data-cy="link-forgot"]').click();
    cy.get('[data-cy="forgot-form"]').should('be.visible');
    cy.get('[data-cy="forgot-email"]').type('efrain@academy.com');
    cy.get('[data-cy="forgot-submit"]').click();

    cy.get('[data-cy="forgot-alert"]')
      .should('be.visible')
      .and('have.class', 'alert-success')
      .and('contain', 'recibirás instrucciones para restablecer tu contraseña');
  });
});
