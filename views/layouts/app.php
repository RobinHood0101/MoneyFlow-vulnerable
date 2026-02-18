<!DOCTYPE html>
<html lang="en" data-theme="business">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyFlow | <?php echo $title ?? 'Welcome'; ?></title>
    <link href="/css/output.css" rel="stylesheet">
</head>
<body class="h-screen overflow-x-hidden">
<?php include base_path("views/partials/nav.php"); ?>


<header class="relative rounded shadow-sm">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold tracking-tight"><?= $header ?></h1>
    </div>
</header>
<div class="min-h-full">
    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <?= $content ?? '' ?>
        </div>
    </main>
</div>

<?php include base_path("views/partials/footer.php"); ?>

<script src="/js/script.js"></script>
<noscript>
    <p>Please enable JavaScript</p>
</noscript>
</body>
</html>
