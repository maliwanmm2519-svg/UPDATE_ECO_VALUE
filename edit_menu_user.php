<?php include("config.php");

$id = $_GET['id'];

if(isset($_POST['submit'])){
    $menu_name = $_POST['menu_name'];
    $menu_link = $_POST['menu_link'];
    $menu_status = $_POST['menu_status'];
    
    
    $sql = "UPDATE menu_user SET menu_name = ?, menu_link = ?, menu_status = ? WHERE menu_id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$menu_name,$menu_link,$menu_status,$id]);

    echo "<script>
       alert('แก้ไขเมนูสำเร็จ!');
       window.location='manage_menu_user.php';
       </script>";
       exit();
}
$sql = "SELECT * FROM menu_user WHERE menu_id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$row = $res->fetch();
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
        <div class="card shadow bg-white rounded-4 p-4">

            <h2>จัดการเมนู</h2>
               <hr>
               <form method="POST">

                   <div class="mb-3">
                     <label>ชื่อเมนู</label>
                     <input type="text" name="menu_name" class="form-control" value="<?php echo $row['menu_name'];?>" required>
                   </div>
                
                   <div class="mb-3">
                     <label>ที่อยู่เมนู</label>
                     <input type="text" name="menu_link" class="form-control"  value="<?php echo $row['menu_link'];?>"required>
                   </div>
                   
                   <div class="mb-3">
                     <label>สถานะ</label>
                     <select name="menu_status" class="form-control">
                       <option value="on" <?php if($row ['menu_status'] == 'on') echo 'selected'?>>ON</option>
                       <option value="off" <?php if($row ['menu_status'] == 'off') echo 'selected'?>>OFF</option>
                     </select>
                   </div>

                   <button type="submit" name="submit" class="btn-solid theme-primary">แก้ไข</button>
                   <button type="reset" name="reset" class="btn-solid theme-danger">ล้าง</button>
                   <a href="manage_menu_user.php" class="btn-solid theme-warning">ย้อนกลับ</a>
                
               </form>
            <hr>
        </div>
    </div>

    
</body>
</html>