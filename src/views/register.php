<section class="w-full max-w-[674px] p-6 my-8 mx-auto">
    <div class="flex flex-col items-center text-center mb-8">
        <h1 class="text-4xl font-extrabold text-white mb-2">KOMP JAYA.</h1>
        <p class="text-brand-mute">Sudah punya akun? <a href="/auth/login" class="text-primary hover:underline font-semibold">masuk</a>.</p>
    </div>

    <form action="/auth/register" method="post" class="login bg-brand-secondary p-8 rounded-xl border border-white/10 shadow-2xl flex flex-col gap-4">

        <?php $error = Session::getFlash('error');
        if ($error): ?>
            <div class="bg-red-600/20 p-2 rounded-lg border border-red-600"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php $success = Session::getFlash('success');
        if ($success): ?>
            <div class="bg-primary/20 p-2 rounded-lg border border-primary"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <input
            type="hidden"
            name="_from"
            value="<?= $_GET['from'] ?? '' ?>">
        <div class="flex flex-col gap-1.5 w-full">
            <label for="name" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">Nama <span class="text-red-600">*</span></label>
            <input placeholder="budi jaya" class="bg-brand-input text-white rounded-lg p-2.5 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" type="text" id="name" name="name" required>
        </div>
        <div class="flex gap-4">
            <div class="flex flex-col gap-1.5 w-full">
                <label for="email" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">Email <span class="text-red-600">*</span></label>
                <input placeholder="budi@gmail.com" class="bg-brand-input text-white rounded-lg p-2.5 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" type="email" id="email" name="email" required>
            </div>
            <div class="flex flex-col gap-1.5 w-full">
                <label for="phone" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">No Telepon <span class="text-red-600">*</span></label>
                <input placeholder="62xxxxxxxx" class="bg-brand-input text-white rounded-lg p-2.5 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" type="text" id="phone" name="phone" required>
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label for="address" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Alamat Lengkap <span class="text-red-600">*</span></label>
            <textarea name='address' id="address" name="address" placeholder="isi alamatkamu disini.." required class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none h-24 resize-none"></textarea>
        </div>

        <div class="flex flex-col gap-1.5 w-full">
            <label for="password" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">password <span class="text-red-600">*</span></label>
            <input class="bg-brand-input text-white rounded-lg p-2.5 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" type="password" id="password" name="password" required>
        </div>
        <div class="flex flex-col gap-1.5 w-full">
            <label for="confirm-password" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">konfirmasi password <span class="text-red-600">*</span></label>
            <input class="bg-brand-input text-white rounded-lg p-2.5 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" type="password" id="confirm-password" name="confirm-password" required>
        </div>

        <p class="text-rose-500 text-sm font-semibold form-error min-h-[1.25rem] mt-2"></p>
        <button type="submit" class="bg-primary hover:bg-primary-dark disabled:opacity-50 text-white rounded-lg py-3 font-semibold transition-all w-full" disabled>daftar</button>
    </form>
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
        if (document.querySelector('#address').value.length >= 100) {
            throw Error('Nama harus kurang dari 100 huruf');
        }

        // check Phone number
        const phone_number = document.querySelector('input#phone').value;
        if (!(/^(62)[0-9]{8,13}$/).test(phone_number)) {
            throw Error('Nomor harus diwali dengan 62, dan harus hanya berupa angka');
        }

        if (document.querySelector('input#password').value !== document.querySelector('input#confirm-password').value) {
            throw Error('Password tidak sama')
        }
    }
    document.querySelectorAll('input[required]').forEach((el) => {
        el.addEventListener('input', () => {
            const error_el = document.querySelector('.form-error');
            const submit_btn = document.querySelector('.login button');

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