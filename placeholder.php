<?php

if (isset($_GET['page'])){
 $page= $_GET['page'];

 if ($page == "home"){
    include("pages/home.php");
 } else if ($page == "blog") {
    include("pages/blog.php");
 }
  else if ($page == "about") {
    include("pages/about.php");
 }
  else if ($page == "contact") {
    include("pages/contact.php");
 }
  else if ($page == "shop") {
    include("pages/shop.php");
 }
  else if ($page == "single-post") {
    include("pages/single-post.php");
 }
  else if ($page == "thank-you") {
    include("pages/thank-you.php");
 }
  else if ($page == "styles") {
    include("page/styles.php");
 }


} else {
     include("page/home.php");
}
?>