<?php include("config.php");?>
<?php $page = $_GET['page'] ?? '';?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Light Theme</title>
<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
<link href="bootstrap/css/simpleGridTemplate.css" rel="stylesheet" type="text/css">
<style>
     body{
        background: #00000000;
        }
    .gallery{
        background: #00000000;
    }
    .thumbnail{
        margin-left: 55px;
        margin-top: 65px;
    }
</style>
</head>
<body>
<!-- Main Container -->
 <div class="gallery">
    <div class="thumbnail"> <a href="#"><img src="" alt="" width="350" class="cards"/></a>
      <h4>TITLE</h4>
      <p class="tag">HTML, CSS, JS, WordPress</p>
      <p class="text_column"></p>
</div>
</div>
<!-- Main Container Ends -->
</body>
</html>
