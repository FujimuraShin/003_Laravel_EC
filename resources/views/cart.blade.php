<!DOCTYPE html>
<html>
<head>
    <title>Laravel EC Cart View</title>

     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (必要なら) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h1>Laravel EC Cart View --商品カート画面--</h1>
    @csrf

    <style>
        .img-hover-fade {
            transition: opacity 0.3s ease;
        }

        .img-hover-fade:hover {
            pacity: 0.7;
        }
    </style>

    @php
        $sum = 0;
    @endphp
    <table class="table table-hover">
        <thead>
            <tr>
                <th>番号</th>
                <th>商品名</th>
                <th>価格</th>
            </tr>
        </thead>
        <tbody>
            @foreach($selects as $select)
            <tr>
                <td>{{ $select -> id }}</td>
                <td>{{ $select -> itemName }}</td>
                <td>{{ $select -> itemPrice }}</td>
                <td></td>
            </tr>
                @php
                    $sum = $sum + $select -> itemPrice;
                @endphp
            @endforeach
        </tbody>

        <p class="fs-1 fw-semibold">合計金額  :  {{ $sum }}円</p>

    </table>

    <div class="d-flex justify-content-center">
        <a href="/" class="btn btn-primary text-center">一覧に戻る</a>
    </div>


    

</body>
</html>