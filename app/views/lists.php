<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Orange Cloud 7</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto&display=swap">
    <link rel="stylesheet" href="<?= _WEB_HOST_ASSET ?>/css/style.css?v=<?= @filemtime(__DIR__ . '/../../public/assets/css/style.css') ?>">
</head>

<body>
    <h1 style="text-align: center">ORDER LIST</h1>

    <!-- Flash message -->
    <?php if (!empty($msg)): ?>
        <div class="flash-msg"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div style="text-align: center; margin: 10px">
        <a href="<?= _WEB_HOST_ROOT ?>/step/add">
            <button>Add</button>
        </a>
    </div>

    <table class="table">
        <thead style="background-color: var(--primary-color); color: #fff;">
            <tr>
                <th width="5%">STT</th>
                <th>Product name</th>
                <th>First name</th>
                <th>Last name</th>
                <th width="25%">Sửa</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($item['product_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['first_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['last_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="<?= _WEB_HOST_ROOT ?>/step/edit/<?= $item['id'] ?>">Sửa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">
                        <div>Không có yêu cầu nào</div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php layout('footer'); ?>
    <script src="<?= _WEB_HOST_ASSET ?>/js/custom.js?v=<?= @filemtime(__DIR__ . '/../../public/assets/js/custom.js') ?>"></script>
</body>

</html>
