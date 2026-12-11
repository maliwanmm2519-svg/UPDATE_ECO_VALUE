<?php include("config.php");


if(isset($_POST['add'])){
    $id =  $_POST['add'];
    $point = $_POST['point'];

    $sql = "SELECT * FROM user WHERE id = ?";
    $res = $conn->prepare($sql);
    $row = $res->fetch();

    $new_point = $row['point'] + $point;
    $sql = "UPDATE user SET point = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$point,$id]);

    echo "<script>
           alert('เพิ่มแต้มสำเร็จ');
           window.location='manage_point.php';
           </script>";
           exit();
}
if(isset($_POST['deduct'])){
    $id = $_POST['deduct'];
    $point = $_POST['point'];

    if($row['point'] >= $point){    
    $sql = "SELECT * FROM user WHERE id = ?";
    $res = $conn->prepare($sql);
    $row = $res->fetch();

    $new_point = $row['point'] - $point;
    $sql = "UPDATE user SET point = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$point,$id]);

    echo "<script>
           alert('หักแต้มสำเร็จ!!');
           window.location='manage_point.php';
           </script>";
           exit();
    }else{
        echo "<script>
           alert('หักแต้มไม่สำเร็จ!! แต้มที่มีในปัจจุบันไม่พอให้หัก');
           window.location='manage_point.php';
           </script>";
           exit();
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid p-4">
        <div class="card shadow rounded-4 p-4">
            <h2>แต้มสมาชิก</h2>
            <hr>

           <table class="table table-hovet text-center">
            <thread>
                <tr>
                    <th>ID</th>
                    <th>ผู้ใช้</th>
                    <th>ชื่อผู้ใช้</th>
                    <th>เบอร์โทร</th>
                    <th>แต้ม</th>
                    <th>จัดการ</th>
                </tr>
            </thread>
            <?php 
            $sql = "SELECT * FROM user";
            $res = $conn->query($sql);
            while($row = $res->fetch()) : ?>
            
                 <tr>
                    <td><?php echo $row['id'];?></td>
                    <td><?php echo $row['username'];?></td>
                    <td><?php echo $row['fullname'];?></td>
                    <td><?php echo $row['phone'];?></td>
                    <td><?php echo $row['point'];?></td>
                    <td>
                        <form method="POST">
                            <input type="number" name="point">
                            <button type="submit" name="add" value="<?php echo $row['id'];?>" class="btn-outline theme-success">เพิ่ม</button>
                            <button type="submit" name="deduct" value="<?php echo $row['id'];?>" class="btn-outline theme-danger">หัก</button>
                        </form>
                    </td>
                 </tr>
                 <?php endwhile;?>
           </table> 
            <hr>
        </div>
    </div>
    
</body>
</html>