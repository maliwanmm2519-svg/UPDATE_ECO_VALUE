<?php include("config.php");


if(isset($_POST['add'])){
    $id =  $_POST['add'];
    $weight = $_POST['weight'];
    
    $sql = "SELECT * FROM material WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch();

    $new_weight = $row['weight'] + $weight;
    $sql = "UPDATE material SET weight = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$new_weight,$id]);
    
    $sql = "INSERT INTO material_log (material_name, username, action, weight) VALUES(?, ?, ?, ?)";    
    $res = $conn->prepare($sql);
    $res->execute([$row['material_name'], 'admin', 'add', $weight]);
    echo "<script>
           alert('เพิ่มจำนวณสำเร็จ');
           window.location='add_weight.php';
           </script>";
           exit();
}
if(isset($_POST['deduct'])){
    $id = $_POST['deduct'];
    $weight = $_POST['weight'];

    $sql = "SELECT * FROM material WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
    $row = $res->fetch();
    
    if($row['weight'] >= $weight){
    $new_weight = $row['weight'] - $weight;
    $sql = "UPDATE material SET weight = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$new_weight,$id]);

    $sql = "INSERT INTO material_log (material_name, username, action, weight) VALUES(?, ?, ?, ?)";    
    $res = $conn->prepare($sql);
    $res->execute([$row['material_name'], 'admin', 'deduct', $weight]);    

    echo "<script>
           alert('หักแต้มสำเร็จ!!');
           window.location='add_weight.php';
           </script>";
           exit();
    }else{
        echo "<script>
           alert('หักแต้มไม่สำเร็จ!! แต้มที่มีในปัจจุบันไม่พอให้หัก');
           window.location='add_weight.php';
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
                    <th>ประเภท</th>
                    <th>น้ำหนัก</th>
                    <th>จัดการ</th>
                </tr>
            </thread>
            <?php 
            $sql = "SELECT * FROM material";
            $res = $conn->query($sql);
            while($row = $res->fetch()) : ?>
            
                 <tr>
                    <td><?php echo $row['id'];?></td>
                    <td><?php echo $row['material_name'];?></td>
                    <td><?php echo $row['weight'];?></td>

                    <td>
                        <form method="POST">
                            <input type="number" name="weight" step="0.01">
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