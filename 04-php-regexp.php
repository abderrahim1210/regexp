<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Regular Expression</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>

<body class="bg-info">

    <div class="container mt-3 mb-3 bg-dark text-light p-3" style="font-weight: 600;">
        <form action="" method="post" class="needs-validation">
            <fieldset>
                <legend style="font-weight: 600;">Login</legend>
                <label for="id=email">Email : </label>
                <input type="email" id="email" name="userEmail" placeholder="Tape here your email ..." class="form-control mt-3 mb-3" required>
                <label for="id=pwd">Password : </label>
                <input type="password" id="pwd" name="userPass" placeholder="Tape here your password ..." class="form-control mt-3 mb-3" required>
                <input id="chck" type="checkbox" class="form-check-input">
                <label for="id=chck" class="form-check-label">Remeber me</label>
                <button type="submit" class="btn btn-secondary w-100 mt-3 mb-3" style="font-weight: 600;">Login</button>
            </fieldset>
        </form>

    </div>
    <?php
        if (empty($_POST['userPass']) and empty($_POST['userEmail'])) {
            echo "<div class='container bg-dark text-light p-3 mt-3 mb-3'>Tape your informations</div>";
        } else {
            $userEmail = $_POST['userEmail'];
            $userPass = $_POST['userPass'];
            $patternEmail = '/^[a-zA-Z0-9._%+-]+@(gmail\.com|outlook\.com|yahoo\.com|[a-z]{2,}\.[a-z]{2,})$/';
            $patternPass = '/^(?=.*[0-9])(?=.*[@$]).{6,}$/';
            if ((preg_match($patternEmail, $userEmail)) && (preg_match($patternPass, $userPass))) {
                echo "<div class='container bg-success p-3 text-light'><span>Savegarde Successfully</span></div>";
            } else {
                echo "<div class='container bg-danger p-3 text-light'><span>Your information is wrong</span></div>";
            }
        }
    ?>



    <script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>