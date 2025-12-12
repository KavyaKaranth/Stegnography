<?php
session_start();
require_once 'config/connection.php';
date_default_timezone_set('Asia/Kolkata');

// Fetch login counts for each user
$sql = "SELECT email, login_count FROM users";
$result = mysqli_query($conn, $sql);
$loginCounts = array();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $loginCounts[$row['email']] = $row['login_count'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<title>counts</title>
   <?php  require_once 'include/meta.php'; ?>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <?php  require_once 'include/header.php'; ?>


    <!-- Hero Start -->
    <div class="container-fluid pt-5 bg-primary hero-header">
        <div class="container pt-5">
            <div class="row g-5 pt-5">
                <div class="col-lg-6 align-self-center text-center text-lg-start mb-lg-5">
                    <h1 class="display-4 text-white mb-4 animated slideInRight">Login Counts</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center justify-content-lg-start mb-0">
                            <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Login Counts</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 align-self-end text-center text-lg-end">
                    <img class="img-fluid" src="img/hero-img.png" alt="" style="max-height: 300px;">
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Table to display login counts -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="mb-4 text-center">Login Counts</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Sl. No</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Login Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $serialNumber = 1; // Initialize serial number
                                foreach ($loginCounts as $email => $count):
                                ?>
                                <tr>
                                    <td><?php echo $serialNumber++; ?></td>
                                    <td><?php echo $email; ?></td>
                                    <td><?php echo $count; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <?php  require_once 'include/footer.php'; ?>
</body>

</html>
</html>
