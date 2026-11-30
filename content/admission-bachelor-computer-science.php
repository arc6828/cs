<?php
// 301 Permanent Redirect to primary admission page
header("HTTP/1.1 301 Moved Permanently");
header("Location: ../admission.php");
exit();
