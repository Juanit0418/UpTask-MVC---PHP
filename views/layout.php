<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UpTask <?php echo $titulo_cabeza ?? ""; ?></title>
    <link rel="icon" type="image/png" href="/build/img/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/build/img/favicon.svg" />
    <link rel="shortcut icon" href="/build/img/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/build/img/apple-touch-icon.png" />
    <link rel="manifest" href="/build/img/site.webmanifest" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Open+Sans&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="/build/css/app.css">
</head>
<body>

    <?php echo $contenido; ?>
    <?php echo $script ?? ''; ?>
</body>
</html>