<?php $title = "All Skills"; ?>
<?php include("includes/header.inc"); ?>
<?php include("includes/nav.inc"); ?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>All Skills</h1>
                <!-- 2-column layout. Left - banner image, Right - table -->
                <div class="row align-items-start g-4">
                    <div class="col-12 col-md-3">
                        <img src="assets/images/skills_banner.png" alt="Skills Banner" class="img-fluid">
                    </div>
                    <div class="col-12 col-md-9">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Level</th>
                                    <th scope="col">Rate ($/hr)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Beginner Guitar Lessons</td>
                                    <td>Music</td>
                                    <td>Beginner</td>
                                    <td>30.00</td>
                                </tr>
                                <tr>
                                    <td>Intermediate Fingerstyle</td>
                                    <td>Music</td>
                                    <td>Intermediate</td>
                                    <td>45.00</td>
                                </tr>
                                <tr>
                                    <td>Artisan Bread Baking</td>
                                    <td>Cooking</td>
                                    <td>Beginner</td>
                                    <td>25.00</td>
                                </tr>
                                <tr>
                                    <td>French Pastry Making</td>
                                    <td>Cooking</td>
                                    <td>Expert</td>
                                    <td>50.00</td>
                                </tr>
                                <tr>
                                    <td>Watercolor Basics</td>
                                    <td>Art</td>
                                    <td>Beginner</td>
                                    <td>20.00</td>
                                </tr>
                                <tr>
                                    <td>Digital Illustration with Procreate</td>
                                    <td>Art</td>
                                    <td>Intermediate</td>
                                    <td>40.00</td>
                                </tr>
                                <tr>
                                    <td>Morning Vinyasa Flow</td>
                                    <td>Wellness</td>
                                    <td>Intermediate</td>
                                    <td>35.00</td>
                                </tr>
                                <tr>
                                    <td>Intro to PHP &amp; MySQL</td>
                                    <td>Programming</td>
                                    <td>Expert</td>
                                    <td>55.00</td>
                                </tr>


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include("includes/footer.inc"); ?>