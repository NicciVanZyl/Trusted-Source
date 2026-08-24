<?php
function renderSessionToast()
{
    if (isset($_SESSION['uplaodErrors']) && !empty($_SESSION['uplaodErrors'])) {
        $errors = $_SESSION['uplaodErrors'];
        unset($_SESSION['uplaodErrors']); //reset the session storage variable 
?>
        <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
            <div id="sessionErrorToast" class="toast align-items-center" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <strong>Error:</strong>
                        <ul class="mb-0 ps-3" style="list-style: none;">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toastEl = document.getElementById('sessionErrorToast');
                if (toastEl) {
                    const toast = new bootstrap.Toast(toastEl, {
                        delay: 5000
                    });
                    toast.show();
                }
            });
        </script>
<?php
    }
}
?>