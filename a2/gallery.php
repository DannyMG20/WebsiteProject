<?php $title = "Gallery"; ?>
<?php include("includes/header.inc"); ?>
<?php include("includes/nav.inc"); ?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Skill Gallery</h1>
                <div id="galleryGrid" class="row g-4 mb-5"></div>
                <!-- Modal for image preview -->
                <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true" role="dialog" aria-label="Image Preview">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body p-3">
                                <img id="modalImage" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGMAAQAABQABDQottAAAAABJRU5ErkJggg==" class="img-fluid d-block mx-auto" alt="Selected Skill">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php include("includes/footer.inc"); ?>