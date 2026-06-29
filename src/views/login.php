<section class="w-full max-w-[474px] p-6 mx-auto">
    <div class="flex flex-col items-center text-center mb-8">
        <h1 class="text-4xl font-extrabold text-white mb-2">KOMP JAYA.</h1>
        <p class="text-brand-mute">Belum punya akun? <a href="/auth/register" class="text-primary hover:underline font-semibold">daftar</a>.</p>
    </div>

    <form action="/auth/login" method="post" class="bg-brand-secondary p-8 rounded-xl border border-white/10 shadow-2xl flex flex-col gap-5">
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

        <div class="flex flex-col gap-2">
            <label for="email" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">email</label>
            <input type="text" id="email" name="email" required class="bg-brand-input text-white rounded-lg p-3 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none">
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="text-sm font-semibold tracking-wide text-brand-mute uppercase">password</label>
            <input type="password" id="password" name="password" required class="bg-brand-input text-white rounded-lg p-3 border-none focus:ring-2 focus:ring-primary w-full text-base focus:outline-none">
        </div>

        <button type="submit" class="bg-primary hover:bg-primary-dark disabled:opacity-50 text-white rounded-lg py-3 font-semibold transition-all mt-4 w-full">Login</button>
    </form>
</section>