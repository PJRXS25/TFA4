<!DOCTYPE html>
<html>
<head>
<title>Activity 2 - String Functions</title>
<style>

        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: linear-gradient(135deg, #000000, #1a1a1a, #8b0000);

            color: white;

        }

        .container {

            width: 95%;

            margin: 40px auto;

        }

        table {

            width: 100%;

            border-collapse: collapse;

            background: white;

            color: black;

            border: 4px solid #b30000;

            box-shadow: 0 8px 25px rgba(0,0,0,0.7);

        }

        th {

            background: linear-gradient(90deg, #111111, #b30000);

            color: white;

            padding: 13px;

            border: 2px solid #ffcc66;

            font-size: 14px;

            text-transform: uppercase;

        }

        td {

            padding: 12px;

            border: 2px solid #333333;

            text-align: center;

            font-size: 14px;

        }

        tr:nth-child(even) {

            background-color: #f2f2f2;

        }

        tr:nth-child(odd) {

            background-color: #fff4f4;

        }

        tr:hover {

            background-color: #ffcc66;

        }

        .name {

            font-weight: bold;

            color: #b30000;

        }

        .answer {

            font-weight: bold;

            color: #111111;

        }
</style>
</head>
<body>
<div class="container">
<?php

$names = array(

    "patrick roxas",

    "john michael",

    "andrea santos",

    "marco villanueva",

    "angelica cruz",

    "rafael domingo",

    "kristine reyes",

    "daniel garcia",

    "beatrice lim",

    "joshua manalo",

    "trisha aquino",

    "miguel dela cruz",

    "nicole bautista",

    "christian tan",

    "samantha flores",

    "carlo navarro",

    "elaine morales",

    "lance rivera",

    "sofia castillo",

    "gabriel ong"

);

echo "<table>";

echo "<tr>";

echo "<th>No.</th>";

echo "<th>Name</th>";

echo "<th>Number of Characters</th>";

echo "<th>First Character Uppercase</th>";

echo "<th>Vowels Replaced with @</th>";

echo "<th>Position of Letter A</th>";

echo "<th>Reverse Format</th>";

echo "</tr>";

$number = 1;

foreach ($names as $name) {

    $characters = strlen($name);

    $uppercase = ucfirst($name);

    $replaceVowels = str_ireplace(array("a", "e", "i", "o", "u"), "@", $name);

    $positionA = stripos($name, "a");

    $reverse = strrev($name);

    if ($positionA === false) {

        $positionA = "Not Found";

    }

    echo "<tr>";

    echo "<td class='answer'>" . $number . "</td>";

    echo "<td class='name'>" . $name . "</td>";

    echo "<td class='answer'>" . $characters . "</td>";

    echo "<td class='answer'>" . $uppercase . "</td>";

    echo "<td class='answer'>" . $replaceVowels . "</td>";

    echo "<td class='answer'>" . $positionA . "</td>";

    echo "<td class='answer'>" . $reverse . "</td>";

    echo "</tr>";

    $number++;

}

echo "</table>";

?>
</div>
</body>
</html>
 