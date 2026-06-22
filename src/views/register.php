<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/style.css">
    <title>Login</title>
</head>

<body>
    <section class="login">

        <div class="w-full flex center flex-col">

            <h1>KOMP JAYA.</h1>
            <p class="muted">Sudah punya akun? <a href="/auth/login" class="link">masuk</a>.</p>
            <br>
            <br>
            <form action="" class="w-full flex flex-col container-card" style="max-width: 474px;">
                <div class="form-group w-full">
                    <label for="name">Nama</label>
                    <input class="form-input" type="text" id="name" name="name" required>
                </div>
                <div class="form-group w-full">
                    <label for="email">Email</label>
                    <input class="form-input" type="mail" id="email" name="email" required>
                </div>
                <div class="form-group w-full">
                    <label for="confirm">No Telepon</label>
                    <input class="form-input" type="text" id="confirm" name="confirm" required>
                </div>
                <div class="form-group w-full">
                    <label for="password">password</label>
                    <input class="form-input" type="password" id="password" name="password" required>
                </div>
                <div class="form-group w-full">
                    <label for="confirm-password">konfirmasi password</label>
                    <input class="form-input" type="password" id="confirm-password" name="confirm-password" required>
                </div>
                <br>
                <br>
                <br>

                <p class="error form-error"></p>
                <button type="submit" class="btn active w-full" disabled>daftar</button>
            </form>
        </div>
    </section>

    <script>
        const valid_check = () => {
            // check name input
            if (document.querySelector('input#name').value.length < 3) {
                throw Error('Nama minimal 3 huruf');
            }
            if (document.querySelector('input#name').value.length >= 100) {
                throw Error('Nama harus kurang dari 100 huruf');
            }

            // check Phone number
            const phone_number = document.querySelector('input#name').value;
            if ((/^(628)[0-9]{8,12}$/.test(phone_number))) {
                throw Error('Nomor tidak valid');
            }

            if (document.querySelector('input#password').value !== document.querySelector('input#confirm-password').value) {
                throw Error('Password tidak sama')
            }
        }
        document.querySelectorAll('input[required]').forEach((el) => {
            el.addEventListener('input', () => {
                const error_el = document.querySelector('.form-error');
                const submit_btn = document.querySelector('button');

                try {
                    valid_check()

                    error_el.innerHTML = ''
                    submit_btn.disabled = false
                } catch (error) {
                    error_el.innerHTML = error
                    submit_btn.disabled = true
                }
            })
        })
    </script>
</body>

</html>