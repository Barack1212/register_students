<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .white{
            padding: 30px;
            background-color: white;
        }
        .black{
            padding: 30px;
            background-color: black;
        }
    </style>
</head>
<body>
    <table border="1">
        <?php
        for($row = 1; $row <= 4; $row++){
            echo "<tr>";
            for($col = 1; $col <= 4; $col++){
                if(($row + $col)%2 === 0){
                    echo "<td class = 'white'></td>";
                }else{
                    echo "<td class = 'black'></td>";
                }
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>