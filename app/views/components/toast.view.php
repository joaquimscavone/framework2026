<div class="toast-container position-fixed top-0 end-0 p-3">
    <?php foreach ($msgs as $msg): ?>
        <div id="toastPrimary" class="toast toast-<?= $msg['class'] ?>" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="bi bi-<?= $msg['icon'] ?> me-2"></i>
                <strong class="me-auto"><?= $msg['title'] ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"><?= $msg['message'] ?></div>
        </div>
    <?php endforeach ?>
    
</div>