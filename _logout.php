
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutmodalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="logoutmodalLabel"><span class="text-danger fs-4">Log out</span> to
                    weDiscuss 
                    <?php
                       if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
                       echo '<em class="text-muted mx-2 fs-4 text-decoration-underline">'.   $_SESSION['user']   .    '</em>';
                    }
                    ?>
               </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="my-0">Your all data will saved untill you delete your Account.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                <a href="_handleLogout.php" type="button" class="btn btn-primary">Yes</a>
            </div>
        </div>
    </div>
</div>
