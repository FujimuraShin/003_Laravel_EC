<!DOCTYPE html>
<html>
<head>
    <title>Laravel EC Init View</title>

      <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (必要なら) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h1 class="text-center text-primary">--Laravel EC Init View --商品一覧画面-- 2025-08-21-Thr-193032</h1>
    <button type="button" class="btn btn-danger">Danger</button>
    
    @csrf

   <style>
        .img-hover-zoom {
            transition: transform 0.3s ease;
        }
        .img-hover-zoom:hover {
            transform: scale(1.1);
        }

        .img-hover-fade {
            transition: opacity 0.3s ease;
        }

        .img-hover-fade:hover {
            opacity: 0.7;
        }
    </style>

    <div class="container text-center">
        <video src="images/Tomato_plant_Large.mp4" loop autoplay muted ></video></video>
            <video src="images/free_Vehicle.mp4" loop autoplay muted></video>
            <video src="images/Phoenix.mp4" loop autoplay muted></video>
            <video src="images/Live_chatbot.mp4" loop autoplay muted></video>
            <video src="images/Phoenix.mp4" loop autoplay muted></video>
            <video src="images/free_Vehicle.mp4" loop autoplay muted></video>
        <video src="images/Tomato_plant_Large.mp4" loop autoplay muted ></video>
    </div>

    <div class="container text-center">
        <div class="row row-cols-3">
            @foreach($items as $item)
            <div class="col">
                    <div class="card m-4 shadow" style="width: 18rem;">
                   
                        <a href = "{{ route('show', $item -> id) }}">
                            <img src="{{ asset('images/'.$item->itemImageName) }}" class = "img-hover-fade" alt="" width="285px" height="285px">
                         </a>
                        <div class="card-body">
                            <p class="card-text text-center">
                                {{ $item -> itemName }}
                            </p>
                            <p class="card-text text-center">
                                {{ $item -> itemPrice }}円
                            </p>
                        </div>
                    </div>
                
            </div>
            @endforeach
        </div>
    </div>

   


</body>
</html>