<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $tittle }}</title>
</head>
<body>
    <h1>Page Product</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Code Product</th>
                <th>Name Product</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataproduct as $product)
            <tr>
                <td>{{$product['code_product']}}</td>
                <td>{{$product['name_product']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>