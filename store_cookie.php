<?php
// Set a cookie that expires in 1 hour
setcookie("username", "Aarju Mikrani", time() + 3600, "/");  // "/" makes it available across the site

echo "Cookie 'username' has been set.";
?>