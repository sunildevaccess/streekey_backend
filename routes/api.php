<?php
use Illuminate\Http\Request;

/*

|----------------------- ---------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
  


Route::middleware('auth:api')->get('/user', function (Request $request) {

});

Route::group(['namespace'=>'api\v1','middleware'   => 'App\Http\Middleware\GuestApi'], function(){
    
    //customer routing  
    Route::post('login',array('uses'=>'UsersController@Login'));  
    Route::post('social-login',array('uses'=>'UsersController@socialLogin')); 
    Route::post('sign-up','UsersController@Signup'); 
    Route::post('verify-otp','UsersController@verifyOtp');
    Route::post('verify-email-otp','UsersController@verifyEmailOtp');
    Route::post('send-otp','UsersController@SendOtp');
    Route::post('send-email-otp','UsersController@SendEmailOtp');
    Route::post('forget-password',array('uses'=>'UsersController@ForgetPassword')); 
    Route::post('reset-password',array('uses'=>'UsersController@ResetPassword'));  
    Route::get('get-settings','UsersController@getSettings'); 
    Route::get('avatars','UsersController@Avatars');
    Route::post('contact','UsersController@ContactUs');   
    Route::get('cms-page','GlobleUserController@CmsPage');
    Route::get('cms-page-about','GlobleUserController@CmsPageAbout');
    Route::get('cms-page-terms-and-condition','GlobleUserController@CmsPageTermsAndConditon');
    Route::post('faqs','GlobleUserController@Faqs');
    Route::get('highest-amount','StreeksController@highestAmount');

    // 08/07/2025
    Route::get('cms-page-rules-and-scoring', 'GlobleUserController@CmsPageRulesAndScoring');

    // 09/07/2025
    Route::get('cms-page-how-to-play', 'GlobleUserController@CmsPageHowToPlay');


    Route::post('restore-account', 'UsersController@restoreEmail');
    Route::post('verify-restore-account-otp', 'UsersController@verifyRestoreAccountOtp');
});


Route::group([ 'namespace'=>'api\v1', 'middleware'   => 'App\Http\Middleware\AuthApi'], function ($router) {
    Route::post('logout','UsersController@logout'); 
    Route::post('user-delete','UsersController@delete'); 

    //customer routing 
    Route::post('change-password',array('uses'=>'UsersController@ChangePassword'));  
    Route::post('update-name','UsersController@updateFullName');
    Route::post('update-profile','UsersController@updateProfile'); 
    Route::post('user-detail','UsersController@UserDetail');   
    Route::post('edit-email','UsersController@editEmail'); 
    Route::post('update-email','UsersController@updateEmail'); 
    Route::post('edit-mobile-number','UsersController@editMobileNumber'); 
    Route::post('update-mobile-number','UsersController@updateMobileNumber'); 
    Route::get('get-user-detail','UsersController@getuserDetail');  
     
    Route::post('all-streeks','StreeksController@AllStreeks');   
    Route::post('streek-details','StreeksController@streekDetails');        
    Route::post('streek-games','StreeksController@streekGames');    
    Route::post('streek-participant','StreeksController@streekParticipant');  
    Route::post('streek-active-participant','StreeksController@streekActiveParticipant');
    Route::post('join-streek','StreeksController@joinStreek');    

    Route::post('upcoming-streeks','StreeksController@upcomingStreeks');  
    Route::post('my-streeks','StreeksController@myStreeks');
    Route::post('recent-streeks','StreeksController@recentStreeks');  
    Route::post('leave-streeks','StreeksController@leaveStreeks');
    Route::post('won-streeks','StreeksController@wonStreeks'); 
    Route::post('lost-streeks','StreeksController@lostStreeks');

    Route::post('select-answer','StreeksController@selectAnswer');
    Route::post('valid-answer','StreeksController@validAnswer');
    
    Route::post('transaction-history','TransactionController@TransactionHistory');
    Route::post('withdraw-payments','TransactionController@withdrawPayment'); 
 
    Route::post('user-notification','GlobleUserController@userNotification'); 
 
    Route::post('check-user-exist','UsersController@checkUserExist'); 
    Route::post('streek-won-users','StreeksController@streekWiners');  
    Route::post('select-rendom-answer','StreeksController@selectRendomAnswer');   
  
    // Route::post('withdraw-payment','StreeksController@withdrawPayment');  
    Route::post('knockout','StreeksController@knockout'); 
    Route::post('checkMajyorityPick','StreeksController@checkMajyorityPick');

    Route::post('readNotification', 'GlobleUserController@readNotification');
    Route::post('getLastActiveUser', 'GlobleUserController@getLastActiveUser');
 
    Route::post('get-paid-positions','StreeksController@getPaidPositions');  

    Route::post('search-streeks','StreeksController@searchStreek');
 
    Route::post('validate-user-name', 'UsersController@validateUserName');

    Route::post('user-notification-new','GlobleUserController@userNotificationNew'); 
    Route::post('eliminate-user','StreeksController@getEliminateUser');   
    
    Route::post('unslect-option', 'StreeksController@unselectGameOption');


    // 08/07/2025 

    Route::post('check-version-update', 'GlobleUserController@checkVersionUpdate');

    // 09/07/2025   

    Route::post('validate-user-email-phone', 'UsersController@validateUserEmailPhone');
    Route::post('request-for-referral-code','UsersController@referralCodeRequest');


    // 24/10/2025
    
    Route::post('share-streek-details','StreeksController@shareStreekUser');


});