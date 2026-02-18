<div class="h-full flex justify-center items-center flex-col">
    <h1 class="text-3xl font-bold mb-2">Register</h1>
    <form class="flex flex-col items-center" action="/register" method="post">
        <!-- CSRF-Token -->
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
            <div class="username">
                <label for="username" class="label">Username</label><br>
                <input class="input" type="text" name="username" id="usernameInput" required autocomplete="off" autofocus>
            </div>
            <div class="email">
                <label for="email" class="label">E-Mail</label><br>
                <input class="input validator" type="email" name="email" id="emailInput" required autocomplete="off">
            </div>
            <div class="password">
                <label for="password" class="label">Password</label><br>
                <input class="input" type="password" name="password" id="passwordInput" required>
            </div>
            <div class="password-validation">
                <label for="password-confirm" class="label">re-enter Password</label><br>
                <input class="input" type="password" name="password-confirm" id="password-validation-field" required>
            </div>
            <p id="error"><?php echo $status?></p>
            <input class="btn btn-neutral mt-4" type="submit" value="Register" id="submitBtn">
        </fieldset>
    </form>
</div>
