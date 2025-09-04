<option value="">-- Select Doctor Name --</option>

@foreach ($doctorname as $row)
    <option value='{{$row->user_id}}'>{{$row->name}}</option>                                   
@endforeach
