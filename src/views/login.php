<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
    <title>Login</title>
</head>

<body>
    <section class="login">

        <div class="w-full flex center flex-col">

            <h1>KOMP JAYA.</h1>
            <p class="muted">Belum punya akun? <a href="/auth/register" class="link">daftar</a>.</p>
            <br>
            <br>
            <form action="" class="w-full" style="max-width: 474px;">
                <div class="form-input">
                    <label for="email">email</label>
                    <input type="text" id="email" name="email" required>
                </div>
                <div class="form-input">
                    <label for="password">password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <br>
                <br>
                <br>

                <button type="submit" class="btn active w-full" disabled>Login</button>
            </form>
        </div>
    </section>
</body>

</html>