<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
   
    <table border='1' cellpadding='10' cellspacing='0'>
        <tr>
            <td>Name</td>
            <td>Color</td>
            <td>Year</td>
        </tr>
             @foreach ($car as $cars)
            <tr>
            <td>{{$cars['name']}}</td>
            <td>{{$cars['color']}}</td>
            <td>{{$cars['year']}}</td>
        </tr>    
            
             @endforeach
               
    </table>
</body>
</html>