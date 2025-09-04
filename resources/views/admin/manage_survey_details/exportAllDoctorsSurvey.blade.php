<table>
    <tr>
        <th><strong> No.</strong></th>
        <th><strong> Name</strong></th>
        <th><strong> Email</strong></th>
        <th><strong> Address</strong></th>
        <th><strong> State</strong></th>
        <th><strong> City</strong></th>
        <th><strong> MCI No.</strong></th>
        <th><strong> PAN No.</strong></th>
        <th><strong> Profile Registration Status</strong></th>
        <th><strong> Activity No.</strong></th>
        <th><strong> Survey Status</strong></th>
        <th><strong> Amount</strong></th>
        <th><strong> Survey Mapping Date</strong></th>
        <th><strong> Survey Expiry Date</strong></th>
    </tr>
    @foreach($all_mapped_users as $key => $q_user)
    <?php
    $mappingDate =  date('d-m-Y', strtotime($q_user->created_at));
    $expiry =  date('d-m-Y', strtotime($mappingDate. ' + 60 days'));
    ?>
    <tr>
        <td> {{($key + 1)}}</td>
        <td> {{$q_user->name}}</td>
        <td> {{$q_user->email}}</td>
        <td> {{$q_user->address}}</td>
        <td> {{$q_user->state}}</td>
        <td> {{$q_user->city ? $q_user->getUser->getCity->city_name : ''}}</td>
        <td> {{$q_user->mci_no }}</td>
        <td> {{$q_user->pan_no}}</td>
        <td> {{$q_user->registration_complete == 1 ? 'Yes' : 'No'}}</td>
        <td> {{$q_user->activity_no}}</td>
        <td> {{$q_user->survey_status}}</td>
        <td> {{$q_user->amount}}</td>
        <td> {{$mappingDate}}</td>
        <td> {{$expiry}}</td>
    </tr>
    @endforeach
</table>