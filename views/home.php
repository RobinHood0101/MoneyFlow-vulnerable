<!DOCTYPE html>
<html lang="en" data-theme="business">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="robin">
    <title>MoneyFlow | Home</title>
    <link rel="stylesheet" href="/css/output.css">
</head>
<body class="bg-slate-800 h-screen text-white">
<?php include base_path("views/partials/nav.php"); ?>
<header>
    <div class="hero bg-base-200 min-h-screen">
        <div class="hero-content text-center">
            <div class="max-w-md">
                <h1 class="text-5xl font-bold">Welcome <?php echo htmlspecialchars(string: $_SESSION['username'] ?? 'Guest') . " on Moneyflow!"; ?></h1>
                <p class="py-6">
                    MoneyFlow is a platform where you can track your income and expenses.
                </p>
                <a class="btn btn-primary" href="/register">Get Started</a>
            </div>
        </div>
    </div>
</header>
<?php include base_path("views/partials/footer.php"); ?>
</body>
</html>
