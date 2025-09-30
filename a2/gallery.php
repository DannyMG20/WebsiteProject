<?php $title = "Gallery";?>
<?php include("includes/db_connect.inc"); ?>
<?php include("includes/header.inc"); ?>
<?php include("includes/nav.inc"); ?>

<!-- Fetch latest 8 skills from database -->
<?php 
$stmt = $mysqli->prepare("SELECT created_at, title, description, image_path FROM skills ORDER BY created_at DESC LIMIT 8");
$stmt->execute();
$result = $stmt->get_result();
?>

<main class="container-fluid d-flex flex-column pb-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-10">
      <h1>Skill Gallery</h1>

      <!-- php loop through database to get images for grid -->
      <div id="galleryGrid" class="row g-4 mb-5 row-cols-2 row-cols-lg-4">
        <?php while ($row = $result->fetch_assoc()):
          $cardTitle = htmlspecialchars($row['title']);
          $src       = htmlspecialchars($row['image_path']);
          $alt       = htmlspecialchars($row['description']); 
        ?>
          <div class="col">
            <a href="#" class="tile d-block text-decoration-none" data-bs-toggle="modal" data-bs-target="#imageModal" data-full="<?= $src ?>" data-alt="<?= $alt ?>">
              <div class="ratio ratio-1x1 rounded-3 overflow-hidden shadow-sm">
                <img src="<?= $src ?>" alt="<?= $alt ?>" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async">
              </div>
              <div class="tile-caption text-center mt-2"><?= $cardTitle ?></div>
            </a>
          </div>
        <?php endwhile; ?>
      </div>
      <!-- Modal -->
      <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true" role="dialog" aria-label="Image Preview">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-body p-3">
              <img id="modalImage" class="img-fluid d-block mx-auto" alt="Selected Skill">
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
