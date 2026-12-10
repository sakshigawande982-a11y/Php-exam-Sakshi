<?php
include "db.php";

if(isset($_GET["id"])){
    $id=$_GET["id"];

$sql=$conn->prepare("select * from menu");
$sql->bind_param("i",$id);
$sql->execute();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $dish_name=$_POST["dish_name"];
    $category=$_POST["category"];
    $food_type=$_POST["food_type"];
    $price=$_POST["price"];
    $available_date=$_POST["available_date"];

    $sql=$conn->prepare("update menu set dish_name=?,category=?,food_type=?,price=?,availaible_date=? where id=?");
     $sql->bind_param("sssid",$dish_name,$category,$food_type,$price,$available_date);

    if($sql->execute()){
        header("Location:dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!doctype html>
    <html lang="en" data-bs-theme="light">
        <head>
            <title>Title</title>
            <!-- Required meta tags -->
            <meta charset="utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1" />
    
            <!-- Bootstrap CSS v5.3.8 -->
            <link
                href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
                rel="stylesheet"
                integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
                crossorigin="anonymous"
            />
        </head>
    
        <body>
            <header>
                <!-- place navbar here -->
            </header>
            <main>
                <form action="" method="post">
                    <h2 class="text-center my-3">Update...</h2>
                    <div class="mb-3">
                        <label for="" class="form-label">DishName</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dish_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="category"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food_type"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Price</label>
                        <input
                            type="text"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Available Date</label>
                        <input
                            type="text"
                            class="form-control"
                            name="available_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Button
                    </button>  
            </main>
            <footer>
                <!-- place footer here -->
            </footer>
            <!-- Bootstrap JavaScript Bundle (includes Popper) -->
            <script
                src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
                crossorigin="anonymous"
            ></script>
        </body>
    </html>
    
</head>
<body>
    
</body>
</html>