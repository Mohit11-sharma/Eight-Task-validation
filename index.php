<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      .error {color: #FF0000;}
    </style>
</head>
<body>
    <?php
      $nameErr=$emailErr=$contactErr=$idErr=$expErr=$genderErr="";
      $name=$email=$contact=$id=$exp=$gender="";

      if($_SERVER["REQUEST_METHOD"]=="POST"){
        if(empty($_POST["names"])){
            $nameErr="Name Is Required";
        }else{
            $name=test_input($_POST["names"]);
        }
      

       if(empty($_POST["mails"])){
            $emailErr="Email Is Required";
        }else{
            $email=test_input($_POST["mails"]);
        }
      

       if(empty($_POST["conts"])){
            $contactErr="Contact Is Required";
        }else{
            $contact=test_input($_POST["conts"]);
        }

         if(empty($_POST["ids"])){
            $idErr="Id Is Required";
        }else{
            $id=test_input($_POST["ids"]);
        }
      

       if(empty($_POST["exps"])){
            $expErr="Experience Is Required";
        }else{
            $exp=test_input($_POST["exps"]);
        }
      

       if(empty($_POST["gender"])){
            $genderErr="Gender is required";
        }else{
            $gender=test_input($_POST["gender"]);
        }
      
      }
      function test_input($data){
        $data=trim($data);
        $data=stripslashes($data);
        $data=htmlspecialchars($data);
        return $data;
      }
    ?>
    <div class="container mt-5">
    <h2 class="text-center mb-4">Employee Role Management</h2>
     <div class="row justify-content-center">
       <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg">
          <div class="card-body">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="names" class="form-label">Name</label>
                  <input type="text" class="form-control" id="names" name="names">
                  <span class="error">*<?php echo$nameErr;?></span>
                </div>
                <div class="col-md-6">
                  <label for="mails" class="form-label">Email</label>
                  <input type="email" class="form-control" id="mails" name="mails">
                  <span class="error">*<?php echo $emailErr;?></span>
                </div>
                <div class="col-12">
                  <label for="conts" class="form-label">Contact No.</label>
                  <input type="tel" class="form-control" id="conts" name="conts">
                  <span class="error">*<?php echo $contactErr;?></span>
                </div>
                <div class="col-12">
                  <label for="ids" class="form-label">Employee ID</label>
                  <input type="text" class="form-control" id="ids" name="ids">
                  <span class="error">*<?php echo $idErr;?></span>
                </div>
                <div class="col-12">
                  <label for="exps" class="form-label">Experience</label>
                  <input type="number" class="form-control" id="exps" name="exps">
                  <span class="error">*<?php echo $expErr;?></span>
                </div>
                <div class="col-12">
                  <label class="form-label">Gender</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="genders" id="male" value="Male" checked>
                    <label class="form-check-label" for="male">Male</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="genders" id="female" value="Female">
                    <label class="form-check-label" for="female">Female</label>
                  </div>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary w-100" name="sb">Submit</button>
                </div>
              </div>
          </form>
             </div>
           </div>
         </div>
     </div>
  </div>
  <?php
    echo"<h2>Your Input</h2>";
    echo"$name";
    echo"<br>";
    echo"$email";
    echo"<br>";
    echo"$contact";
    echo"<br>";
    echo"$id";
    echo"<br>";
    echo"$exp";
    echo"<br>";
    echo"$gender";

  
  ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</body>
</html>