<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"> <!-- Define the character set used -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Define keywords for search engines -->
        <meta name="description" content="Website untuk mengetahui pola belanja pada minimarket berdasarkan data yang diinput"> <!-- Define a description of your web page -->
        <!-- <meta name="author" content="" /> -->
        <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge" /> -->
        <title><?=esc($title) ?></title>
        <!-- <link rel="icon" type="image/png" href="img/icons/favicon.ico" /> -->
        <link rel="stylesheet" href="<?=base_url('css/main.css') ?>">
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <link rel="stylesheet" href="<?= base_url('vendor/font-awesome/css/all.min.css') ?>">
        <link rel="stylesheet" href="<?= base_url('vendor/datatables/media/css/dataTables.bootstrap4.min.css') ?>">
    </head>
    <body id="page-top">
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999; padding-right: 0 !important; right: 0 !important;">
            <div id="welcomeToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-check-circle me-2"></i>
                            <?= session()->getFlashdata('welcome') ?>
                        <div class="spinner-border spinner-border-sm text-white ms-2" role="status"></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <div id="wrapper">
            <!-- Sidebar -->
            <ul class="navbar-nav bg-dark sidebar sidebar-dark accordion" id="accordionSidebar">
                <?= $this->include('components/sidebar') ?>
            </ul>
            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">
                    <!-- Topbar -->
                    <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow" style="background-color: #16A085;">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </nav>
                    <!-- Konten Utama -->
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const alertModal = document.getElementById('alertModal');
                if (alertModal) {
                    const modal = new bootstrap.Modal(alertModal);
                    modal.show();
                }
            });
        </script>
        
        <!-- Bootstrap core JavaScript-->
        <script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
        <script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

        <!-- Core plugin JavaScript-->
        <script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

        <!-- Custom scripts for all pages-->
        <script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>
        <script src="<?= base_url('vendor/datatables/media/js/jquery.dataTables.min.js') ?>"></script>
        <script src="<?= base_url('vendor/datatables/media/js/dataTables.bootstrap4.min.js') ?>"></script>
        <script src="<?= base_url('js/demo/datatables-demo.js') ?>"></script>
        
        <!-- Page level plugins -->
        <script src="<?= base_url('vendor/chart.js/Chart.min.js') ?>"></script>

        <!-- Page level custom scripts -->
        <script src="<?= base_url('js/demo/chart-area-demo.js') ?>"></script>
        <script src="<?= base_url('js/demo/chart-pie-demo.js') ?>"></script>
    </body>
</html>