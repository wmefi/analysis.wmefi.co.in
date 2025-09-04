<option value="">-- Select Doctor Name --</option>

@foreach ($doctors as $row)
    <option value='{{$row->id}}'>{{$row->name}}</option>                                   
@endforeach
