<table>
    <tr>
        <th><strong> No.</strong></th>
        <th><strong> Names</strong></th>
        <th><strong> Mobile No.</strong></th>
        <th><strong> Email</strong></th>
        <th><strong> Payment Approval</strong></th>
        <th><strong> Bank Name</strong></th>
        <th><strong> Account No.</strong></th>
        <th><strong> Branch</strong></th>
        <th><strong> IFSC Code</strong></th>
        <th><strong> PAN No.</strong></th>
        <th><strong> Address</strong></th>
        <th><strong> State</strong></th>
        <th><strong> City</strong></th>
        <th><strong> MCI No.</strong></th>
        <th><strong> Degree</strong></th>
        <th><strong> Diploma</strong></th>
        <th><strong> PG Degree</strong></th>
        <th><strong> Specialty</strong></th>
        <th><strong> Survey Start Date</strong></th>
        <th><strong> Survey End Date</strong></th>
        <th><strong> Activity No.</strong></th>
        <th><strong> IP Address</strong></th>
        @foreach($questions as $question)
        <th><strong> {{strip_tags($question['question'])}}</strong></th>
        @endforeach
    </tr>
    @php
        $k = 0;
    @endphp
    @foreach($q_users as $key => $q_user)
    <?php
    $answers = array();
    $answers = json_decode($q_user->questions_answers, true);
    // $answers = collect($answers)->sortBy('qt', SORT_REGULAR);
    // info($answers);
    // dd($answers);
    ?>
    <tr>
        <td> {{($key + 1)}}</td>
        <td> {{$q_user->getUser->name}}</td>
        <td> {{$q_user->getUser->mobile}}</td>
        <td> {{$q_user->getUser->email}}</td>
        <td> {{$q_user->payment_approved == 1 ? 'Yes' : 'No'}}</td>
        <td> {{$q_user->getUser->bank_name}}</td>
        <td> {{"Acc no=".$q_user->getUser->account_no}}</td>
        <td> {{$q_user->getUser->branch}}</td>
        <td> {{$q_user->getUser->ifsc_code}}</td>
        <td> {{$q_user->getUser->pan_no}}</td>
        <td> {{$q_user->getUser->address}}</td>
        <td> {{$q_user->getUser->state}}</td>
        <td> {{ (!empty($q_user->getUser->getCity)) ? $q_user->getUser->getCity->city_name : '' }}</td>
        <td> {{$q_user->getUser->mci_no }}</td>
        <td> {{$q_user->getUser->degree}}</td>
        <td> {{$q_user->getUser->diploma}}</td>
        <td> {{$q_user->getUser->pg_degree}}</td>
        <td> {{$q_user->getUser->specialty}}</td>
        <td> {{$q_user->survey_start_date}}</td>
        <td> {{$q_user->survey_end_date}}</td>
        <td> {{$q_user->activity_no}}</td>
        <td> {{$q_user->ip_address}}</td>
        @if($answers ?? '')
            @for($i=0;$i<$q_cnt;$i++)
                @if(array_key_exists('answer',$answers[$i]))
                    @if(is_numeric($answers[$i]['answer']))
                        <td> {{ ($answers[$i]['answer'] + 1)}}</td>
                    @else
                        <td> {{ ($answers[$i]['answer'])}}</td>
                    @endif
                @else
                    <td></td>
                @endif
            @endfor
        @endif

        {{-- for generalization --}}
{{--         
        @if($answers ?? '')
            @for($i=0;$i<$q_cnt;$i++)
                while($j < count($answers))
                {

                }  
            @endfor
        @endif --}}

    </tr>
    @endforeach
</table>