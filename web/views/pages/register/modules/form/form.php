     <!-- =====================================
        Register Form
        ====================================== -->

        <section class="category-course-list-area mt-4 pt-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                      <div class="user-dashboard-box mt-3">
                          <div class="user-dashboard-content w-100 login-form hidden">
                              <div class="content-title-box">
                                  <div class="title">Login</div>
                                  <div class="subtitle">Provide your valid login credentials.</div>
                              </div>
                              <form action="/controllers/login.controller.php" method="post" class="web-login-form" novalidate>
                                  <div class="alert alert-danger d-none" data-login-message role="alert" aria-live="polite"></div>
                                  <div class="content-box">
                                      <div class="basic-group">
                                          <div class="mb-3">
                                              <label class="form-label" for="login-email"><span class="input-field-icon"><i class="fas fa-envelope"></i></span> Email:</label>
                                              <input type="email" class="form-control" name="email_user" id="login-email" placeholder="Email" autocomplete="email" required>
                                          </div>
                                          <div class="mb-3">
                                              <label class="form-label" for="login-password"><span class="input-field-icon"><i class="fas fa-lock"></i></span> Password:</label>
                                              <input type="password" class="form-control" name="password_user" id="login-password" placeholder="Password" autocomplete="current-password" required>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="content-update-box">
                                      <button type="submit" class="btn" data-login-submit>Login</button>
                                  </div>
                                  <div class="forgot-pass text-center">
                                      <span>or</span>
                                      <a href="/login#forgot-password" onclick="return toggoleForm('forgot_password')">Forgot password</a>
                                  </div>
                                  <div class="account-have text-center">
                                      Do not have an account? <a href="/register" onclick="return toggoleForm('registration')">Sign up</a>
                                  </div>
                              </form>
                          </div>
                          <div class="user-dashboard-content w-100 register-form">
                              <div class="content-title-box">
                                  <div class="title">Registration form</div>
                                  <div class="subtitle">Sign up and start learning.</div>
                              </div>
                              <form action="" method="post">
                                  <div class="content-box">
                                      <div class="basic-group">
                                          <div class="mb-3">
                                              <label class="form-label" for="first_name"><span class="input-field-icon"><i class="fas fa-user"></i></span> First name:</label>
                                              <input type="text" class="form-control" name="first_name" id="first_name" placeholder="First name" value="" required="">
                                          </div>
                                          <div class="mb-3">
                                              <label class="form-label" for="last_name"><span class="input-field-icon"><i class="fas fa-user"></i></span> Last name:</label>
                                              <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Last name" value="" required="">
                                          </div>
                                          <div class="mb-3">
                                              <label class="form-label" for="registration-email"><span class="input-field-icon"><i class="fas fa-envelope"></i></span> Email:</label>
                                              <input type="email" class="form-control" name="email" id="registration-email" placeholder="Email" value="" required="">
                                          </div>
                                          <div class="mb-3">
                                              <label class="form-label" for="registration-password"><span class="input-field-icon"><i class="fas fa-lock"></i></span> Password:</label>
                                              <input type="password" class="form-control" name="password" id="registration-password" placeholder="Password" value="" required="">
                                          </div>
                                      </div>
                                  </div>
                                  <div class="content-update-box">
                                      <button type="submit" class="btn">Sign up</button>
                                  </div>
                                  <div class="account-have text-center">
                                      Already have an account? <a href="/login" onclick="return toggoleForm('login')">Login</a>
                                  </div>
                              </form>
                          </div>

                         
                      </div>
                    </div>
                </div>
            </div>
        </section>