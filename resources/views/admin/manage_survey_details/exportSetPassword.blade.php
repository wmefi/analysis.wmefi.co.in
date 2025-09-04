<?php 
    $i = 0;
?>

<table>
    <tr>
        <th><strong> No.</strong></th>
        <th><strong> Mobile No.</strong></th>
        <th><strong> Name</strong></th>
        <th><strong> Password</strong></th>
    </tr>
    @foreach($pass_arr as $key => $val)
    <tr>
        @php
            $i++
        @endphp        
        <td> {{$i}}</td>
        <td> {{$key}}</td>
        <td> {{$val['name']}}</td>
        <td> {{$val['pass']}}</td>
    </tr>
    @endforeach
</table>