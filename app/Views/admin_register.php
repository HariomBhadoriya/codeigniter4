

<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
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
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .register-container {
        background-color: #fff;
        padding: 40px 35px;
        border-radius: 16px;
        max-width: 650px;
        width: 90%;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
        transition: box-shadow 0.3s ease;
    }

    .register-container:hover {
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.25);
    }

    h2 {
        text-align: center;
        color: #222;
        font-size: 26px;
        margin-bottom: 30px;
    }

    label {
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
        display: block;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        transition: border-color 0.3s ease;
    }

    input:focus {
        border-color: #6C63FF;
        outline: none;
        box-shadow: 0 0 5px rgba(108, 99, 255, 0.4);
    }

    button {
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

    button:hover {
        background: linear-gradient(to right, #4E54C8, #2B2E4A);
    }

    .error,
    .success {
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

    .login-link {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
    }

    .login-link a {
        color: #6C63FF;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.2s ease;
    }

    .login-link a:hover {
        color: #4E54C8;
        text-decoration: underline;
    }
</style>

</head>
<body>
    <div class="register-container">
        <h2>Register New Admin</h2>

        <?php if (isset($validation)): ?>
            <div class="error">
                <?= $validation->listErrors() ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/save-admin') ?>" method="post">
            <?= csrf_field() ?>
            <label for="username">Username:</label>
            <input type="text" name="username" value="<?= set_value('username') ?>" required>

            <label for="email">Email:</label>
            <input type="email" name="email" value="<?= set_value('email') ?>" required>

            <label for="password">Password:</label>
            <input type="password" name="password" required>

            <label for="mobile">Mobile:</label>
            <input type="text" name="mobile" value="<?= set_value('mobile') ?>" required>

            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            <p>Already registered? <a href="<?= base_url('admin/login') ?>">Login here</a></p>
        </div>
    </div>
</body>
</html>

