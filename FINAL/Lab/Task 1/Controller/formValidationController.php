<?php

function validateName($Name)
{
    if($Name == "") {
        return "Name Is Required";
    }

    if(!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name)) {
        return "Name Must be 3-50 letters (Space and dot will be allowed)";
    }

    return "";
}


function validateEmail($Email)
{
    if($Email == "") {
        return "Email Is Required";
    }

    if(!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a Valid Email Address";
    }

    return "";
}


function validateWebsite($Website)
{
    if($Website == "") {
        return "Website Is Required";
    }

    if(!filter_var($Website, FILTER_VALIDATE_URL)) {
        return "Enter a Valid Website URL";
    }

    return "";
}


function validateGender($Gender)
{
    if($Gender == "") {
        return "Gender Is Required";
    }

    return "";
}


$Name = "";
$Email = "";
$Website = "";
$Comment = "";
$Gender = "";

$NameError = "";
$EmailError = "";
$WebsiteError = "";
$CommentError = "";
$GenderError = "";


if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Website = trim($_POST["website"] ?? "");
    $Comment = trim($_POST["Comment"] ?? "");
    $Gender = $_POST["Gender"] ?? "";


    // Validation

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $GenderError = validateGender($Gender);

}
    

    if ($NameError == "" && $EmailError == "" && $WebsiteError == "" && $GenderError == "")
    {
        echo "PHP Validation Successful!";
    }


?>