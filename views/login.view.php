<div class="h-full flex justify-center items-center flex-col">
    <h1 class="text-3xl font-bold mb-2">Login</h1>
    <form class="flex flex-col items-center" action="/login" method="post">
        <!-- CSRF-Token -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
<!--            <legend class="fieldset-legend">Login</legend>-->

            <label for="usernameInput" class="label">Username</label>
            <input class="input"
                   type="text" name="username" id="usernameInput" placeholder="username"
                   value="<?= $_POST['username'] ?? '' ?>"
                   minlength="5"
                   maxlength="20"
                   required autofocus><br>

            <label for="passwordInput" class="label">Password</label>
            <input class="input"
                   type="password"
                   name="password"
                   id="passwordInput"
                   placeholder="password"
                   minlength="8"
                   maxlength="40"
                   required><br>

            <input class="btn btn-neutral mt-4" type="submit" value="Login">
        </fieldset>
    </form>
    <?php foreach($errors as $error) : ?>
        <p><?= $error ?></p>
    <?php endforeach ?>
</div>
