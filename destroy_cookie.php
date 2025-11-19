<?php
// Set the cookie with a past expiration time to delete it
setcookie("username", "", time() - 3600, "/");

echo "Cookie 'username' has been destroyed.";
?>