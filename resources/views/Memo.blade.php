 <!--
    <div>
        @foreach($items as $item)

            <p>
                 <a href = "{{ route('ECDetail') }}">
                    <img src="{{ asset('images/'.$item->itemImageName) }}" alt="">
                </a>
            </p>
            <p>{{ $item -> itemName }}</p>
            <p>{{ $item -> itemPrice }}円</p>
        @endforeach
    </div>
    -->

    <!--
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>商品名</th>
                <th>価格</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>
                        <a href = "{{ route('ECDetail') }}">
                            <img src="{{ asset('images/'.$item->itemImageName) }}" alt="Clock Image">
                        </a>
                    </td>
                    <td>{{ $item -> itemName }}</td>
                    <td>{{ $item -> itemPrice }}円<</td>
                </tr>
            @endforeach
        </tbody>

    </table>
    -->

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


<!--
    <div>
        @foreach($items as $item)
             <p>
                 <a href = "{{ route('ECDetail') }}">
                    <img src="{{ asset('images/'.$item->itemImageName) }}" alt="Clock Image">
                </a>
            </p>
            <p>{{ $item -> itemDetail }}</p>
            <p>{{ $item -> itemPrice }}円</p>

        @endforeach
    </div>
    -->

    <!--
    <p>データベースからの、読み込みの表示に変更の必要あり</p>
    <img src="{{ asset('images/Clock.jpg') }}" alt="Clock Image">
    <p>海外舶来の、高級時計、明治時代に、ヨーロッパから、神戸開港の際に、もたらされた、英国製の、高級時計</p>
    <p>1,2000円</p>
-->

<!--
                <td>{{ $cart -> itemName }}</td>
                <td>{{ $cart -> itemCart }}</td>
                -->