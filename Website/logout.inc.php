<?php
// Steven Vernikov | 3/4/25 | It-202-002 | Phase 1 | syv4@njit.edu
if (isset($_SESSION['login'])) {
   unset($_SESSION['login']);
}
if (headers_sent()) {
   echo "Click <a href=\"index.php?content=logout\"><strong>here</strong></a> to logout.";
 } else {
   header("Location: index.php");
 }
 ?> 