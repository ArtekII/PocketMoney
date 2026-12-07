<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/../partials/head.php'; ?>

<body>

<div class="container mt-5 text-center" style="max-width:400px;">
    <h3>Login</h3>

    <form action="/login" method="post">
        <input
            type="text"
            name="user"
            id="name"
            class="form-control"
            placeholder="Username"
            required
        >

        <button class="btn btn-primary mt-3 w-100">
            Se connecter
        </button>
    </form>
</div>

</body>
</html>
