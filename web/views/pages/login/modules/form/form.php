         <!-- =====================================
        Login Form
        ====================================== -->

        <section class="category-course-list-area mt-4 pt-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="user-dashboard-box mt-3">
                            <div class="user-dashboard-content w-100 login-form">
                                <div class="content-title-box">
                                    <div class="title">Login</div>
                                    <div class="subtitle">Provide your valid login credentials.</div>
                                </div>
                                <form action="" method="post">
                                    <div class="content-box">
                                        <div class="basic-group">
                                            <div class="mb-3">
                                                <label class="form-label" for="login-email"><span class="input-field-icon"><i class="fas fa-envelope"></i></span> Email:</label>
                                                <input type="email" class="form-control" name="email" id="login-email" placeholder="Email" value="" required="">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="login-password"><span class="input-field-icon"><i class="fas fa-lock"></i></span> Password:</label>
                                                <input type="password" class="form-control" name="password" placeholder="Password" value="" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-update-box">
                                        <button type="submit" class="btn">Login</button>
                                    </div>
                                    <div class="forgot-pass text-center">
                                        <span>Or</span>
                                        <a href="javascript::" onclick="toggoleForm('forgot_password')">Forgot password</a>
                                    </div>
                                    <div class="account-have text-center">
                                        Do not have an account? <a href="javascript::" onclick="toggoleForm('registration')">Sign up</a>
                                    </div>
                                </form>
                            </div>
                   

                            <div class="user-dashboard-content w-100 forgot-password-form hidden">
                                <div class="content-title-box">
                                    <div class="title">Forgot password</div>
                                    <div class="subtitle">Provide your email address to get password.</div>
                                </div>
                                <form action="" method="post">
                                    <div class="content-box">
                                        <div class="basic-group">
                                            <div class="mb-3">
                                                <label class="form-label" for="forgot-email"><span class="input-field-icon"><i class="fas fa-envelope"></i></span> Email:</label>
                                                <input type="email" class="form-control" name="email" id="forgot-email" placeholder="Email" value="" required="">
                                                <small class="form-text text-muted">Provide your email address to get password.</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-update-box">
                                        <button type="submit" class="btn">Reset password</button>
                                    </div>
                                    <div class="forgot-pass text-center">
                                        Want to go back? <a href="javascript::" onclick="toggoleForm('login')">Login</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
