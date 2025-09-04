<!DOCTYPE HTML>
<html>

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?php echo e(config('settings.APP_NAME')); ?></title>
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
                        <div id="hansa-logo">
                            <center><img src="<?php echo e(public_path('frontend/images/logo.jpg')); ?>"></a></center>
                        </div>
                    </div>
                </div>

            </div>
        </nav>

        <div id="page">

    <?php
        $questions_data = json_decode($questions->questions, true);
        $answers = array();
        $page_no = -1;
    ?>
<style>
    .questionnaire p {
        margin-left: 60px !important;
        margin-top: -20px !important;
        margin-bottom: 20px;
    }
    table.qustbl tr {
        display: block !important;
    }
    table.qustbl td {
        width:200px;       
    }
    *{ font-family: DejaVu Serif !important;}
</style>

<div class="hansa-container-course" style="margin-top:103px">
    <div class="row">
        <div class="col-md-12 medical-practice"></div>
    </div>
</div>

<div class="col-sm-12"><br>
        <?php
        $i = 0;
        $a = 1;
        $radioinc = 0;
        $answers = 0;
        $count=0;
        ?>
        <div class="span8">
            <h3> <center><?php echo e($questions->survey_name); ?></center></h3>
        </div>
        <br>
        <?php $__currentLoopData = $questions_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indx => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <span id="qstblocks">
            <ol style="margin: 10px 0px;list-style: none;">
                <li>
                    <?php
                    echo $a++; 
                    echo ")\t";
                    echo strip_tags($question['question']);
                    
                    ?>
                    <input type="hidden" name="qts[<?php echo $i; ?>][qt]" value="<?php echo $i; ?>" >
                    <ul style="list-style: none;">
			<?php if(array_key_exists("type", $question)): ?>
                            <?php
                                    $z = 0;
                                    $checked=false;                       

                                            echo '<label><b>Answer:</b> '. $useranswers[$i]->answer .'</label>';

                                            $z++;
                                            $radioinc++;
                                            $checked = "";

                                    $count++;
                            ?> 

			<?php else: ?>
                        <?php
                        $z = 0;
                        $checked=false;
                        for ($j = 0; $j < count($question['options']); $j++) {
                        
                            if(!property_exists($useranswers[$count],'answer'))
                            {
                                echo '<li style="margin: 20px 0px;">'
                                . '<input type="radio" class="form-check-input" name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                                <label id="options" for="radio' . $radioinc . '" >' . htmlspecialchars($question["options"][$j]) . '</label></li>';
                                continue;
                            }
                        
                            if ($useranswers[$count]->answer == $j) { 
                                $checked = "checked";
                            } 
                        
                            echo '<li style="margin: 20px 0px;">'
                            . '<input type="radio" class="form-check-input" name="qts[' . $i . '][answer]" id="radio' . $radioinc . '" id="test1" name="radio-group"  value="' . $j . '" ' . $checked . '>
                            <label id="options" for="radio' . $radioinc . '" >' . htmlspecialchars($question["options"][$j]) . '</label></li>';
                            
                            $z++;
                            $radioinc++;
                            $checked = "";
                        }
                        $count++;
                        ?>
			<?php endif; ?>
                       
                    </ul>
                </li>
            </ol>  
        </span>
        <?php $i++; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
    </body>
</html><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/printExamSurvey.blade.php ENDPATH**/ ?>