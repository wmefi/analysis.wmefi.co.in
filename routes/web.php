<?php



use Illuminate\Support\Facades\Route;



/*

|--------------------------------------------------------------------------

| Web Routes

|--------------------------------------------------------------------------

|

| Here is where you can register web routes for your application. These

| routes are loaded by the RouteServiceProvider within a group which

| contains the "web" middleware group. Now create something great!

|

*/



//Route::get('/', function () {

//    return view('welcome');

//});

Auth::routes();



Route::get('/', 'Auth\LoginController@showLogin');

Route::post('/login', 'Auth\LoginController@login')->middleware('special_doctor');
Route::get('/getCaptcha', 'otpController@generateCaptcha')->name('getCaptcha');
Route::post('/verifyCaptcha','otpController@verifyCaptcha')->name('verifyCaptcha');

Route::post('/sendOTP','otpController@sendOTP')->name('sendOTP');
Route::get('/verifyOTPForm/{token}','otpController@verifyOTPForm')->name('verifyOTPForm');
Route::post('/verifyOTP','otpController@verifyOTP');

Route::get('/home', 'HomeController@index')->name('home');

// Route::get('/verifyOTPForm/{token}','Auth\ForgotPasswordController@verifyOTPForm')->name('verifyOTPForm');

Route::get('/resendOTP','Auth\ForgotPasswordController@resendOTP');

// Route::post('/verifyOTP','Auth\ForgotPasswordController@verifyOTP');

Route::get('/forgotpasswordform','Auth\ForgotPasswordController@forgotpasswordform');

Route::get('/signupform','Auth\ForgotPasswordController@signupform');

Route::post('/verifymobileexists','Auth\ForgotPasswordController@verifymobileNoExists');

Route::get('/resetform/{token}','Auth\ForgotPasswordController@resetform')->name('resetform');

Route::post('/resetpassword','Auth\ForgotPasswordController@resetpassword');

Route::get('/validateLogin/{token}','DoctorController@autoLoginSpecialDoctor');





// Route::match(['get','post'],'register','DoctorController@register');



// ============================================= Doctor Profile Form ====================================================



Route::get('/specialties/{id}','DoctorController@specialties');

Route::get('/cities/{id}','DoctorController@cities');

Route::match(['get','put'],'update_profile/{token}','DoctorController@updateProfile');

Route::post('/add_profile','DoctorController@addProfile');

Route::get('/profileForm', 'DoctorController@getProfileForm')->name('profileForm');



Route::post('/changePassword','DoctorController@changePassword');





// ======================================================================================================

Route::group(['middleware' => 'kyc'], function() {

    Route::get('/landingPage/{filter?}', 'DoctorController@getLandingPage'); 

    Route::get('/acceptAgreement/{token}', 'ExamController@acceptAgreement');

    Route::get('survey/{survey_guid?}', 'ExamController@attainExam');

    Route::post('/submitPaper', 'ExamController@submitPaper');

    Route::get('/showsurvey/{survey_guid?}','ExamController@showSurvey');

    Route::get('/agreement/{survey_guid?}','ExamController@agreement');

    Route::get('/printagreement/{survey_guid?}','ExamController@printagreement')->name('printagreement');

    Route::get('/printExamSurvey/{survey_guid?}','ExamController@printExamSurvey')->name('printexamsurvey');

    Route::get('/insert_date_of_agreement/{survey_id}','ExamController@insertAgreementDate');

    Route::post('/saveAgreementData/{survey_guid?}', 'ExamController@saveAgreementData');

});

// ============================================= End print Agreement ====================================================



Route::group(['prefix' => 'admin', 'namespace' => 'Admin',], function() {    

    Route::get('', 'Auth\LoginController@showLoginForm')->name('admin.login');

    Route::get('login', 'Auth\LoginController@showLoginForm')->name('admin.login');

    Route::post('login', 'Auth\LoginController@login');

    Route::post('logout', 'Auth\LoginController@logout');



    Route::group(['middleware' => ['auth:admin']], function(){

        Route::get('/downloadPan/{name}', 'SurveyController@downloadPan');

        Route::get('/downloadCheque/{name}', 'SurveyController@downloadCheque');

        Route::get('/downloadVisitingCard/{name}', 'SurveyController@downloadVisitingCard');

        Route::get('/downloadKycDocs/{tokan}', 'SurveyController@downloadKycDocs');

        Route::get('/downloadGstIn/{tokan}', 'SurveyController@downloadGstIn');

    });

    

    Route::group(['middleware' => ['auth:admin','redirect_to_dashboard']], function() {

        Route::get('/dashboard', 'HomeController@index')->name('dashboard');

        Route::get('/manageAdminUsers', 'AdminController@manageAdminUsers')->name('manageAdminUsers');

        Route::get('/admin-datatable-data', 'AdminController@dataTableData');

        Route::match(['post', 'get'], '/addAdmin', 'AdminController@addAdmin');

        Route::match(['put', 'get'], '/updateAdmin/{token}', 'AdminController@updateAdmin');

        Route::delete('/deleteAdmin/{token}', 'AdminController@deleteAdmin');

        

        // ============================================= Manage Co-ordinator ====================================================

        Route::get('/manageCoordinators', 'CoordinatorController@manageCoordinators');

          Route::get('/coordinator-datatable-data', 'CoordinatorController@coordinatorDataTableData');

          Route::delete('/deleteCoordinator/{token}', 'CoordinatorController@deleteCoordinator');

          Route::match(['post', 'get'], '/addCoordinator', 'CoordinatorController@addCoordinator');

          Route::match(['put', 'get'], '/updateCoordinator/{token}', 'CoordinatorController@updateCoordinator');

          Route::get('/maplistcoordinators','CoordinatorController@maplistcoordinator')->name('maplistcoordinators');;

          Route::get('/maplistcoordinator-datatable-data','CoordinatorController@coordinatorsMapListDataTable');

          Route::delete('/deleteCoordinatorMapping/{token}','CoordinatorController@deleteCoordinatorMapping');



          Route::match(['post','get'],'/newdoctors','CoordinatorController@newDoctors');

          Route::get('getNewDoctors','CoordinatorController@getNewDoctors');

        // ============================================= Manage Survey Details =================================================

        Route::get('/manageSurveyDetails', 'SurveyController@manageSurveyDetails')->name('manageSurveyDetails');

        Route::get('/survey-datatable-data', 'SurveyController@dataTableData');

        Route::match(['post', 'get'], '/addSurveyDetails', 'SurveyController@addSurveyDetails');

        Route::match(['put', 'get'], '/updateSurveyDetails/{token}', 'SurveyController@updateSurveyDetails');

        Route::delete('/deleteSurveyDetails/{token}', 'SurveyController@deleteSurveyDetails');

        Route::get('/survey-doctors-list', 'SurveyController@surveyDoctorsList')->name('survey-doctors-list');

        Route::post('/exportSurveyDoctors', 'SurveyController@exportSurveyDoctors');

        Route::post('/exportAllDoctorsSurvey', 'SurveyController@exportAllDoctorsSurvey');

        Route::get('/surveysListExport', 'SurveyController@surveysListExport');

        Route::get('/survey-doctors-datatable-data', 'SurveyController@SurveyDoctorsTableData');



        Route::get('/survey-completed', 'SurveyController@surveysCompletedForm')->name('survey-completed');

        Route::post('/surveysCompleted', 'SurveyController@surveysCompleted');



        // ================================================== Map Survey ====================================================

        Route::get('/paymentUtr', 'MapSurveyController@mapSurvey')->name('paymentUtr');

        Route::get('/mapsurvey-datatable-data', 'MapSurveyController@dataTableData');

        Route::match(['put', 'get'], '/addUTR/{token}', 'MapSurveyController@addUTR');

        Route::delete('/deleteSurveyMap/{token}', 'MapSurveyController@deleteSurveyMap');

        Route::match(['post','get'],'/mapsurveytodoctors','MapSurveyController@mapSurveytoDoctors')->name('mapsurveytodoctors');

        Route::get('/getDoctorsformapping','MapSurveyController@getDoctorsformapping');

        Route::get('/getCoordinatorsformapping','MapSurveyController@getCoordinatorsformapping');

        Route::match(['post','get'],'/mapsurveytocoordinators','MapSurveyController@mapSurveytoCoordinators')->name('mapsurveytocoordinators');;

        Route::post('/getUser','MapSurveyController@getUser');

        Route::post('/mapsurveytouser','MapSurveyController@mapSurveyToUser');



        // ============================================= Manage Users Doctors =================================================

        Route::get('/specialties_/{id}', 'UserController@specialties');

        Route::get('/cities/{id}', 'UserController@cities');

        Route::get('/manageDoctors', 'UserController@manageDoctors')->name('manageDoctors');

        Route::get('/user-datatable-data', 'UserController@dataTableData');

        Route::match(['post', 'get'], '/addDoctor', 'UserController@addDoctor');

        Route::match(['put', 'get'], '/updateDoctor/{token}', 'UserController@updateDoctor');

        Route::delete('/deleteDoctor/{token}', 'UserController@deleteDoctor');

        Route::get('/downloadProfile/{token}', 'UserController@downloadProfile');

        

        // ============================================= Send Email =================================================

        Route::match(['post', 'get'],'/sendEmail', 'EmailController@importUsersView')->name('sendEmail');

        Route::post('/importSendMail', 'EmailController@importAndSendMail');

        

        // ============================================= Import Users =================================================

        Route::match(['post', 'get'],'/importAndMap', 'ImportUserController@importUsersAndMap')->name('import.importAndMap');

        Route::match(['post','get'],'/importSpecialDoctors','ImportUserController@importSpecialDoctors')->name('import.importSpecialDoctors');

        Route::match(['post','get'],'/importPaymentDoctors','ImportUserController@importPaymentDoctors')->name('import.importPaymentDoctors');

        Route::match(['post','get'],'/sendPaymentEmail','ImportUserController@sendPaymentEmail')->name('import.sendPaymentEmail');

        Route::match(['post', 'get'],'/setPassword', 'ImportUserController@setPassword')->name('import.setPassword');

        Route::match(['post', 'get'],'/bulkImport', 'ImportUserController@bulkImport')->name('import.bulkImport');


        //================================================Manage Special Users=========================================

        Route::get('manageSpecialDoctors','SpecialUserController@listSpecialUsers')->name('manageSpecialDoctors');

        Route::get('/specialuser-datatable-data', 'SpecialUserController@dataTableData');

        Route::match(['post', 'get'], '/addSpecialDoctor', 'SpecialUserController@addSpecialDoctor');

        Route::match(['put', 'get'], '/updateSpecialDoctor/{token}', 'SpecialUserController@updateSpecialDoctor');

        Route::delete('/deleteSpecialDoctor/{token}', 'SpecialUserController@deleteSpecialDoctor');

	

	//==================================================Download Exam===============================================

	Route::get('/printExamSurvey/{survey_id}/{user_id}/','SurveyController@printExamSurvey');

        Route::get('/printagreement/{survey_id}/{user_id}','SurveyController@printAgreement');

        Route::get('/skipAgreementSign/{survey_id}/{user_id}','SurveyController@skipAgreementSign');

 

    //=================================Activity Log==================================

    Route::get('/activity_list', 'ActivityLogController@activityList')->name('loglist.activity_list');

    Route::get('/getDoctorName/{survey_id?}', 'ActivityLogController@getDoctorName')->name('getDoctorName');

    Route::get('/filter-doctors-datatable-data', 'ActivityLogController@FilterSurveyDoctorsTableData');



    //=================================Log In Out History==================================



    Route::get('/loginHistory', 'ActivityLogController@getLoginHistory')->name('loginhistorylist');

    Route::get('/login-history-datatable-data', 'ActivityLogController@loginHistoryDataTableData');



    });

});





Route::group(['prefix' => 'coordinator', 'namespace' => 'Coordinator',], function() {

    Route::group(['middleware' => 'redirect_to_dashboard'], function() {

        Route::get('/dashboard', 'HomeController@index');

        Route::get('/doctor-profile-list','HomeController@profilelist')->name('coordinator.doctor-profile-list');;

        Route::get('/doctorprofile-datatable-data','HomeController@doctorProfileDataTable');

        Route::get('/viewprofile/{token}','HomeController@viewProfile');

        Route::post('/paymentApproval/{token}', 'HomeController@paymentApproval');

    });

});





