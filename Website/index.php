<?php
// Steven Vernikov | 3/4/25 | It-202-002 | Phase 1 | syv4@njit.edu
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
    <link rel="icon" type="image/png" href="images/logo.png">
</head>
<body>
   <!-- Header Section -->
   <header>
       <?php include('header.inc.php'); ?>
   </header>
   <!-- Navigation Section -->
   <nav>
       <?php include('nav.inc.php'); ?>
   </nav>
   <!-- Main Content Section -->
   <section id="container">
       <main>
           <?php
           if (isset($_REQUEST['content'])) {
                include($_REQUEST['content'] . ".inc.php");
           } else {
               include("main.inc.php");
           }
           ?>
       </main>
   </section>
   <!-- Footer Section -->
   <footer>
       <?php include('footer.inc.php'); ?>
   </footer>
</body>
</html>
