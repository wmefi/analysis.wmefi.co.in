<?php $__env->startSection('content'); ?>
<?php
$questions_data = json_decode($questions->questions, true);
$answers = array();
$page_no = -1;
$total_qts = count($questions_data);
?>
<link href="<?php echo e(asset('frontend/css/onlineexam.css')); ?>" rel="stylesheet" />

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
        margin-top: 220px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }
</style>

<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice"></div>
    </div>
</div>


<div class="col-sm-12"><br>
    <form action="<?php echo e(url('submitPaper')); ?>" method="POST" class="questionnaire" id="questionnaire">
        <?php echo e(csrf_field()); ?>

        <input type="hidden" name="userId" value="<?php echo e($userId); ?>" />
        <input type="hidden" name="guid" value="<?php echo e($guid); ?>" />
        <?php
        $i = 0;
        $a = 1;
        $radioinc = 0;
        $qtno = 0;
        $pageClass = $pageCnt = 0;
        ?>
        <!--
        <div class="span8" style="text-align:right;margin-top: 10px;margin-right:50px;">
            <h5>  Questions Attended <span class="curr_var "> <strong><?php echo e($a); ?></strong></span> OF <span class="total_var"><strong> </strong></span></h5>
        </div>
        <br>
        -->
        <?php $__currentLoopData = $questions_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indx => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <span id="qstblocks">
            <ol style="margin: 30px 50px;list-style: none;">
                <li class="pg<?php echo e($pageClass); ?>">
                    <?php
                        echo '<h3 class="main_question" style="font-size: 16px;">'.$a++.'. '. strip_tags($question['question']).'</h3>';
                    ?>
                    <input type="hidden" name="qts[<?php echo $i; ?>][qt]" value="<?php echo $i; ?>" >
                    <ul style="list-style: none;">
                        <?php if(array_key_exists("type", $question)): ?>
                           <?php
                                $z = 0;
                                $checked = false;

                                echo  '<li style="margin: 20px 0px;">'
                                . '<input type="text" style="width:90%; border-style: ridge; text-align: left;" class="opt'.$qtno.' txt " name="qts[' . $i . '][answer]" id="radio' 
                                . $radioinc . '" id="test1" placeholder="Type your answer here">';
                                
                                $z++;
                                $radioinc++;
                                    
                                $qtno++;
                            ?>
                        <?php else: ?>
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
                        <?php endif; ?>
                </li>
            </ol>  
        </span>
        <?php $i++; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <ul style="list-style:none;">
            <li class="submit_btn">
                <input type="submit" name="sbtcomplete" id="sbtcomplete" class="btn btn-success sbtcomplete exam_btn" value="Save &amp; Submit">
            </li>
        </ul>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
<script type="text/javascript">
    $(document).ready(function()
    {
        let total_qts = <?php echo e($total_qts); ?>;
        $(".sbtcomplete").on("click", function(e) {
            e.preventDefault();

            let all_checked = $('input.option:checked', "li[class^='pg']").length;

            $("li[class^='pg']").each(function() {
                if($('input.option:checked', this).length == 0)
                    $(this).parent().css('border', '1px solid red');
                else
                    $(this).parent().css('border', 'none');
            });
            
            if(total_qts == all_checked)
                $("form#questionnaire").submit();
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/exam.blade.php ENDPATH**/ ?>