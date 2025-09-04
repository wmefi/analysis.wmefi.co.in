<?php $__env->startSection('content'); ?>

<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>
<?php
$day = date('jS');
$month = date('F');
$year = date('Y');
?>

<div id="hansa-blog">
    <form id="myForm" class="form-horizontal row-fluid"  action="<?php echo e(url('/saveAgreementData/'.$token)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>  
        <input name="signature" type="hidden" id="custId"> 

    <div class="hansa-container mb-container">
        <div class="row">
            <div class="col-md-12 text-center hansa-heading">
                <h2>Participant Agreement (Terms & Conditions)</h2>
            </div>
        </div>
    </div>
    <div class="row row-paading">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <div class="left-col" style="text-align: justify;">

                <p>
                    This Participant Agreement (“Agreement”) entered into on this <?php echo e((isset($day) ? $day  : '___')); ?> day of <?php echo e((isset($month) ? $month  : '___')); ?>, <?php echo e((isset($year) ? $year  : '___')); ?>

                    by and between <?php echo e(config('settings.APP_NAME')); ?> having its registered 
                    office at No.73, 7th floor, Kalpataru Avenue opp. ESIC Hospital, Akruli Road, Kandivali (East), Mumbai - 400 101
                    (hereinafter referred to as “The Company,” which expression unless repugnant to the context or meaning thereof shall deem to include their respective successors and assigns) of the One Part.
                </p>
                <p class="" style="text-align: center"><strong>And</strong></p>

                <p class="">
                    Dr. <?php echo e(auth()->user()->name); ?> , an adult, Indian Inhabitant residing at ___________________________, <?php echo e(auth()->user()->state); ?>,
                    (hereinafter referred to as “The Participant”) of the Second Part.<br/>
                    The Company and the Participant may hereinafter be individually referred as “Party” and collectively as “Parties” to this Agreement.

                </p>

                <p class="" style="text-align: center"><strong>WHEREAS</strong></p>
                <ol class="" type="A">
                    <li>
                        The Company inter alia is engaged in the business of providing services such as Weston Medical Education Foundation Of India programs, conducting surveys, etc.
                    </li>
                    <li>
                        The Company is conducting a marketing survey titled “<?php echo e($survey_name); ?>”. with the primary objective of understanding <?php echo e($survey_name); ?>.
                    </li>
                    <li>
                        The Participant has volunteered to participate in this survey by providing his valuable time, knowledge and experience in filling out the questionnaire provided by the company on the terms as set forth below.
                    </li>
                </ol>
                <br/>

                <ol class="">
                    <p class=""><strong>THE PARTIES WISH TO ENTER INTO THIS AGREEMENT ON THE TERMS AND CONDITIONS HERE IN:</strong></>
                        <br/>
                    <li>The Company engages the Participant in his/her professional capacity and not as a representative or delegate of any other body from
                        the date of this Agreement, unless such appointment is terminated by either, the Company or the Participant upon written notice to
                        the other Party, without assigning any reason. It is agreed and understood that the obligations regarding confidentiality, 
                        representations and warranties set out herein and compliance with law, shall survive the termination of this agreement.</li>
                    <li>The Participant agree to preserve the confidentiality and proprietary rights vested in all information discussed, shared and 
                        provided by the Company’s representative and by his/her participation in the survey and as may be required to be maintained by
                        or under law.</li>
                    <li>
                        The Participant agrees to partake in the survey and has expressed his willingness to devote his time to understand the Purpose of the survey being conducted.
                        The Participant shall submit answers to all the questions in the questionnaire with accuracy, reliability and clarity keeping with the true spirit of 
                        the Purpose of the survey. Provide his/her expertise and knowledge to the Company in the therapeutic area. The Participant will advise, educate, consult and
                        update the Company in its effort towards proper diagnosis, treatment and management of the disease, by suggesting new areas for development and other related areas.
                    </li>
                    <li>
                        The Participant represent that he/she is under no obligation which is inconsistent with this Agreement and that the Participant will not enter into any agreement 
                        with a third party, the terms of which may be inconsistent with this Agreement. The Participant undertakes that to the best of his/her knowledge, his/her participation
                        pursuant to this Agreement shall not present a conflict of interest with existing or future work or commitments undertaken by the Participant on behalf of third parties.
                        The Participant will have no influence whatsoever, in context with the content of this Agreement for the prescription or promotion of any product manufactured by the Company.
                        Nevertheless, nothing herein prevents the Participant from working with any third party, company or organization. The Participant confirms that he/she has apprised himself/herself of all permits,
                        licenses and consents required under applicable laws for participating and performing the activities in strict compliance with all laws, rules, regulations, notifications and guidelines as may be
                        applicable from time to time.
                    </li>
                    <li>In consideration of the participant providing his valuable time, effort and knowledge by partaking  in the survey,  the Company will  compensate the  participant
                        Rs ___________  /- for the service rendered. It is further acknowledged that no
                        other monies of whatever kind of nature, other than as aforestated shall be paid by the Company to the participant, for whatever reason.                                                                                 
                    </li>
                    <li>
                        The payments referred to above are full and complete compensation for all obligations assumed under this Agreement. The Participant agrees that he/she shall be
                        responsible for paying any personal taxes or income taxes, if any, pursuant to this Agreement.
                    </li>
                    <li>
                        The Participant consents to the Company holding and processing, both manually and electronically, all data that the Company may collect regarding the Participant for 
                        the purpose of administering and managing the Company’s business and the Company and/or its group companies may collect, maintain, use and/or disclose his/her personal
                        information, including without limitation his/her name, his/her specialist practice area, and the value of any payment or benefit in kind that 
                        the Participant receives hereunder, such as fees, travel and accommodation or the expenses related to the Agreement.
                    </li>
                    <li>The Participant shall keep any information or data including that of a personal nature,
                        which are disclosed to, or acquired by the Participant, orally or otherwise, 
                        directly or indirectly from the Company, and or from the other participants,
                        as confidential and the Participant agrees that the Participant will not disclose the same to third parties by publication or otherwise or use the same in any manner that is derogatory in nature than for any purpose. These obligations of confidentiality and non-use shall not apply to information and data which the Participant can show were already known to the Participant, information and data which are or become part of the public domain through no fault of the Participant and which are given to Participant by a third party who has a right to do so. The provisions of this clause will survive termination of this Agreement.
                    </li>
                    <li>
                        The Participant agrees and undertakes not to assign or delegate this Agreement or the activity of filling in the questionnaire for the Survey to a third party or his compounders, nurses secretary or assistants.
                    </li>
                    <li>
                        The Participant confirm that he/she shall not, at any time during the subsistence of this Agreement, infringe or violate or interfere with any patent, copyright, database right, design, trade secret, trademark and/or any intellectual property right and/or property right and/or any other rights available to or vested in any third party(ies).
                    </li>
                    <li>
                        The Participant agrees and acknowledges that in the course of discussion and participation in the Survey, any and all ideas, concepts, information, analyses, reports, brochures, handouts, documents or other work-product developed, generated or compiled shall be the property of the Company and shall be returned to the Company upon request or early termination of this Agreement. The Company will be fully entitled to use any and all ideas or suggestions and data received, created or generated during the Survey.
                    </li>
                    <li>
                        The Participant agrees to comply with all such applicable laws, and regulations in exercising their rights or performing his/her obligations under this Agreement including any other guidance or notification issued by any recognized body governing the ethics of Doctors which generally prohibits the promise, payment or giving of anything of value either directly or indirectly to any government official for the purposes of obtaining or retaining business or any improper advantage. The Participant also confirm that no payments which Participant may receive by any third parties to this Agreement will be used directly or indirectly to offer, pay, promise, give, or authorize payment of money or anything of value to any governmental or public official for the purpose of influencing any act or decision of such public official in his or her official capacity. The Participant agrees to indemnify and keep indemnified the Company and its Directors, officers and employees, in respect of breach of his/her obligations under this Agreement and or for non-compliance of all applicable laws pursuant to this Agreement herein.
                    </li>
                    <li>
                        The Participant admits and acknowledges that the Participant relationship with the Company a under this Agreement, is as an independent contractor and that there exists no relationship of employer and employee, partnership, joint venture, franchise or relationship of principal and agent between the Participant and the Company. Neither Party shall have any right or authority whatsoever to represent or bind the other Party in any way.
                    </li>
                    <li>
                        If any provision of this Agreement is held invalid by a court of competent jurisdiction, the remaining provisions shall nonetheless be enforceable according to the terms of thisAgreement
                    </li>
                    <li>
                        The Participant confirms that he/she is permitted under applicable laws, regulations and MCI guidelines to execute this Agreement and to participate in the Surveys conducted by the Company as contemplated herein.
                    </li>
                    <li>
                        The Participant believes that the Participants’ engagement as mentioned under this Agreement is permitted under Indian Medical Council, (Professional Conduct, Etiquette and Ethics) Regulation, as amended and updated from time to times. However in the event that the Medical Council of India or such other statutory Authority should issue new guidelines/circulars which may warrant modification/amendment/termination of this Agreement, either Party would be free to do so in order to abide by the new guidelines. The Participant would not hold the Company liable in any manner whatsoever for any damages, financial otherwise, which may result because of the above stated reasons.
                    </li>
                    <li>
                        This Agreement will be governed in all respects by Indian law and the parties hereby submit to the exclusive jurisdiction of the courts in Mumbai.
                    </li>
                    <li>
                        No person or entity other than the Participant is or shall be entitled to bring any action to enforce any provision of this Agreement, as a third party beneficiary or otherwise.
                    </li><br>
                    <p class="q_terms" style="font-size: 14px">
                        IN WITNESS WHEREOF, the Parties have caused this Agreement to be executed on the date mentioned herein above.<br>
                    </p>
                </ol> <br>
                <div>
                    <div class="col-md-4" style="margin-left: 180px;">
                        <p class="q_terms" style="font-size: 14px">
                            For <?php echo e(config('settings.APP_NAME')); ?><br>                        
                        </p>
                        <img src="<?php echo e(asset('frontend/images/signature.png')); ?>" style="margin-top: 2px;">

                        <p class="q_terms" style="font-size: 14px; margin-top: 8px;margin-left:25px;">                        
                        <p style="font-size: 14px; margin-left:28px;">Signature<br></p> 
                        <p style="font-size: 14px; margin-left:7px;"> Dr.  Prasad   Vadde <br></p> 
                        <p style="font-size: 14px; margin-left:-40px;"> General Manager – Medical Affairs</p>
                        </p>
                    </div>                    

                    <div class="col-md-4" style="margin-left: 160px;">
                        <p class="q_terms" style="font-size: 14px">
                            For ___________________<br>                        
                        </p>
                        <br>
                        <br>
                        <br>
                        <p class="q_terms" style="font-size: 14px; margin-top: 8px;margin-left:25px;">                        
                        <p style="font-size: 14px; margin-left:20px;">Signature & Stamp<br></p>
                        </p>
                    </div>
                </div>
                <div>
                    <div class="col-md-6" style="margin-left: 180px;">
                        <p class="q_terms" style="font-size: 14px">
                            Date :__________________<br>                        
                        </p>
                    </div>  
                    <div class="col-md-4" style="margin-left: -35px;">
                        <p class="q_terms" style="font-size: 14px">
                            Date :__________________<br>                        
                        </p>
                    </div>
                </div>
                
                
                
            </div>
        </div>
                
        <div class="col-sm-12">        
            <label>
                <input id="accept" class="accept filled-in" name="accept" type="checkbox" value="1">
                <span style="margin-left: 130px;">Check here to indicate that you have read and agree to the terms & conditions of Participant Agreement to take part in the survey on <?php echo e($survey_name); ?></span>        
            </label>
            <?php $__errorArgs = ['accept'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class="messages">
                <p class="text-danger error"><?php echo e($message); ?></p>
            </span>
           <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        
        
        <div class="col-md-1"></div>
    </div>   
            
</div>  
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Digital Signature (Doctor)</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                         <canvas id="signature-pad"  class="signature-pad"  width="620" height="160">
                             Get a better browser.
                         </canvas>
                         <?php $__errorArgs = ['signature'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                         <span class="messages">
                             <p class="text-danger error"><?php echo e($message); ?></p>
                         </span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                     </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button class="btn btn-default" id="clear">Clear</button>
                    </div>
                </div>
            </div> 
        <center>
            <a id="submit" href="<?php echo e(url('/survey/'.$token)); ?>">
                <button id="my_button" class="submit btn btn-info" title="Check Accept Terms & Conditions To Proceed.">Accept & Proceed to Survey</button>
            </a>
        </center>    
</form> 
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_css'); ?>
<style>
    input{
        width: 45%;
        min-width: 10px;
    }
    #signature-pad {
        border: 2px dotted #CCCCCC;
        border-radius: 15px;
        cursor: crosshair;
    }
    
    .hansa-container-course {
        margin-top: 150px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }  
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('custom_js'); ?>
<!--<script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>-->
<script>
    (function loadDigitalSignature(){
        var surveyId = <?php echo $survey_id; ?>;
        var body = document.getElementsByTagName('body')[0];
        var script = document.createElement('script');
        script.type = 'text/javascript';
////            script.src = 'https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js';        //web online cdn link
            script.src = "<?php echo e(asset('frontend/js/signature_pad.min.js')); ?>";        //offline cdn file link present in our project
            body.appendChild(script);

            script.addEventListener('load', (event) => {
                var signaturePad = new SignaturePad(document.getElementById('signature-pad'), {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(0, 0, 0)'
                });
                var saveButton = document.getElementById('save');
                var cancelButton = document.getElementById('clear');
                var continueButton = document.getElementById('my_button');

                continueButton.addEventListener('click', function (event) {
                    var data = signaturePad.toDataURL('image/png');
                    event.preventDefault();
                    if (signaturePad.isEmpty()) {
                        document.getElementById("custId").value = "";
                        document.getElementById("myForm").submit();
                    }
                    else{
                        document.getElementById("custId").value = data;
                        document.getElementById("my_button").disabled = true;
                        document.getElementById("myForm").submit();
                    } 
                // Send data to server instead...
                });

                cancelButton.addEventListener('click', function (event) {
                event.preventDefault();
                signaturePad.clear();
                });
            });
    })();    
    
</script>

<script type="text/javascript">
    $(document).ready(function ($) {
        $('#submit').attr("disabled","disabled");
        $('#my_button').attr("disabled","disabled");

            $(function() {
                $('#accept').click(function() {
                    if ($(this).is(':checked')) {
                        $('#submit').removeAttr('disabled');
                        $('#my_button').removeAttr('disabled');
                    } else {
                        $('#submit').attr('disabled', 'disabled');
                        $('#my_button').attr('disabled', 'disabled');
                    }
                });
            });

        jQuery("#accept").on("click", function () {
            if ($(this).is(":checked")) {
                jQuery.ajax({
                url: '/insert_date_of_agreement/'+"<?php echo e($survey_id); ?>"
                });
            } 
        });
        
    });
    
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/showAgreement.blade.php ENDPATH**/ ?>