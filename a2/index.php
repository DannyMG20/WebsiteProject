<?php $title = "Home"; ?>
<?php include("includes/db_connect.inc"); ?>
<?php include("includes/header.inc"); ?>
<?php include("includes/nav.inc"); ?>


<!-- Fetch latest 4 skills from database -->
<?php 
$stmt = $mysqli->prepare("SELECT id, skill_title, image_path, alt_text FROM skills ORDER BY id DESC LIMIT 4");
$stmt->execute();
$result = $stmt->get_result();
?>

    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>SkillSwap</h1>
                <p>Browse the latest skills shared by our community.</p>
                <!-- Carousel -->
                <div id="skills-carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/skills/1.png" class="d-block" alt="Beginner Guitar Lessons">
                            <div class="carousel-caption d-block">
                                <p>Beginner Guitar Lessons</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/2.png" class="d-block" alt="Intermediate Fingerstyle">
                            <div class="carousel-caption d-block">
                                <p>Intermediate Fingerstyle</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/3.png" class="d-block" alt="Artisan Bread Baking">
                            <div class="carousel-caption d-block">
                                <p>Artisan Bread Baking</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/4.png" class="d-block" alt="French Pastry Making">
                            <div class="carousel-caption d-block">
                                <p>French Pastry Making</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/5.png" class="d-block" alt="Watercolor Basics">
                            <div class="carousel-caption d-block">
                                <p>Watercolor Basics</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/6.png" class="d-block"
                                alt="Digital Illustration With Procreate">
                            <div class="carousel-caption d-block">
                                <p>Digital Illustration With Procreate</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/7.png" class="d-block" alt="Morning Vinvasa Flow">
                            <div class="carousel-caption d-block">
                                <p>Morning Vinvasa Flow</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/8.png" class="d-block" alt="Intro to PHP & MySQL">
                            <div class="carousel-caption d-block">
                                <p>Intro to PHP & MySQL</p>
                            </div>
                        </div>
                    </div>
                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#skills-carousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#skills-carousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
                <!-- Skills grid -->
                <div class="skills my-5">
                    <div class="row g-4">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <p class="card-title">Intro to PHP &amp; MySQL</p>
                                    <p class="card-rate">Rate: $55.00/hr</p>
                                    <a href="#" class="btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <p class="card-title">Intermediate Fingerstyle</p>
                                    <p class="card-rate">Rate: $45.00/hr</p>
                                    <a href="#" class="btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <p class="card-title">Artisan Bread Baking</p>
                                    <p class="card-rate">Rate: $25.00/hr</p>
                                    <a href="#" class="btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <p class="card-title">French Pastry Making</p>
                                    <p class="card-rate">Rate: $50.00/hr</p>
                                    <a href="#" class="btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include("includes/footer.inc"); ?>