<!DOCTYPE html>
<html>
<head>
    <title>Laravel EC DEtail View</title>
</head>
<body>
    <h1>Laravel EC DEtail View --商品詳細画面--</h1>
    @csrf

    <a href = "{{ route('ECDetail') }}">
        <img src="{{ asset('images/Clock.jpg') }}" alt="Clock Image">
    </a>
    <p>海外舶来の、高級時計、明治時代に、ヨーロッパから、神戸開港の際に、もたらされた、英国製の、高級時計</p>
    <p>1,2000円</p>

</body>
</html>