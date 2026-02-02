<form action="{{ url('/itinerary/update/'.$itinerary->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="client_name" value="{{ $itinerary->client_name }}" class="form-control">
    <div id="hotels-container">
        @foreach($itinerary->hotels as $hIndex => $hotel)
            <div class="hotel-box">
                </div>
        @endforeach
    </div>
</form>