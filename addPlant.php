<?php
include 'db.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

if ($_SERVER["REQUEST_METHOD"]==="POST") {
  $plant_name=$_POST['plant_name'];
    $botanical_name=$_POST['botanical_name'];
    $plant_category=$_POST['plant_category'];
    $selling_price=$_POST["selling_price"];
    $quantity=$_POST['quantity'];
    $sunlight_requirement=$_POST["sunlight_requirement"];
    $watering_frequency=$_POST["watering_frequency"];
    $supplier_email=$_POST["supplier_email"];
    $added_date=$_POST["added_date"];

    $sql=$conn->prepare("insert into plant(plant_name,botanical_name,plant_category,selling_price,quantity,sunlight_requirement,watering_frequency,supplier_email,added_date,user_id)values(?,?,?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssiissssi",$plant_name,$botanical_name,$plant_category,$selling_price,$quantity,$sunlight_requirement,$watering_frequency,$supplier_email,$added_date,$id);

    if ($sql->execute()) {
        header("Location:dashboard.php");
    }
}
?>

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
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <header>
            <nav
            class="navbar navbar-expand-sm navbar-dark bg-dark"
           >
            <div class="container">
                <a class="navbar-brand" href="#">GreenLeaf | <?php echo $_SESSION["fname"];?></a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link " href="dashboard.php" aria-current="page"
                                >Dashboard
                                <span class="visually-hidden">(current)</span></a
                            >
                            </li>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="addPlant.php">➕Add Plant</a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link" href="logout.php">LOGOUT</a>
                        </li>
                    
                    </ul>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main>
              <h2 class="text-center my-3">Add Plant !!</h2> 
          <div
            class="container addPlant-container"
          >
            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="plant_name"
                        id="formId1"
                        placeholder="" Required
                    />
                    <label for="formId1">Plant Name</label>
                </div>
                  <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="botanical_name"
                        id="formId2"
                        placeholder="" Required
                    />
                    <label for="formId2">Botanical Name</label>
                </div>
                  <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="plant_category"
                        id="formId3"
                        placeholder="" Required
                    />
                    <label for="formId3">Plant Category</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="selling_price"
                        id="formId4"
                        placeholder="" Required
                    />
                    <label for="formId4">Selling  Price</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="quantity"
                        id="formId5"
                        placeholder="" Required
                    />
                    <label for="formId5">Quantity</label>
                </div>
                  <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="sunlight_requirement"
                        id="formId6"
                        placeholder="" Required
                    />
                    <label for="formId6">Sunlight Requirement </label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="watering_frequency"
                        id="formId7"
                        placeholder=""
                    />
                    <label for="formId7">Watering Frequency</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="supplier_email"
                        id="formId8"
                        placeholder=""
                    />
                    <label for="formId9">Supplier Email</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="date"
                        class="form-control"
                        name="added_date"
                        id="formId1"
                        placeholder=""
                    />
                    <label for="formId1">Added Date</label>
                </div>
                
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    ➕Add Plant
                </button>
                
            </form>
          </div>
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
