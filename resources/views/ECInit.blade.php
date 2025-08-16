<!DOCTYPE html>
<html>
<head>
    <title>Laravel EC Init View</title>
</head>
<body>
    <h1>Laravel EC Init View --商品一覧画面--</h1>
    @csrf

    <a href = "{{ route('ECDetail') }}">
        <img src="{{ asset('images/Clock.jpg') }}" alt="Clock Image">
    </a>
    <p>海外舶来の、高級時計</p>
    <p>1,2000円</p>

</body>
</html>