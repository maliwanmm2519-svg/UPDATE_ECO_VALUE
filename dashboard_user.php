<?php 
session_start();
if(!isset($_SESSION['id'])){
    header("Location:login_user.php");
    exit();
}
include("config.php");
$id = $_SESSION['id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/simpleGridTemplate.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            background-image: url('image/img (28).jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-repeat: fixed;
            min-height: 100vh;
        }
        .navbar{
            width: 100%;
            height: 10vh;
            text-align: start;
            background: #00000000;
        }
        .brand{
            margin-left: 20px;
            position: start;
            color: #00000000;
        }
        .btn-anim{
            width: 75px;
            transition: transform 0.18s ease;
            background: 0.18s ease;
            box-shadow: 0.18s ease;
            color: #000000;
        }
        .btn-anim:hover{
            transform: translateY(-4px);
            box-shadow: 0 2px 4px #04bd66;
            color: #ffffff;
        }
        .btn-anim:active{
            transform: scale(0.97);
            color: #ffffff;
            box-shadow: #11a36b;
        }
        .container{
            margin-top: 35px;
        }
        .card-shadow{
            margin-right: 12px;
        }
        .card-shadow{
            background: #00000083;
            width: 80%;
            border-radius: 12px;
        }
       
    </style>
</head>
<body>
     <?php
     $sql = "SELECT * FROM user WHERE id='$id'";
     $res = $conn->query($sql);
     while($arr = $res->fetch()){
        ?>
 <div class="container"> 
  <!-- Header -->
  <header class="header">
    <h4 class="logo">GRID</h4>
  </header>
  <!-- Hero Section -->
  <section class="intro">
    <div class="column">
      <h3>JOHN DOE</h3>
      <img src="image/img (1).jpg" alt="" class="profile"> </div>
    <div class="column">
        <div class="card-shadow">
      <p><?php echo $arr['fullname'];?></p>
      <p>henderit in voluptate velit ess</p>
    </div>
    </div>
  </section>
  <!-- Stats Gallery Section -->
  
</div>
<!-- Main Container Ends -->
        
    <?php
     }
     ?>
</body>
</html>