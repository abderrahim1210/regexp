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
        //How to create a regular expression in php ?
        //Creation :
        $reg1 = "/PHP/i";
        //We use preg_match(pattern,text); return 1 if exist & 0 if not exist
        echo preg_match($reg1,'Hello PHP !').'<br>'; //1
        echo preg_match($reg1,'Hello php !').'<br>'; //1 => modifier i => PHP = php

        $reg2 = '/hello/i';
        echo preg_match($reg2,'Hello everyone').'<br>';//1
        echo preg_match($reg2,'Hey Everybody').'<br>';//0
        
        $reg3 = '/html|css/i'; //html or css => | = or
        //preg_match_all(pattern,text); return 1 if exist & 0 if not exist
        echo preg_match_all($reg3,'Hey I have an aknowledge in HTML').'<br>';//1
        echo preg_match_all($reg3,'Hey I have an aknowledge in Css').'<br>';//1
        echo preg_match_all($reg3,'Hey I have an aknowledge in js').'<br>';//0
        
        //preg_replace(pattern,replace,text); => For replace any character in text
        $reg4 = '/Volvo/i';
        echo preg_replace($reg4,'Mercedes','I have a car by name Volvo Xr').'<br>';//I have a car by name Mercedes Xr
        
        $reg5 = '/User/i';
        echo preg_replace($reg5,'Danner','My name is user !').'<br>';//My name is Danner !
        
        $reg6 = '/[abc]/i';
        echo preg_match_all($reg6,'Zer').'<br>';//0
        echo preg_match_all($reg6,'Abdou').'<br>';//2
        echo preg_match_all($reg6,'Hadou').'<br>';//1
        
        $reg7 = '/[^abc]/i';
        echo preg_match_all($reg7,'Abdou').'<br>';//3
        echo preg_match_all($reg7,'Sara').'<br>';//2
        echo preg_match_all($reg7,'Aba').'<br>';//0
        
        $reg8 = '/[a-zA-Z]/i'; //All alphabitcs a -> z
        echo preg_match_all($reg8,'Jeorge').'<br>';//6 J e o r g e = 6
        echo preg_match_all($reg8,'Anna').'<br>';//4
        
        $reg9 = '/[1-3]/'; //Any between brakets
        echo preg_match_all($reg9,456).'<br>';//0
        echo preg_match_all($reg9,45697).'<br>';//0
        echo preg_match_all($reg9,120023).'<br>';//4
        
        $reg10 = '/[^1-5]/';
        echo preg_match_all($reg10,600).'<br>';//3
        echo preg_match_all($reg10,400).'<br>';//2
        echo preg_match_all($reg10,452).'<br>';//0        
        echo preg_match_all($reg10,9000).'<br>';//4
        echo preg_match_all($reg10,1111).'<br>';//0
        
        $reg11 = '/[0-9]/';//All numbers
        echo preg_match_all($reg11,1958).'<br>';//4

        

    ?>
</body>
</html>