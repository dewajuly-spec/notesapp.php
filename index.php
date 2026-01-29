<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    .form {
      border: 2px solid #ced4da;
      padding: 20px;
      border-radius: 8px;
    }
  </style>
  <title>Notes App</title>
</head>

<body>
  <?php include './navBar.php'; ?>
  <?php include './db.php'; ?>
  <?php include './editModal.php'; ?>
  <?php
  if (isset($_POST["submit"])) {
    if (!isset($_POST["hidden"])) {
      $title = $_POST["title"];
      $desc = $_POST["desc"];
      $sql = "INSERT INTO `notes`(`title`, `description`) VALUES ('$title','$desc')";
      $res = mysqli_query($con, $sql);
    }
  }
  ?>
  <div class="container my-4">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <form class="form" method="POST">
          <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" placeholder="Enter Title..."
              name="title">
          </div>
          <div class="mb-3">
            <label for="desc" class="form-label">Description</label>
            <textarea class="form-control" id="desc" rows="3" placeholder="Enter Description..."
              name="desc"></textarea>
          </div>
          <button type="submit" class="btn btn-primary" name="submit">Add Note</button>
        </form>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h1>Your Notes</h1>
        <?php
        $sql = "SELECT * FROM `notes`";
        $res = mysqli_query($con, $sql);
        $noNotes = true;
        while ($fetch = mysqli_fetch_assoc($res)) {
          $noNotes = false;
          echo '<div class="card my-3">
          <div class="card-body">
            <h5 class="card-title">' . $fetch["title"] . '</h5>
            <p class="card-text">' . $fetch["description"] . '</p>
            <button type="button" class="btn btn-primary edit" data-bs-toggle="modal" data-bs-target="#exampleModal" id="' . $fetch["sno"] . '">Edit</button>
            <a href="delete.php?id=' . $fetch["sno"] . '" class="btn btn-danger">Delete</a>
          </div>
        </div>';
        }
        if ($noNotes) {
          echo '<div class="card">
          <div class="card-body">
            <h5 class="card-title">Message</h5>
            <p class="card-text">No Notes Available For Reading. </p>
         </div>
        </div>';
        }
        ?>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script>
    const edit = document.querySelectorAll('.edit');
    const editTitle = document.getElementById('edittitle');
    const editdesc = document.getElementById('editdesc');
    const hiddenInput = document.getElementById('hidden');
    const cardBody = document.querySelectorAll('.card-body');
    edit.forEach(element => {
      element.addEventListener("click", () => {
        const titleText = element.parentElement.children[0].innerText;
        const descText = element.parentElement.children[1].innerText;
        editTitle.value = titleText;
        editdesc.value = descText;
        hiddenInput.value = element.id;
        console.log(hiddenInput);
      });
    });
    const search = document.getElementById('search');
    search.addEventListener("input", ()=>{
      const value=search.value.toLowerCase();
      cardBody.forEach(element =>{
        const titleText = element.children[0].innerText.toLowerCase();
        const descText = element.children[1].innerText.toLowerCase();
        if(titleText.includes(value) || descText.includes(value)){
          element.parentElement.style.display="block";
        }else{
          element.parentElement.style.display="none";
        }
      });
    })
  </script>
</body>

</html>