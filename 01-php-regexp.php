<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Sign up</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<style>
    body {
        font-weight: 600;
    }

    h1 {
        text-align: center;
    }

    .errMessage {
        color: red;
    }
</style>

<body class="bg-light">
    <?php
    $email = $password = $gender = "";
    $emailErr = $passErr = $genderErr = "";
    function text_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (empty($_POST['userEmail'])) {
            $emailErr = 'Email is required';
        } else {
            $email = text_input($_POST['userEmail']);
        }

        if (empty($_POST['userPass'])) {
            $passErr = 'Password is required';
        } else {
            $password = text_input($_POST['userPass']);
        }

        if (empty($_POST['gender'])) {
            $genderErr = 'Gender is required';
        } else {
            $gender = text_input($_POST['gender']);
        }
    }
    ?>

    <div class="container mt-3 mb-3">
        <h1>Welcome</h1>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="needs-validation">
            <div>
                <label for="userEmail" class="form-label">Email :</label>
                <input type="email" id="userEmail" name="userEmail" class="form-control" placeholder="Tape here your email ..." value="<?php if(isset($email)){echo $email;} ?>">
                <span class="errMessage">* <?php echo $emailErr; ?></span>
            </div>
            <br>
            <div>
                <label for="userPass" class="form-label">Password :</label>
                <input type="password" id="userPass" name="userPass" class="form-control" placeholder="Tape here your password ..." value="<?php if(isset($password)){echo $password;} ?>">
                <span class="errMessage">* <?php echo $passErr; ?></span>
            </div>
            <br>
            <div>
                <label for="gender" class="form-check-label">Gender :</label>
                <input type="radio" name="gender" value="male" class="form-check-input" <?php if(isset($gender) and $gender == 'male'){echo 'checked';} ?>>Male
                <input type="radio" name="gender" value="female" class="form-check-input" <?php if(isset($gender) and $gender == 'female'){echo 'checked';}?>>Female
                <span class="errMessage">* <?php echo $genderErr; ?></span>
            </div>
            <br>
            <div>
                <label for="userComment">Comment :</label>
                <textarea name="comment" id="userComment" class="form-control" placeholder="Tape your comment ..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-2 mb-2 w-100">Send</button>
        </form>
    </div>

    <?php
        if(empty($_POST['userEmail']) && empty($_POST['userPass'])){
            echo "<div class='container mt-3 mb-3 bg-dark text-light p-2'><span>Tape your information</span></div>";
        }
        else{
            $email = $_POST['userEmail'];
            $password = $_POST['userPass'];
            $emailPattern = '/^[a-zA-Z._%+-]+@(gmail\.com|yahoo\.com|outlook\.com|[a-z]{2,}\.[a-z]{2,})$/';
            $passPattern = '/^(?=.*[0-9])(?=.*[@$]).{6,}$/';
            if ((preg_match($emailPattern, $email)) && (preg_match($passPattern, $password))){
                echo "<div class='container mt-3 mb-3 p-2 text-light bg-success'><span>Savegarde Succesfully</span></div>";
            } else {
                echo "<div class='container mt-3 mb-3 p-2 text-light bg-danger'><span>Your information is wrong.</span></div>";
            }
        }
    ?>

    <script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>