<h1>customer</h1>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer Code</th>
            <th>Customer Name</th>
            <th>Customer Address</th>
            <th>Customer Phone</th>

            
        </tr>
    </thead>
    <tbody>
        @foreach ($customer as $item)
            <tr>
                <td>{{$item->id}}</td>
                <td>{{$item->customer_code}}</td>
                <td>{{$item->customer_name}}</td>
                <td>{{$item->customer_address}}</td>
                <td>{{$item->customer_phone}}</td>
            </tr>
        @endforeach
    </tbody>
</table>