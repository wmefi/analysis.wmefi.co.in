<option value="">-- Select --</option>
@foreach($specialties as $specialty)
<option value="{{$specialty->id}}">{{$specialty->name}}</option>
@endforeach
