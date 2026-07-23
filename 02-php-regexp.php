<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Regular Expression</title>
</head>
<body style="background-color:black;color:white;">
    
    <?php
        //PHP Regular expression
        // Reg Exp : | => OR
        $reg = '/html|php|css/i';
        echo preg_match($reg,'I have an experience in python').'<br>';//0
        echo preg_match($reg,'I have an experience in PHP').'<br>';//1
        echo preg_match_all($reg,'I have an experience in HTML and Python').'<br>';//1
        echo preg_match_all($reg,'I have an experience in HTML and Css').'<br>';//2
        
        //Reg Exp : . => match all without \n
        $reg1 = '/p.p/i';//Start with p and end with p and in middle anything without \n back to ligne
        echo preg_match_all($reg1,'Php and php old is the same').'<br>';//2
        echo preg_match_all($reg1,'PHP best language').'<br>';//1
        
        //Reg Exp : ^ => Match in begining of a text
        $reg2 = '/^Hello/i';
        echo preg_match_all($reg2,'Hey Im a student !').'<br>';//0
        echo preg_match_all($reg2,'hello Im a student !').'<br>';//1
        echo preg_match_all($reg2,'Say hello !').'<br>';//0
        
        //Reg Exp : $ => Match in ending of a text
        $reg3 = '/GoodBye$/i';
        echo preg_match_all($reg3,'Okay See you later !').'<br>';//0
        echo preg_match_all($reg3,'goodbye someone !').'<br>';//0
        echo preg_match_all($reg3,'Alright goodbye').'<br>';//1
        
        //Reg Exp : \d => Matching for a numbers
        $reg4 = '/\d/';
        echo preg_match_all($reg4,'User has a ID').'<br>';//0
        echo preg_match_all($reg4,'User has a ID 1231').'<br>';//4
        echo preg_match_all($reg4,'User has a ID 16').'<br>';//2
        
        //Reg Exp : \D => Matching for anything without a numbers
        $reg5 = '/\D/';
        echo preg_match_all($reg5,'ID').'<br>';//2
        echo preg_match_all($reg5,'ID 12').'<br>';//3 => ID + white space
        echo preg_match_all($reg5,'12').'<br>';//0
        
        //Reg Exp : \s => Matching for white spaces
        $reg6 = '/\s/';
        echo preg_match_all($reg6,'User has a pc').'<br>';//3
        echo preg_match_all($reg6,'PHP').'<br>';//0
        
        //Reg Exp : \S => Matching for anything without a white spaces
        $reg7 = '/\S/';
        echo preg_match_all($reg7,'PHP').'<br>';//3
        echo preg_match_all($reg7,'Volvo Car').'<br>';//8
        
        //Reg Exp : \w => Matching for a words and numbers(all thing)
        $reg8 = '/\w/';
        echo preg_match_all($reg8,'2005 Year').'<br>';//9
        echo preg_match_all($reg8,' ').'<br>';//0
        echo preg_match_all($reg8,'Dell Pc').'<br>';//6

        
    ?>
</body>
</html>