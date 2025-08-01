<?php   

$age = 19;
if ($age == 0 && $age<= 12) 
{
    echo "you're a child";
}
elseif($age == 13 && $age<= 17)
{
    echo "you're a teenager";
}
elseif ($age == 18 && $age <= 59) 
{
    echo "you're a adult";
} 
else {
    echo "you're a senior citizen";
}

?>

