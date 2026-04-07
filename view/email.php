<?php

if(isset($_POST)){

    $to      = 'hello@hyssophealth.co.uk';
    $subject = 'Customer Enquiry';
    if(isset($_POST['name']) && !empty($_POST['name'])){
        $message = '<p><h4>Name: </h4>'.$_POST['name'].'</p>';    
    }else{
        $message = '';
    }
    $message .= '<p>'.$_POST['message'].'</p>';
    $headers = 'From: ' . $_POST['email'] . "\r\n" .
        'Reply-To: '. $_POST['email']  . "\r\n" .
        'X-Mailer: PHP/' . phpversion();

    mail($to, $subject, $message, $headers);

    $res = array();
    $res['code'] = '200';
    $res['message'] = 'Success';

    echo json_encode($res);
    die;
}