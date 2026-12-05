<?php
session_start();
session_unset();
header("Location: index.php?message=" .urlencode("You have benn logged out"));