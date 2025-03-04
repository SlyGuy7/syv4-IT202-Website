<?php
// Steven Vernikov | 3/4/25 | It-202-002 | Phase 1 | syv4@njit.edu
session_start();
?>
<!DOCTYPE html>
<html>
<head><title>Culinary Knives</title></head>
<body>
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
</body>
</html>
