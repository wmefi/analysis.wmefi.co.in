@extends('layouts.app')

@section('content')
<?php
$questions_data = json_decode($questions->questions, true);
$answers = array();
$page_no = -1;
?>
<link href="{{asset('frontend/css/onlineexam.css')}}" rel="stylesheet" />

<style>
    .questionnaire p {
        margin-left: 60px !important;
        margin-top: -20px !important;
        margin-bottom: 30px;
    }
    table.qustbl tr {
        display: block !important;
    }
    table.qustbl td {
        width:200px;       
    }
    h3.main_question {
      margin: 15px 0 15px 0;
    }
    
    .hansa-container-course {
        margin-top: 200px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }
</style>

<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>

<div class="col-sm-12"><br>
    <form action="#" method="POST" class="questionnaire">
        {{csrf_field()}}
        <?php
        $i = 0;
        $a = 1;
        $radioinc = 0;
        $answers = 0;
        $count=0;
        ?>
        <div class="span8" style="margin-top: 30px; padding-left: 40px;">
            <h2> {{$questions->survey_name}}</h2>
        </div>
        
        @foreach($questions_data as $indx => $question)
        <span id="qstblocks">
            <ol style="margin: 30px 0px;list-style: none;">
                <li>
                    <?php
                        echo '<h3 class="main_question" style="font-size: 16px;">'.$a++.'. '. strip_tags($question['question']).'</h3>';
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
                                    echo '<li style="margin: 20px 0px;">'
                                    . '<input type="radio"  disabled name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                                    <label id="options" for="radio' . $radioinc . '" >' . $question["options"][$j] . '</label></li>';
                                    continue;
                                }

                                if ($useranswers[$count]->answer == $j) { 
                                    $checked = "checked";
                                } 

                                echo '<li style="margin: 20px 0px;">'
                                . '<input type="radio"  disabled name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                                <label id="options" for="radio' . $radioinc . '" >' . $question["options"][$j] . '</label></li>';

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
        <center>
            <div class="col-sm-12">
                <a href="{{url('landingPage')}}" class="btn btn-primary"><< Back</a>
                <a href="{{url('/printExamSurvey/'.$token)}}" class="btn btn-info">Download and Print</a>
            </div>
        </center>
    </form>
</div>
@endsection