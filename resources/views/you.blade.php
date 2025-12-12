<?php

$fruit = [
            ['name'=>'Mango', 'color'=>'Green', 'Price'=>'70/kg'],
            ['name'=>'Apple', 'color'=>'Red', 'Price'=>'80/kg'],
            ['name'=>'Banana', 'color'=>'Yellow', 'Price'=>'30/kg']

];

echo "<table border='1' cellspacing='0' cellpadding='10'>";
    echo "<tr>";
        echo "<td>Name</td>";
        echo "<td>Colour</td>";
        echo "<td>Price</td>";
        foreach($fruit as $x => $y){
            echo "<tr>";
            foreach($y as $key => $value){
                
                    echo "<td>". $value ."</td>";

            }
        //   echo "</tr>";  
        };
//     echo "</tr>";
// echo "</table>";
?>