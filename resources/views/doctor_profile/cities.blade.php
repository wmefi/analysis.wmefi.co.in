<option value="">-- Select --</option>
@foreach($cities as $city)
<option value="{{$city->city_id}}">{{$city->city_name}}</option>
@endforeach
