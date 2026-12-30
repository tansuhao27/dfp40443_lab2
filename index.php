
<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$workshops = getWorkshops();
$total = totalFee($workshops);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= APP_NAME ?></title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>

    <main class="container py-4">

        <h1 class="h3 mb-4">
            <?= APP_NAME ?> (Version <?= APP_VERSION ?>)
        </h1>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>Code</th>
                        <th>Workshop Name</th>
                        <th>Hours</th>
                        <th>Fee</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($workshops as $w): ?>

                        <tr>
                            <td><?= htmlspecialchars($w['code']) ?></td>

                            <td><?= htmlspecialchars($w['title']) ?></td>

                            <td><?= $w['hours'] ?></td>

                            <td><?= formatRinggit($w['fee']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">
                            Total Fee:
                        </th>

                        <th>
                            <?= formatRinggit($total) ?>
                        </th>
                    </tr>
                </tfoot>

            </table>

        </div>

    </main>

</body>
</html>
