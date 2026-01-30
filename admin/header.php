<?php include "config.php";?>
<!doctype html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title> Floria Admin Site </title>
    
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
</head>
<body>
    <main class="d-flex flex-nowrap bg-light">
        <div class="d-flex flex-column flex-shrink-0 p-3 text-bg-dark" style="width: 280px; min-height: 100vh;">
            <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                <span class="fs-4">Floria Admin</span>
            </a>
            <hr />
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="index.php" class="nav-link active"> Dashboard </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white dropdown-toggle" href="#eventsCollapse" data-bs-toggle="collapse" role="button" aria-expanded="false">
                        Events Management
                    </a>
                    <div class="collapse" id="eventsCollapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-4">
                            <li><a href="show_events.php" class="nav-link text-white">Show Data</a></li>
                            <li><a href="index.php" class="nav-link text-white">Add Data</a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white dropdown-toggle" href="#bookingsCollapse" data-bs-toggle="collapse" role="button">
                        View Bookings
                    </a>
                    <div class="collapse" id="bookingsCollapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 ms-4">
                            <li><a href="view_bookings.php" class="nav-link text-white">Show Bookings</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
            <hr />
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="images/Hammod.jpg" alt="" width="32" height="32" class="rounded-circle me-2" />
                    <strong>Manager</strong>
                </a>
            </div>
        </div>
        <div class="b-example-divider"></div>