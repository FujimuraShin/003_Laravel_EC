<!DOCTYPE html>
<html>
<head>
    <title>Laravel EC DEtail View</title>

     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (必要なら) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    
  </head>
<body>
    <h1>Laravel EC DEtail View --商品詳細画面--</h1>
    @csrf

    <video src="images/Live_chatbot.mp4"></video>

    <div class="container mt-4">
  <div class="card shadow">
    <div class="card-body text-center">
      <img src="{{ asset('images/'.$item->itemImageName) }}" alt="" width="285px" height="285px">
      <h3>{{ $item->itemDetail }}</h3><br/>
      <p>価格: {{ $item->itemPrice }}円</p><br/>
      <a href="{{ route('cart', $item -> id) }}" class="btn btn-primary">カートに入れる</a>
      <a href="/" class="btn btn-primary">一覧に戻る</a>
    </div>
  </div>
</div>

</body>
</html>