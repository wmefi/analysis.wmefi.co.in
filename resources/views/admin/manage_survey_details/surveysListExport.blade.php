<table>
    <tr>
        <th><strong> Survey ID</strong></th>
        <th><strong> Survey Name</strong></th>
        <th><strong> Survey Start Date</strong></th>
        <th><strong> Survey End Date</strong></th>
    </tr>
    @foreach($surveyData as $key => $value)
    <tr>
        <td> {{$value->survey_id}}</td>
        <td> {{$value->survey_name}}</td>
        <td> {{$value->survey_start_date}}</td>
        <td> {{$value->survey_end_date}}</td>
    </tr>
    @endforeach
</table>