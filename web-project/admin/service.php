
<?php
session_start();

if (!isset($_SESSION["login"]) || $_SESSION["login"] != true) {
    header("location:../login.php");
    exit();
}

include "../dbconnection.php";
include "page-setup/header.php";
include "page-setup/sidebar.php";
?>

<div class="content">

    <?php include "page-setup/top-header.php"; ?>

    <div class="container-fluid pt-4 px-4">

        <div class="row g-4 justify-content-center">

            <div class="col-sm-12 col-xl-6">

                <?php
                if(isset($_POST['save'])) {

                    $sname = $conn->real_escape_string($_POST['sname']);
                    $sdes = $conn->real_escape_string($_POST['sdes']);
                    $sicon = $conn->real_escape_string($_POST['sicon']);

                    $sstatus = 'active';
                    $sslug = uniqid();

                    $sql = "INSERT INTO cv_service
                    (s_name, s_description, s_icon, s_status, s_slug)
                    VALUES
                    ('$sname','$sdes','$sicon','$sstatus','$sslug')";

                    $result = $conn->query($sql);

                    if($result) {
                        echo '<div class="alert alert-success">
                        Service insert successfully.
                        </div>';
                    } else {
                        echo '<div class="alert alert-danger">
                        Service not inserted.
                        </div>';
                    }
                }
                ?>

                <div class="bg-secondary rounded h-100 p-4">

                    <h6 class="mb-4">Add Service</h6>

                    <form action="" method="post">

                        <div class="mb-3">
                            <label class="form-label">Service Name</label>
                            <input type="text"
                            class="form-control"
                            placeholder="Enter Service Name"
                            name="sname"
                            required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea
                            class="form-control"
                            placeholder="Enter Description"
                            name="sdes"
                            style="height:150px;"
                            required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Icon</label>
                            <input type="text"
                            class="form-control"
                            placeholder="Enter Font Awesome Icon Class"
                            name="sicon"
                            required>
                            <small>Example: fa fa-code</small>
                        </div>

                        <button type="submit"
                        name="save"
                        class="btn btn-primary">
                        Save
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- Service Table Start -->

        <div class="row pt-4 justify-content-center">

            <div class="col-sm-12 col-xl-10">

                <div class="bg-secondary rounded h-100 p-4">

                    <h6 class="mb-4">Service Information</h6>

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Service Name</th>
                                <th>Description</th>
                                <th>Icon</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            $sql = "SELECT * FROM cv_service ORDER BY s_id DESC";
                            $result = $conn->query($sql);

                            if($result) {

                                $sl = 1;

                                while($row = $result->fetch_assoc()) {

                                    echo "
                                    <tr>
                                        <td>".$sl++."</td>
                                        <td>".$row['s_name']."</td>
                                        <td>".$row['s_description']."</td>
                                        <td>".$row['s_icon']."</td>
                                        <td>".$row['s_status']."</td>
                                    </tr>
                                    ";

                                }
                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- Service Table End -->

    </div>

    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>

</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>




