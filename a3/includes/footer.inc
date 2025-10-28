    <footer>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-10 text-start">
                    <?php echo htmlspecialchars($_SESSION['username'] ?? '') ?>
                </div>
                <div class="col-12 col-md-10 col-lg-10 text-end">
                    &copy;2025 Danial Gibson &mdash;SkillSwap. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <?php
        //close DB connection
        if (isset($conn) && $conn instanceof mysqli) {
            mysqli_close($conn);
        }
    ?>
</body>
</html>