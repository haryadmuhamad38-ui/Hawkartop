<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
</head>
<body>
 <table class="table table-dark">
<tr>
    <th>Table</th>
     <th>content</th>
</tr>
@foreach($return as $name)
<tr>
    <td>{{$name->title }}</td> 
    <td>{{$return->content }}</td>
</tr>
@endforeach
 </table>   
</body>
</html>