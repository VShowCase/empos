<html>
<head>
    <style>
        .products {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
            font-size: 12px !important;
        }

        .products td, #products th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .products tr:nth-child(even){background-color: #f2f2f2;}

        .products tr:hover {background-color: #ddd;}

        .products th {
            padding-top: 12px;
            padding-bottom: 12px;
            padding-left: 6px;
            text-align: left;
            background-color: #04AA6D;
            color: white;
        }
    </style>
</head>
<body>

<h3>Summary</h3>

<table class="products" >
    <thead>
    <tr>
        <th>Report</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>Sales Report</td>
        <td>{{$FormDate}} to {{$ToDate}}</td>
    </tr>
    </tbody>
</table>


<h3>Details</h3>
<table class="products" >
    <thead>
    <tr>
        <th>Product</th>
        <th>Category</th>
        <th>Price</th>
        <th>Unit</th>
        <th>Profit</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($products as $item)
        <tr>
            <td>{{$item->name}}</td>
            <td>{{$item->category->name ?? ''}}</td>
            <td>{{$item->price}}</td>
            <td>{{$item->unit}}</td>
            <td>{{$item->profit}}</td>
            <td>{{$item->created_at }}</td>
        </tr>
    @endforeach

    </tbody>
</table>
</body>
</html>




