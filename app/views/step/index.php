<div style="margin: 10px">
    <a href="<?= _WEB_HOST_ROOT ?>/step/lists">
        <button>Back</button>
    </a>
</div>
<?php

layout('header', [
    'action' => $action ?? 'add',
    'id' => $id ?? null,
]);

if (!empty($msg)) {
    echo '<div class="flash-msg" style="margin:12px auto;max-width:970px;text-align:center;">'
        . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8')
        . '</div>';
}

if (!empty($viewFile)) {
    require __DIR__ . '/' . str_replace('step/', '', $viewFile) . '.php';
}

layout('footer');
