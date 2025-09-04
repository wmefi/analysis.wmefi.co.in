<!DOCTYPE HTML>
<html>

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>{{ config('settings.APP_NAME') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Free HTML5 Website Template by freshdesignweb.com" />
        <meta name="keywords" content="free website templates, free html5, free template, free bootstrap, free website template, html5, css3, mobile first, responsive" />
        <meta name="author" content="freshdesignweb.com" />
    </head>

    <body>

        <nav class="hansa-nav" role="navigation">
            <div class="hansa-container">
                <div class="row">
                    <div class="col-sm-2 col-xs-12">
                        <div id="hansa-logo" style="text-align: center;">
                            <img src="{{public_path('frontend/images/logo.jpg')}}"></a></div>
                    </div>
                </div>

            </div>
        </nav>

        <div id="page">
            <?php
                $questions_data = json_decode($questions->questions, true);
                $answers = array();

                //below is the code of agreement date format
                if(!is_null($agreementData->agreement_date))
                {
                    list($year,$month,$day)=explode('-',$agreementData->agreement_date);
                    $day = ltrim($day, "0"); 
                    $ends = array('th','st','nd','rd','th','th','th','th','th','th');
                    if ((($day % 100) >= 11) && (($day%100) <= 13))
                        $day = $day. 'th';
                    else
                        $day = $day. $ends[$day % 10];

                    
                    $month = date("F", mktime(0, 0, 0, $month, 10));
                }
            ?>


        <style>
            *{ font-family: DejaVu Serif !important;font-size: 15px}    
        </style>

        <div class="col-sm-12"><br>
            <?php
                $i = 0;
                $a = 1;
                $radioinc = 0;
                $answers = 0;
                $count=0;
            ?>
            <table style="width:100%">
                <tr><td style="width:20%;vertical-align: top;"><strong>Name</strong></td><td> : {{$userdata->name}}</td></tr>
                <tr><td style="width:20%;vertical-align: top;"><strong>Address</strong></td><td> : {{$userdata->address}}</td></tr>
                <tr><td style="width:20%;vertical-align: top;"><strong>Email ID.</strong></td><td> : {{$userdata->email}}</td></tr>
                <tr><td style="width:20%;vertical-align: top;"><strong>MCI Redg No.</strong></td><td> : {{$userdata->mci_no}}</td></tr>
                <tr><td style="width:20%;vertical-align: top;"><strong>Survey Name</strong></td><td> : <label>{{$questions->survey_name}}</label></td></tr>
            </table>
            <hr>
            @foreach($questions_data as $indx => $question)
                <span id="qstblocks">
                    <ol style="margin: 20px 0px;list-style: none;">
                        <li>
                            <?php
                                echo $a++; 
                                echo ")\t";
                                echo strip_tags($question['question']);                    
                            ?>
                            <input type="hidden" name="qts[<?php echo $i; ?>][qt]" value="<?php echo $i; ?>" >
                            <ul style="list-style: none;">
                                @if(array_key_exists("type", $question))
                                    <?php
                                        $z = 0;
                                        $checked=false;                       
                                        echo '<label><b>Answer:</b> '. $useranswers[$i]->answer .'</label>';
                                        $z++;
                                        $radioinc++;
                                        $checked = "";
                                        $count++;
                                    ?>
                                @else
                                    <?php
                                        $z = 0;
                                        $checked=false;
                                        for ($j = 0; $j < count($question['options']); $j++) {
                                        
                                            if(!property_exists($useranswers[$count],'answer'))
                                            {
                                                echo '<li style="margin: 10px 0px;">'
                                                . '<input type="radio" class="form-check-input" name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                                                <label id="options" for="radio' . $radioinc . '" >' . htmlspecialchars($question["options"][$j]) . '</label></li>';
                                                continue;
                                            }
                                        
                                            if ($useranswers[$count]->answer == $j) { 
                                                $checked = "checked";
                                            } 
                                
                                            echo '<li style="margin: 10px 0px;">'
                                            . '<input type="radio" class="form-check-input" name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                                            <label id="options" for="radio' . $radioinc . '" >' . htmlspecialchars($question["options"][$j]) . '</label></li>';
                                            
                                            $z++;
                                            $radioinc++;
                                            $checked = "";
                                        }
                                        $count++;
                                    ?>
                                @endif
                            </ul>
                        </li>
                    </ol>  
                </span>
            <?php $i++; ?>
            @endforeach
            </ol> <br>
            <table style="width:100%;">
                <tr>
                    <td style="width: 50%">
                        <div class="col-md-12" style="text-align: center;">
                            <p>For Dr. {{$userdata->name}}</p>
                            @if($agreementData->signature)
                            <br>
                                <img src="data:image/png;base64,{{ base64_encode(file_get_contents('digitalsignatures/'.$agreementData->signature)) }}" style="width: 170px; height: 60px;" />                           
                            @else
                            <br><br>
                            @endif
                            <p style="font-size: 14px;">
                                Signature
                            </p>
                            <p>Date :@if(!is_null($agreementData->agreement_date)) {{(isset($day) ? $day  : '___')}} {{(isset($month) ? $month  : '___')}} {{(isset($year) ? $year  : '___')}}  @else {{'__________________'}} @endif</p>
                        </div>                                   
                    </td>
                    <td style="width: 50%"></td>
                </tr>
            </table>
        </div>
    </div>
    </body>
</html>