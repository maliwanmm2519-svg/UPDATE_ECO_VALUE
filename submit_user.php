<?php include("config.php");

if(isset($_GET['approve'])){
    $id = $_GET['approve'];

    $sql = "SELECT * FROM submit_user WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch();

    $sql = "INSERT INTO user (username, password, fullname, phone, email) VALUES (?, ?, ?, ?, ?)";
    $res = $conn->prepare($sql);
    $res->execute([$row['username'],$row['password'],$row['fullname'],$row['phone'],$row['email']]);

    $sql = "DELETE FROM submit_user WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);

    echo "<script>
           alert('เพิ่มสมาชิกเข้าสู่ระบบแล้ว');
           window.location='submit_user.php;
           </script>";
           exit();
}
if(isset($_GET['reject'])){
    $id = $_GET['reject'];

    $sql = "DELETE FROM submit_user WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    echo "<script>
           alert('ปฎิเสธเสธสมาชิกสำเร็จ');
           window.location='submit_user.php;
           </script>";
           exit();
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
            <h2>คำขอสมัครสมาชิก</h2>
            <hr>
               <table class="table table-hover text-center">
                <thread>
                    <tr>
                        <th>ID</th>
                        <th>USERNAME</th>
                        <th>PASSWORD</th>
                        <th>FULLNAME</th>
                        <th>PHONE</th>
                        <th>EMAIL</th>
                        <th>MANAGE</th>
                    </tr>
                </thread>
                <?php 
                 $sql = "SELECT * FROM submit_user";
                 $res = $conn->query($sql);
                 while($row = $res->fetch()) :?>
                      
                    <tr>
                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['username'];?></td>
                        <td><?php echo $row['password'];?></td>
                        <td><?php echo $row['fullname'];?></td>
                        <td><?php echo $row['phone'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td>
                            <a href="submit_user.php?approve=<?php echo $row['id'];?>" class="btn-outline theme-success" onclick="return confirm('คุณต้องการอณมัติสมา่ชิกคนนี้ใช่หรือไม่');">อณุมัติ</a>
                            <a href="submit_user.php?reject=<?php echo $row['id'];?>" class="btn-outline theme-danger" onclick="return confirm('คุณต้องการปฎิเสธสมา่ชิกคนนี้ใช่หรือไม่');">ปฎิเสธ</a>

                        </td>
                    </tr>
                    <?php endwhile; ?>
               </table>

    
            <hr>
        </div>
    </div>
    
</body>
</html>