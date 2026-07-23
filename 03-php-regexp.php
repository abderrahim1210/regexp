<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Regular Expression</title>
</head>
<body style="background-color: black;color:white;">
    
    <?php
        //PHP Regular Expression
        //Quantifiers
        //n+ => one n or more
        $reg = '/h+/i';
        echo preg_match_all($reg,'Aaaa okay').'<br>';//0
        echo preg_match_all($reg,'HTML').'<br>';//1
        echo preg_match_all($reg,'Hello everyone how are you ?').'<br>';//2
        echo preg_match_all($reg,'Ahaa okay see you later with nice time').'<br>';//2
        
        //n* => 0 or more of n
        $reg1 = '/g*/i';
        echo preg_match($reg1,'Hello everybody').'<br>';//1
        echo preg_match($reg1,'Games').'<br>';//1
        
        //n? => 0 or one of n
        $reg2 = '/h?/i';
        echo preg_match($reg2,'Hello').'<br>';//1
        echo preg_match($reg2,' ').'<br>';//1
        
        //n{3} => 3 of n
        $reg3 = '/h{3}/i';
        echo preg_match_all($reg3,'Hey how are you ?').'<br>';//0
        echo preg_match_all($reg3,'hey hello how are you ?').'<br>';//0
        echo preg_match_all($reg3,'hhhhh hhhh').'<br>';//2
        echo preg_match_all($reg3,'Ahhh Okay').'<br>';//1
        
        //n{3,5} => 3 to 5 of n
        $reg4 = '/a{2,5}/i';
        echo preg_match_all($reg4,'Ooh Im sorry').'<br>';//0
        echo preg_match_all($reg4,'Aaaa I understand').'<br>';//1
        echo preg_match_all($reg4,'Aaaa aaaaahhhhh').'<br>';//2
        echo preg_match_all($reg4,'Aaaaa aaaaahhhhh').'<br>';//2
        echo preg_match_all($reg4,'A').'<br>';//0
        
        //n{3,} => 3 or more for n
        $reg5 = '/b{3,}/';
        echo preg_match_all($reg5,'bb').'<br>';//0
        echo preg_match_all($reg5,'bbb').'<br>';//1
        echo preg_match_all($reg5,'bbbbbb').'<br>';//1
        echo preg_match_all($reg5,'bbbbbb bbbbb').'<br>';//2
        echo preg_match_all($reg5,'bbbbbb bb').'<br>';//1
        
        print('<br>');
        
        $email = '/^[a-zA-Z]{3,}[0-9]{1,8}@(gmail\.com|yahoo\.com|outlook\.|ofppt\.com|ma|edu|org)$/';
        echo preg_match($email,'abderrahim123123@gmail.com').'<br>';//1
        echo preg_match($email,'abderrahim123123@.com').'<br>';//0
        echo preg_match($email,'abderrahim123123@yahoo.com').'<br>';//1
        
        print('<br>');
        
        $password = '/^(?=.*[0-9])(?=.*[$@]).{6,}$/';
        echo preg_match($password,'ghgh135342776$').'<br>';//1
        echo preg_match($password,'132435476765').'<br>';//0
        echo preg_match($password,'132435476765$').'<br>';//1

    ?>
</body>
</html>