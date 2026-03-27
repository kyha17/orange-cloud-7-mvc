<?php
$action = $action ?? 'add';
$id = $id ?? null;

function stepUrl($step, $action, $id)
{
    if ($action === 'edit' && $id) {
        return _WEB_HOST_ROOT . '/step/edit/' . (int) $id . '/' . (int) $step;
    }

    return _WEB_HOST_ROOT . '/step/add/' . (int) $step;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Cloud 7</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto&display=swap">
    <link rel="stylesheet" href="<?= _WEB_HOST_ASSET ?>/css/style.css?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?>">
</head>
<body>
<header id="header">
    <div class="header">
        <h1 class="font-normal">Orange Cloud 7</h1>
    </div>

    <div class="progress-container">
        <div class="progress-bar"></div>
        <div class="progress-line" id="progress-line"></div>

        <div class="step-container">
            <div class="step">
                <a href="<?php echo stepUrl(1, $action, $id); ?>" class="step-num">1</a>
                <div class="step-text">申込入力</div>
            </div>

            <div class="step">
                <a href="<?php echo stepUrl(2, $action, $id); ?>" class="step-num">2</a>
                <div class="step-text">申込内容確認</div>
            </div>

            <div class="step">
                <a href="<?php echo stepUrl(3, $action, $id); ?>" class="step-num">3</a>
                <div class="step-text">申込完了</div>
            </div>
        </div>
    </div>
</header>
