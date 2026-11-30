const { defineConfig } = require('cypress');

module.exports = defineConfig({
  watchForFileChanges: false,
  e2e: {
    baseUrl: 'http://web.academy.com',
    specPattern: 'cypress/e2e/**/*.cy.js',
    excludeSpecPattern: ['**/node_modules/**', '**/vendor/**', '**/api/**', '**/ppts/**'],
    supportFile: false,
    video: false,
    screenshotOnRunFailure: true,
    defaultCommandTimeout: 8000,
  },
});
