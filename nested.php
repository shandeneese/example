
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Debutant Checker</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif,white;
            background-color: #210d4eff;
        }
        .output {
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(246, 245, 245, 0.2);
        }
        .output p {
            margin: 10px 0;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="output">
<?php
$age = 21;
$gender = "male";

echo "<p>Your age is: $age</p>" ;
echo "<p>Your gender is: $gender</p>" ;

if ($gender == "famale") { 
    if ($age == 18) {
        echo "<p>You are a female debutant.</p>";
    } else {
        echo "<p>Not debutant.</p>";
    }
} elseif ($gender == "male") {
    if ($age == 21) {
        echo "<p>You are a male debutant.</p>";
    } else {
        echo "<p>Patuli ka muna.</p>";
    }
} else {
    echo "<p>Minor bleeeeeeee</p>";
}
?>
</div>

</body>
</html>