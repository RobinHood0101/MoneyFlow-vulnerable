<section class="flex flex-col ">
    <div class="avatar">
        <div class="w-40 rounded-full">
            <img src="/assets/dollar.jpg" alt="profile picture">
        </div>
    </div>
    <p>Username: <?php echo $_SESSION['username']; ?></p>
    <p>Email: <?php echo $_SESSION['email']; ?></p>
    <a href="/profile/edit" class="btn btn-primary">Edit Profile</a>
</section>

<section class="mt-10">
    <h2 class="text-2xl">Add new category</h2>
    <form method="post">
        <?= csrf_field() ?>

        <label class="label" for="nameInput">Name:</label><br>
        <input class="input" type="text" name="name" id="nameInput" placeholder="My category" required><br>
        <input class="btn btn-primary mt-2" type="submit" value="Add">
    </form>
</section>
