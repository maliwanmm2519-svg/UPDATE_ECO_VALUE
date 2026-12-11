<?php include("config.php");


$id = $_GET['id'] ?? '';

if($id == ''){
    $sql = "SELECT * FROM table_menu WHERE menu_status = 'on' ORDER BY menu_id ASC LIMIT 1";
    $res = $conn->query($sql);
}else{
    $sql = "SELECT * FROM table_menu WHERE menu_id = ? AND menu_status = 'on'";
    $res = $conn->prepare($sql);
    $res->execute([$id]);
}
$row = $res->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        .glass{
            background: rgb(250, 248, 248);
            backdrop-filter: blur(20px);
            border: 1px solid rgb(250, 248, 248);
            box-shadow: 0 3px 10px rgb(131, 131, 131);
        }
        .sidebar a:hover,.sidebar a.active{
            background-color: #d3d3d3;
        }
    </style>
</head>
<body class="d-flex flex-column vh-100 w-100 m-0 p-2 overflow-hidden" style="background: linear-gradient(135deg, #f3f3f3, #f7f1f1, #f7efef">

    <header class="glass d-flex justify-content-between align-items-center px-3 flex-shrink-0 rounded-4 mb-3" style="height: 65px;">

        <h2 class="m-0s">ECO VALUE</h2>

        <div class="d-flex align-items-center gap-3">

            <span>ADMIN</span>

            <a href="" class="btn-solid theme-danger">ออกจากระบบ</a>

        </div>

    </header>

    <div class="d-flex flex-grow-1" style="min-height: 0;">

        <aside class="glass sidebar px-3 flex-shrink-0 rounded-4 mb-3" style="width: 230px; overflow-y: auto;">

            <hr>
            <center>
                <h6 class="fw-bold">WORKSPACE</h6>
            </center>
            <hr>

            <?php 
            $sql = "SELECT * FROM table_menu WHERE menu_status = 'on' ORDER BY menu_id ASC";
            $res = $conn->query($sql);
            while($arr = $res->fetch()) : ?>

            <a href="index_admin.php?id=<?php echo $arr['menu_id']?>" 
            class="d-block p-3 text-decoration-none mb-2 rounded-4 <?php echo ($row && $row['menu_id'] == $arr['menu_id']) ? 'active' : '';?>" 
            style="color: #000000;"> 
            <?php echo $arr['menu_name'];?>
            </a>

            <?php endwhile;?>
        </aside>

         <main class="flex-grow-1 bg-light rounded-4 overflow-hidden" style="min-width: 0;">

            <iframe 
            src="<?php echo $row['menu_link']; ?>"
            class="d-block w-100 h-100 border-0">
            </iframe>

        </main>

    </div>

</body>
</html>