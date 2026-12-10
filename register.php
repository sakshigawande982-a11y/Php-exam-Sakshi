<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id=$_POST["id"];
    $name= $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"],PASSWORD_BCRYPT);
    $mobile_no = $_POST["mobile_no"];
    $DOB = $_POST["DOB"];
    $address = $_POST["address"];
    
    $sql=$conn->prepare("insert into users(id,name,email,password,mobile_no,DOB,address) Values (?,?,?,?,?,?,?)");
    $sql->bind_param("isss",$id,$name,$email,$password,$mobile_no,$DOB,$address);

    if($sql->execute()){
        header("Location:login.php");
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
                    <h2 class="text-center my-3">Register with us...</h2>
                    <div class="container border shadow p-4, col-5">
                        <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Email</label>
                            <input
                                type="text"
                                class="form-control"
                                name="email"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="text"
                                class="form-control"
                                name="password"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Date</label>
                            <input
                                type="text"
                                class="form-control"
                                name="DOB"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Mobile No</label>
                            <input
                                type="text"
                                class="form-control"
                                name="mobile_no"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Address</label>
                            <input
                                type="text"
                                class="form-control"
                                name="address"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">City</label>
                            <select
                                class="form-select form-select-lg"
                                name=""
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="">New Delhi</option>
                                <option value="">Istanbul</option>
                                <option value="">Jakarta</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Food preference</label>
                            <select
                                multiple
                                class="form-select form-select-lg"
                                name=""
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="">Vegeterian</option>
                                <option value="">Non-Vegeterian</option>
                            </select>
                        </div>
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Button
                        </button>                        
                    </div>
                </form>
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