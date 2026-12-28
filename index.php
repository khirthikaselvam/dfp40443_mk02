<?php

// Load application settings
require_once __DIR__ . '/config.php';

// Load reusable functions
require_once __DIR__ . '/functions.php';

// Get workshop data
$workshops = getWorkshops();

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= APP_NAME ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

<main class="container py-4">

    <h1 class="h3">
        <?= APP_NAME ?>
        (Versi <?= APP_VERSION ?>)
    </h1>

    <div class="table-responsive">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Kod</th>
                    <th>Nama Bengkel</th>
                    <th>Jam</th>
                    <th>Yuran</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($workshops as $w): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($w['code']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($w['title']) ?>
                        </td>

                        <td>
                            <?= $w['hours'] ?>
                        </td>

                        <td>
                            <?= formatRinggit($w['fee']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>