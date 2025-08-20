<!DOCTYPE html>
<html>
<head>
    <title>Laravel EC Init View</title>
</head>
<body>
    <h1>Laravel EC Init View --商品一覧画面--</h1>
    @csrf

    <div>
        @foreach($items as $item)

            <p>
                 <a href = "{{ route('ECDetail') }}">
                    <img src="{{ asset('images/'.$item->itemImageName) }}" alt="Clock Image">
                </a>
            </p>
            <p>{{ $item -> itemName }}</p>
            <p>{{ $item -> itemPrice }}円</p>
        @endforeach
</div>


    <!--
    <a href = "{{ route('ECDetail') }}">
        <img src="{{ asset('images/Clock.jpg') }}" alt="Clock Image">
    </a>
    <p>海外舶来の、高級時計</p>
    <p>1,8000円</p>


    <a href = "{{ route('ECDetail') }}">
        <img src="{{ asset('images/DeskLight.jpg') }}" alt="DeskLightt Image">
    </a>
    <p>アンティーク製のデスクライト</p>
    <p>1,6000円</p>
-->


</body>
</html>