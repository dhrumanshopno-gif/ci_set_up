<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a3a5c 0%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .auth-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 36px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .auth-card h2 {
            font-size: 26px;
            font-weight: 700;
            color: #1a3a5c;
            margin-bottom: 6px;
        }

        .auth-card p.sub {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #374151;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            border: 1.5px solid #d1d5db;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }

        .btn-auth {
            background: linear-gradient(135deg, #1a3a5c, #2563eb);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-size: 15px;
            font-weight: 600;
            width: 100%;
            transition: opacity 0.2s;
        }

        .btn-auth:hover { opacity: 0.9; color: #fff; }

        .auth-link {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6b7280;
        }

        .auth-link a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .divider {
            border-top: 1px solid #e5e7eb;
            margin: 24px 0;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <h2>Welcome Back 👋</h2>
    <p class="sub">Login to your account</p>

    <div class="mb-3">
        <label class="form-label">Email Address <span class="text-danger">*</span></label>
        <input type="email" id="email" class="form-control" placeholder="you@example.com"/>
        <div class="text-danger small mt-1" id="email_error"></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Password <span class="text-danger">*</span></label>
        <input type="password" id="password" class="form-control" placeholder="Enter password"/>
        <div class="text-danger small mt-1" id="password_error"></div>
    </div>

    <div class="divider"></div>

    <button class="btn btn-auth" id="loginBtn" onclick="doLogin()">Login</button>

    <div class="auth-link">
        Don't have an account? <a href="<?php echo base_url('auth/register'); ?>">Register here</a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function clearErrors() {
        $('#email').removeClass('is-invalid');
        $('#password').removeClass('is-invalid');
        $('#email_error').text('');
        $('#password_error').text('');
    }

    function doLogin() {
        clearErrors();

        $('#loginBtn').prop('disabled', true).text('Logging in...');

        $.ajax({
            url: '<?php echo base_url("auth/login_post"); ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                email   : $('#email').val().trim(),
                password: $('#password').val(),
            },
            success: function(res) {
                if (res.status === 'error') {
                    if (res.errors.email) {
                        $('#email').addClass('is-invalid');
                        $('#email_error').text(res.errors.email);
                    }
                    if (res.errors.password) {
                        $('#password').addClass('is-invalid');
                        $('#password_error').text(res.errors.password);
                    }
                    $('#loginBtn').prop('disabled', false).text('Login');
                } else {
                    window.location.href = res.redirect;
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                $('#loginBtn').prop('disabled', false).text('Login');
            }
        });
    }

    // ✅ Enter key support
    $(document).on('keypress', function(e) {
        if (e.which === 13) doLogin();
    });
</script>
</body>
</html>