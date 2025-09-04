@extends('layouts.app')

@section('content')
<?php
$questions_data = json_decode($questions->questions, true);
$answers = array();
$page_no = -1;
//if ($d_answers->answers) {
//    $answers = json_decode($d_answers->answers, true);
//}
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
</style>

<div class="hansa-container-course" style="margin-top:103px">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>


<div class="col-sm-12"><br>
    <form action="{{url('submitPaper')}}" method="POST" class="questionnaire">
        {{csrf_field()}}
        <input type="hidden" name="userId" value="{{$userId}}" />
        <input type="hidden" name="guid" value="{{$guid}}" />
        <?php
        $i = 0;
        $a = 1;
        $radioinc = 0;
        $qtno = 0;
        ?>
        <div class="span8" style="text-align:right;margin-top: 10px;margin-right:50px;">

            <h5>  Questions Attended <span class="curr_var "> <strong>{{$a}}</strong></span> OF <span class="total_var"><strong> </strong></span></h5>
        </div>
        <br>
        @foreach($questions_data as $indx => $question)

        <span id="qstblocks">
            <ol style="margin: 30px 50px;list-style: none;">
                <li>
                    <?php
                    echo $a++;
                    echo html_entity_decode($question['question']);
                    ?></b>
                    <input type="hidden" name="qts[<?php echo $i; ?>][qt]" value="<?php echo $i; ?>" >
                    <ul style="list-style: none;">
                        @if(array_key_exists("type", $question))
                           <?php
                                $z = 0;
                                $checked = false;
//                                $lindx = array_search($indx, array_column($answers, 'qt'));  
//                                $page_no = $answers[$lindx]['qt'];
                                
                                    echo  '<li style="margin: 20px 0px;">'
                                    . '<input type="text" style="width:90%; border-style: ridge; text-align: left;" class="opt'.$qtno.' txt " name="qts[' . $i . '][answer]" id="radio' 
                                    . $radioinc . '" id="test1" placeholder="Type your answer here">';
                                    
                                    $z++;
                                    $radioinc++;
                                    
                                $qtno++;
                            ?>
                        @else
                            <?php
                            $z = 0;
                            $checked = false;
                            for ($j = 0; $j < count($question['options']); $j++) {
                                $lindx = array_search($indx, array_column($answers, 'qt'));
                                if ($lindx !== false && ($answers[$lindx]['answer'] == $j)) {
                                    $checked = "checked";
                                    $page_no = $answers[$lindx]['qt'];
                                } else {
                                    $checked = false;
                                }
                                echo '<li style="margin: 20px 0px;">'
                                . '<input type="radio" class="opt'.$qtno.' option" name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                                <label id="options" for="radio' . $radioinc . '" >' . $question["options"][$j] . '</label></li>';
                                $z++;
                                $radioinc++;
                            }
                            $qtno++;
                            ?>
                        @endif

                        <li class="submit_btn">
                            <button type="button" class="btn btn-default previous exam_btn" style="display: none;">Previous</button>
                            <button type="button" class="btn btn-default skip exam_btn">Skip</button>
                            <button type="button" class="btn btn-default next exam_btn">Next</button>
                            {{-- <button type="button" class="btn btn-default last_page exam_btn">View Last Question</button> --}}
                            <input type="submit" name="sbtcomplete" id="sbtcomplete" class="btn btn-success sbtcomplete exam_btn" value="Save &amp; Submit">
                        </li>
                    </ul>
                </li>
            </ol>  
        </span>

        <?php $i++; ?>
        @endforeach
    </form>


</div>
@endsection
@section('custom_js')
<script>
    $(document).ready(function ($) {

        var currentrow = 0;
        var prevrow = 0;
        $('span#qstblocks > ol > li').hide();
        $(".sbtcomplete").hide();
        $('span#qstblocks > ol > li:eq(0)').show();
        $("button.next").prop('disabled',true)
        var numberOfPages = $('span#qstblocks > ol > li').length / 1;
        numberOfPages = numberOfPages.toFixed();
        $('.total_var strong').text(numberOfPages);

<?php if (isset($page_no) != "" && $page_no != -1) { ?>
            var currentrow = "{{$page_no}}";

            $('span#qstblocks > ol > li:eq(' + currentrow + ')').show();
            if (currentrow != 0) {
                $('span#qstblocks > ol > li:eq(' + prevrow + ')').hide();
                $("button.previous").show();
            }


            if (currentrow == numberOfPages - 1) {
                $("span").show();
                $("button.next").hide();
                $("button.previous").show();
                $(".sbtcomplete").show();
                $(".last_page").hide();
            }
<?php } ?>

        $('.curr_var strong').text(+currentrow + 1);

        //Code For Next Button

        $(".next").click(function () {
            var values = null;
            var type = $($("input[name='qts[" + currentrow + "][answer]']")).attr('type');
            if(type == "text"){
                values = $("input[name='qts[" + currentrow + "][answer]']").val();
            }else{
                values = $("input[name='qts[" + currentrow + "][answer]']:checked").val();                
            }
            
            if (values != undefined) {

                $(document).find(".hansa-loader").addClass("loading");
                let anser_obj = {answers: {}, guid: "{{$guid}}"};
                anser_obj.answers.qt = currentrow;
                anser_obj.answers.answer = values;

                $.ajax({
                    type: 'POST',
                    headers: {
//                        "_token": "{{ csrf_token() }}",
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: anser_obj,
                    url: "{{url('submitPaper')}}",
                    success: function (data) {
                        if (data.status) {
                            currentrow++;

                            $("button.previous").show();
                            prevrow = ((+currentrow) - 1);

                            $('.curr_var strong').text(((+currentrow) + 1));
                            $('span#qstblocks > ol > li:eq(' + currentrow + ')').show();

                            $('span#qstblocks > ol > li:eq(' + prevrow + ')').hide();
                            // $('table#qstblocks > tbody > tr:eq(' + currentrow  + ')').show();
                            if (currentrow != "1") {
                                $("button.previous").show();
                                $("span").show();
                            }

                            // check if next page button is necessary (not on last page)
                            if (currentrow == numberOfPages - 1) {
                                $("span").show();
                                $("button.next").hide();
                                $("button.previous").show();
                                $(".sbtcomplete").show();
                                $(".last_page").hide();
                                $('.skip').hide();
                            }

                            if($('.opt'+currentrow).is(':checked'))   
                            {
                                $("button.next").prop('disabled',false);
                                $(".skip").prop('disabled',true);
                            } 
                            else{
                                $("button.next").prop('disabled',true);
                                $(".skip").prop('disabled',false);
                            }
                           
                        }
                        $(document).find(".hansa-loader").removeClass("loading");
                    }
                });
            }
        });


        //Code For Previous Button
        $(".previous").click(function () {
            currentrow--;
    
            if($('.opt'+currentrow).is(':checked'))   
            {
                $(".skip").prop('disabled',true);
                $("button.next").prop('disabled',false);
            } 
            else{
                $(".skip").prop('disabled',false);
                $("button.next").prop('disabled',true);
            }

            $('.skip').show();
            $("button.next").show();
            $(".last_page").show();
            prevrow = ((+currentrow) + 1);
            $('.curr_var strong').text(prevrow);
            $('span#qstblocks > ol > li:eq(' + currentrow + ')').show();
            $('span#qstblocks > ol > li:eq(' + prevrow + ')').hide();
            if (prevrow == "1") {
                $("button.previous").hide();
                $("span").show();
            }
            // check if next button is necessary (not on last page) 
            if (prevrow < numberOfPages) {
                $("button.next").show();
                $("span").show();
            }
            // code to hide submit button on previous btn click (except last page)
            if (prevrow === numberOfPages - 1) {
                $(".sbtcomplete").hide();
                $("span").show();
            }
        });

        //Code For Last Button    
        $(".last_page").click(function () {
            var last = numberOfPages - 1;
            $('span#qstblocks > ol > li:eq(' + last + ')').show();
            $("button.previous").show();
            $("button.next").hide();
            $(".sbtcomplete").show();
            $(".last_page").hide();
            $('span#qstblocks > ol > li:eq(' + currentrow + ')').hide();
            currentrow = last;

            $('.curr_var strong').text(((+currentrow) + 1));
        });

        //Code for Skip button
        $(".skip").click(function () {
            currentrow++;
           
            if($('.opt'+currentrow).is(':checked'))   
            {
                $(".skip").prop('disabled',true);
                $("button.next").prop('disabled',false);
            } 
            else{
                $(".skip").prop('disabled',false);
                $("button.next").prop('disabled',true);
            }
            
            $("button.previous").show();
            prevrow = ((+currentrow) - 1);
            $('.curr_var strong').text(((+currentrow) + 1));
            $('span#qstblocks > ol > li:eq(' + currentrow + ')').show();      
            $('span#qstblocks > ol > li:eq(' + prevrow + ')').hide();

            // $('table#qstblocks > tbody > tr:eq(' + currentrow  + ')').show();
            if (currentrow != "1") 
            {
                $("button.previous").show();
                $("span").show();
            }

            if (currentrow == numberOfPages - 1) {
                $("span").show();
                $('.skip').hide();
                $("button.previous").show();
                $(".sbtcomplete").show();
                $(".last_page").hide();
                $("button.next").hide();
            }      

        });

        $(".option").click(function () {
           $("button.next").prop('disabled',false);
           $(".skip").prop('disabled',true);
        });
        
        $(".txt").on("keyup", function() {
            $("button.next").prop('disabled',false);
            $(".skip").prop('disabled',true);
                if( $(".txt").val() == '') {
                $("button.next").prop('disabled',true);
            }
        });
        

    });

</script>
@endsection