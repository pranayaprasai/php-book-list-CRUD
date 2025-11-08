<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Edit book</title>
</head>
<body>
    <div class="container">
        <header class="d-flex justify-content-between my-4">
            <h1>Add New Book</h1>
            <div>
                <a href="index.php" class="btn btn-primary">Back</a>
            </div>
        </header>

        <?php
            if(isset($_GET["id"])){
                $id=$_GET["id"];
                include("connect.php");
                $sql="SELECT * FROM books WHERE id=$id";
                $result=mysqli_query($conn,$sql);
                $row=mysqli_fetch_array($result);

                ?>
             <form action="process.php" method="Post">
            <div class="form-element my-4">
                <input type="text" class="form-control" value="<?php echo $row["title"];?>" name="title" placeholder="Book title:" value="<?php echo $row["title"]?>">
            </div>
            <div class="form-element my-4">
                <input type="text" class="form-control" value="<?php echo $row["author"];?>" name="author" placeholder="Author Name:">
            </div>
            <div class="form-element my-4">
                <select name="type" >
                    <option value="">Select Book Type</option>
                    <option value="Adventure" <?php if($row['type']=="Adventure"){echo "selected";}?>>Adventure</option>
                    <option value="Fantasy" <?php if($row['type']=="Fantasy"){echo "selected";}?> >Fantasy</option>
                    <option value="SciFi" <?php if($row['type']=="SciFi"){echo "selected";}?>>SciFi</option>
                    <option value="Horror" <?php if($row['type']=="Horror"){echo "selected";}?>>Horror</option>
                </select>
            </div>
            <div class="form-element my-4">
                <input type="text" class="form-control" value="<?php echo $row["description"];?>" name="description" placeholder="Book Description">
            </div>
            <input type="hidden" name="id" value="<?php echo $row['id']?>">
            <div class="form-element">
                <input type="submit" class="btn btn-success" name="edit" value="Edit book">
            </div>
        </form>
                <?php
            }
        ?>

       
    </div>
</body>
</html>