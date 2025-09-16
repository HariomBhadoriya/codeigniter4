

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(120deg, #8EC5FC, #E0C3FC);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-container {
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 12px;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: box-shadow 0.3s ease;
    }

    .login-container:hover {
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.25);
    }

    h2 {
        text-align: center;
        color: #222;
        font-size: 24px;
        margin-bottom: 30px;
    }

    label {
        font-weight: 600;
        color: #444;
        display: block;
        margin-bottom: 6px;
    }

    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        transition: border 0.3s ease;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
        border-color: #6C63FF;
        outline: none;
        box-shadow: 0 0 5px rgba(108, 99, 255, 0.4);
    }

    input[type="submit"] {
        width: 100%;
        padding: 14px;
        background: linear-gradient(to right, #6C63FF, #4E54C8);
        border: none;
        color: white;
        font-weight: bold;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
        background: linear-gradient(to right, #4E54C8, #2B2E4A);
    }

    .error, .success {
        text-align: center;
        font-weight: 500;
        margin-bottom: 20px;
    }

    .error {
        color: #D8000C;
    }

    .success {
        color: #4F8A10;
    }

    .signup-link {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
    }

    .signup-link a {
        color: #6C63FF;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.2s ease;
    }

    .signup-link a:hover {
        color: #4E54C8;
        text-decoration: underline;
    }
</style>


<div class="login-container">
    <h2>Login</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div style="color: green; text-align: center; margin-bottom: 15px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('admin/auth') ?>">
        <?= csrf_field() ?>
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?= set_value('email') ?>" required>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login">
    </form>

    <div class="signup-link">
        <p>Don't have an account? <a href="<?= base_url('admin/register') ?>">Sign up</a></p>
    </div>
</div>

