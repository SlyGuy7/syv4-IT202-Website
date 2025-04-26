<?php
// Steven Vernikov | 3/4/25 | It-202-002 | Phase 1 | syv4@njit.edu
ob_start();
session_start();
include('database.php');
include('culinaryknifeproduct.php');
include('culinaryknifecategory.php');
?>
<!DOCTYPE html>
<html>

<head>
    <title>Culinary Knives</title>
    <link rel="stylesheet" type="text/css" href="ih_styles.css">
    <script src="realtime.js"></script>
    <link rel="icon" type="image/png" href="images/logo.png">
</head>

<body>
    <!-- Header Section -->
    <header>
        <?php include('header.inc.php'); ?>
    </header>
    <!-- Main Content Section -->
    <section style="height: 375px;">
        <nav style="float: left; height: 100%;" min-width: 175px; width: auto;>
            <?php include("nav.inc.php"); ?>
        </nav>
        <main>
            <?php
            if (isset($_REQUEST['content'])) {
                include($_REQUEST['content'] . ".inc.php");
            } else {
                include("main.inc.php");
            }
            ?>
        </main>
        <aside>
            <?php include("aside.inc.php"); ?>
            <script>
                getRealTime();
                setInterval(getRealTime, 5000);
            </script>
        </aside>
    </section>
    <!-- Footer Section -->
    <footer>
        <?php include('footer.inc.php'); ?>
    </footer>
</body>

</html>
<?php
ob_end_flush();
?>