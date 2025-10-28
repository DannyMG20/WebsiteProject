<?php
    //gallery.php
    $page_title = "Gallery";
    require_once 'includes/header.inc';
    require_once 'includes/nav.inc';
    require_once 'includes/db_connect.inc';
    // Fetch latest 8 skills from database
    $sql  = ("SELECT skill_id, created_at, title, description, image_path FROM skills ORDER BY created_at DESC LIMIT 8");
    $stmt = mysqli_prepare($conn, $sql);
    // Execute and fetch results
    $rows = [];
    if ($stmt && mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }
        mysqli_stmt_close($stmt);
    }
?>

<main class="container-fluid d-flex flex-column pb-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-10">
      <h1>Skill Gallery</h1>
      <!-- php loop through database to get images for grid -->
      <div class="row g-4 mb-5 row-cols-2 row-cols-lg-4">
        <?php foreach ($rows as $row):
          $title = htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8');
          $src   = htmlspecialchars($row['image_path'] ?? '', ENT_QUOTES, 'UTF-8');
          $alt   = htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8');
          $id    = (int) ($row['skill_id'] ?? 0);
        ?>
				<div class="col gallery-tile">
          <!-- Image opens modal -->
          <div class="ratio ratio-1x1 rounded-3 overflow-hidden shadow-sm">
				    <img src="<?php echo $src ?>" alt="<?php echo $alt ?>" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" role="button" data-bs-toggle="modal" data-bs-target="#imageModal" data-full="<?php echo $src ?>" data-alt="<?php echo $alt ?>" data-id="<?php echo $id ?>">
				  </div>
				  <!-- Link to details page with skill id as query parameter only on text -->
				  <div class="text-center mt-2">
				    <a href="details.php?id=<?php echo $id ?>" class="text-decoration-none tile-caption"><?php echo $title ?> </a>
				  </div>
				</div>
				<?php endforeach; ?>
      </div>
      <!-- Modal -->
      <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true" role="dialog" aria-label="Image Preview">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-body p-3">
              <a id="modalLink" href="#"></a>
              <img id="modalImage" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" class="img-fluid d-block mx-auto" alt="Selected Skill">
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
<?php require_once 'includes/footer.inc'; ?>
