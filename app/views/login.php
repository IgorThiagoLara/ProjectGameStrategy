<main class="content ">
    <div class="card p-4 shadow" style="width: 400px;">
        <h1 class="text-center mb-4">Login</h1>

        <form action="#" method="post">
            <?php include(TEMPLATE_PATH . '/messages.php') ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="text" class="form-control" name="password">
            </div>

            <button class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</main>