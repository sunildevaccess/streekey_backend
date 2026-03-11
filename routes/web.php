<?php
DB::enableQueryLog();
include(app_path() . '/global_constants.php');
include(app_path() . '/settings.php');
/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the Closure to execute when that URI is requested.
|
*/  
Route::get('/base/uploder', 'BaseController@saveCkeditorImages');
Route::post('/base/uploder', 'BaseController@saveCkeditorImages');


// Route::get('/check-noti', function(){
// 	return sendPushNotification();
// });

Route::get('/flush', function () {
	Session::flush();
});
Route::get('/clear-cache', function () {
	Artisan::call('config:cache');
	Artisan::call('cache:clear');
	// return what you want
}); 

 
Route::get('check-won-streek', function(){ 
	wonStreekHelper();
});
Route::post('/update-device-token', 'WebNotificationController@storeToken'); 
Route::get('/send-web-notification', 'WebNotificationController@sendWebNotification');

Route::post('/notificationRead', 'WebNotificationController@notificationRead');
Route::post('/notificationClear', 'WebNotificationController@clear');

//crons url 
Route::get('crone/move-status-to-active','CroneController@moveStatusToActive');//streeks crone 
Route::get('crone/change-game-status','CroneController@moveStatusToGameEnd'); 
Route::get('crone/change-game-status-to-start','CroneController@moveStatusToGameStart'); 
Route::get('crone/move-status','CroneController@moveStatus');
Route::get('crone/end-streek','CroneController@endStreek');   
Route::get('crone/won-streek','CroneController@wonStreek'); 
Route::get('crone/update-rank','CroneController@updateRank');
Route::get('crone/user-check-balance','CroneController@sendNotificationUserBelowBalance');
Route::get('crone/send-notfi-to-inform-joinstreek','CroneController@sendNotificationUserToInfornToJoin');
Route::get('crone/update-rank','CroneController@rank');
 
Route::get('crone/insert-rendom-answer','CroneController@insertRendomAnswer');
Route::get('crone/knockout','CroneController@knockout'); 

  
Route::get('crone/insertStreekManually','CroneController@insertStreekManually');
Route::get('crone/insertGameManually','CroneController@insertGameManually');


Route::get('crone/chip_balance_warning', 'CroneController@checkAdminHousingBalance');


Route::get('crone/won-streek-check','CroneController@wonStreekCheck'); 

// date - 20-02-2026
Route::get('crone/update_promos_expire_status', 'CroneController@updatePromosExpireStatus');
 

Route::group(array('middleware' => ['App\Http\Middleware\GuestFront', 'PreventBackHistory'], 'namespace' => 'front'), function () {
	Route::get('', array('as' => 'User.home', 'uses' => 'UserLoginController@home')); 
	Route::get('sitemap.xml', array('as' => 'User.siteMap', 'uses' => 'UserLoginController@siteMap'));
	Route::get('delete-policy', array('as' => 'User.deletePolicy', 'uses' => 'UserLoginController@deletePolicy'));

	Route::get('login', array('as' => 'User.index', 'uses' => 'UserLoginController@loginview'));
	Route::get('signup', array('as' => 'User.signup', 'uses' => 'UserLoginController@signupView')); 
	Route::post('signup-submit', array('as' => 'user.save', 'uses' => 'UserLoginController@signupSubmit')); 
	Route::get('email-verification', array('as' => 'User.Verification', 'uses' => 'UserLoginController@Emailverification'));
	Route::post('verify-signup-otp', array('as' => '', 'uses' => 'UserLoginController@verifySignupOtp'));

	Route::get('forget-password', 'UserLoginController@forgetPassword');
	Route::post('send_password', 'UserLoginController@sendPassword');
	Route::get('reset_password/{validstring}', 'UserLoginController@resetPassword'); 
	Route::post('save_password', 'UserLoginController@resetPasswordSave');

	Route::post('login-submit', array('as' => 'login.submit', 'uses' => 'UserLoginController@login'));

	Route::post('resend-signup-otp', array('as' => 'ResendOtp', 'uses' => 'UserLoginController@ResendEmailOtp'));
	Route::get('/terms-and-condition', array('as' => 'User.TermsBeforeLogin', 'uses' => 'UsersController@TermsBeforeLogin'));

	Route::get('google', 'GoogleLoginController@redirectToGoogle');
	Route::get('google/callback', 'GoogleLoginController@handdleGoogleCallBack');

	Route::any('app-payment/{userid}',array('as'=>'User.Payment', 'uses'=>'PaymentController@Payment'));   
	Route::get('payment/success',array('as'=>'User.PaymentSuccess', 'uses'=>'PaymentController@PaymentSuccess'));
	Route::get('payment/error',array('as'=>'User.PaymentError', 'uses'=>'PaymentController@PaymentError'));
	Route::get('withdraw-payment-view/{userid}',array('as'=>'User.withdrawPaymentView', 'uses'=>'PaymentController@withdrawPaymentView')); 
	Route::get('app-withdraws',array('as'=>'User.paypalVerify', 'uses'=>'PaymentController@paypalVerify'));
	Route::get('withdraw-success',array('as'=>'User.withdrawSuccess', 'uses'=>'PaymentController@withdrawSuccess')); 
	Route::get('withdraw-error',array('as'=>'User.withdrawError', 'uses'=>'PaymentController@withdrawError'));

	Route::get('rules', array('as' => 'User.Rules', 'uses' => 'LandingPageController@rules'));
	Route::get('faqs', array('as' => 'User.Faqs', 'uses' => 'LandingPageController@faqs'));
	Route::get('about-streekey', array('as' => 'User.aboutStreekey', 'uses' => 'LandingPageController@aboutStreekey'));
	Route::get('contact', array('as' => 'User.contactStreekey', 'uses' => 'LandingPageController@contactStreekey'));
	Route::post('contact-submit', array('as' => 'User.ContactSubmit', 'uses' => 'UsersController@contactusSubmit'));
	Route::get('policy', array('as' => 'User.policy', 'uses' => 'LandingPageController@policy'));
	Route::get('conditions', array('as' => 'User.Conditions', 'uses' => 'LandingPageController@condition'));

	Route::post('/validate-affiliate',array('as'=>'User.Payment', 'uses'=>'PaymentController@validateAffiliate'));

	// Route::post('app-payment/{userid}','PaymentController@AppPayment');


	// Route::get('/my-streeks-games-28', array('as' => 'User.AboutUs', 'uses' => 'UsersController@aboutUs'));
	// Route::get('/my-streeks-games-29', array('as' => 'User.AboutUs', 'uses' => 'UsersController@aboutUs'));
	// Route::get('/my-streeks-games-30', array('as' => 'User.AboutUs', 'uses' => 'UsersController@aboutUs'));


	// Route::get('/', array('as' => 'User.index', 'uses' => 'UsersController@loginview'));
	// Route::get('terms-&-conditions', array('as' => 'User.Terms', 'uses' => 'UsersController@terms'));
	// Route::get('privacy-policy', array('as' => 'User.Policy', 'uses' => 'UsersController@policy'));
	// Route::get('about-us', array('as' => 'User.AboutUs', 'uses' => 'UsersController@aboutUs'));
	// Route::get('how-it-works', array('as' => 'User.HowItWorks', 'uses' => 'UsersController@HowItWorks'));
});

Route::group(array('middleware' => ['App\Http\Middleware\AuthFront', 'PreventBackHistory'], 'namespace' => 'front'), function () {
	Route::get('home', array('as' => 'user.dashboard', 'uses' => 'UsersController@dashboard')); 
	Route::get('logout', array('as' => 'user.logout', 'uses' => 'UserLoginController@logout'));
 
	Route::get('about-us', array('as' => 'User.AboutUs', 'uses' => 'UsersController@aboutUs'));
	Route::get('profile', array('as' => 'User.Profile', 'uses' => 'UsersController@profile'));
	Route::get('active-participants', array('as' => 'User.ActiveParticipants', 'uses' => 'UsersController@activeParticipants'));
	Route::get('contact-us', array('as' => 'User.ContactUs', 'uses' => 'UsersController@contactUs'));
	Route::post('contact-us-submit', array('as' => 'User.ContactUsSubmit', 'uses' => 'UsersController@contactusSubmit'));
	Route::get('/privacy-policy', array('as' => 'User.Policy', 'uses' => 'UsersController@privacyPolicy'));
	Route::get('/terms-and-conditions', array('as' => 'User.Terms', 'uses' => 'UsersController@termsAndConditions'));

	Route::post('/update-user-image', array('as' => 'User.updateUserImage', 'uses' => 'UsersController@updateUserImage'));
	Route::post('/changed-password', 'UsersController@ChangePassword');
	Route::post('/update-profile', 'UsersController@UpdateProfile');

	Route::post('/send-email-otp', 'UsersController@editEmail');
	Route::post('/verify-email-otp', 'UsersController@updateEmail');
	Route::post('/send-mobile-otp', 'UsersController@editMobileNumber');
	Route::post('/verify-mobile-otp', 'UsersController@updateMobileNumber');

	Route::get('home', array('as' => 'user.dashboard', 'uses' => 'StreeksController@dashboard'));
	Route::get('/my-streeks', array('as' => 'User.MyStreeks', 'uses' => 'StreeksController@MyStreeks'));
	Route::get('my-streeks-details/{id}',array('as' => 'User.MyStreeksDetails','uses'=>'StreeksController@MyStreeksDetails'));

	Route::get('/recent-streeks', array('as' => 'User.RecentStreeks', 'uses' => 'StreeksController@RecentStreeks'));
	Route::get('/won-streeks/{id}', array('as' => 'User.WonStreeks', 'uses' => 'StreeksController@WonStreeksDetail'));
	Route::get('/lost-streeks/{id}', array('as' => 'User.LostStreeks', 'uses' => 'StreeksController@LostStreeksDetail'));

	Route::get('/streeks-details', array('as' => 'User.StreeksDetails', 'uses' => 'StreeksController@streeksDetails'));
	Route::get('/streeks-details/{id}', array('as' => 'User.StreeksDetail', 'uses' => 'StreeksController@streeksDetailsView'));
	Route::get('participants', array('as' => 'User.Participants', 'uses' => 'StreeksController@Participants'));
	Route::get('participants/{id}', array('as' => 'User.Participants', 'uses' => 'StreeksController@ViewParticipants'));

	Route::get('active-participants/{id}', array('as' => 'User.ActiveParticipants', 'uses' => 'StreeksController@ViewActiveParticipants'));

	Route::get('participants-mystreeks/{id}', array('as' => 'User.ParticipantsMyStreeks', 'uses' => 'StreeksController@ViewParticipantsMystreeks'));
	Route::get('participants-wonstreeks/{id}', array('as' => 'User.ParticipantsWonStreeks', 'uses' => 'StreeksController@ViewParticipantWonstreeks'));
	Route::get('user-participants/{streek_id}/{user_id}', array('as' => 'User.ParticipantsView', 'uses' => 'StreeksController@ViewUserParticipants'));
	Route::get('notifications', array('as' => 'User.Notifications', 'uses' => 'StreeksController@notifications'));
    
 
	Route::post('join-streek','StreeksController@JoinStreek');
	Route::post('check-max-user','StreeksController@CheckMaxUser');
	Route::get('streek-winners/{id}',array('as' => 'User.WinnerStreeks', 'uses' => 'StreeksController@StreeksWinners')); 
	Route::get('my-streeks-games/{id}',array('as' => 'User.StreeksGame', 'uses' => 'StreeksController@MyStreeksGame')); 
	Route::get('my-streeks-games',array('as'=>'User.Games','uses'=>'StreeksController@MyGames')); 
	Route::post('save-streek-answer','StreeksController@SaveAnswer');  
	Route::get('get-streek-game','StreeksController@StreekGameGet');
	Route::get('random-answer-select','StreeksController@RandomAnswerSelect');     
	Route::post('user-knockout','StreeksController@UserKnockout'); 
	Route::get('all-random-answers','StreeksController@AllAnswerGet');


	Route::post('leave-streek','StreeksController@LeaveStreek');

	Route::get('upcoming-streeks',array('as' => 'User.UpcomingStreeks','uses'=>'StreeksController@upcomingStreeks'));
	Route::get('upcoming-streeks-details/{id}',array('as' => 'User.UpcomingStreeksDetails','uses'=>'StreeksController@upcomingStreeksDetails'));
	
	Route::get('help', array('as' => 'User.help', 'uses' => 'UsersController@help'));

	Route::get('/my-wallet',array('as'=>'User.BuyKeys', 'uses'=>'StreeksController@MyWallet')); 
	Route::post('add_payment','PaymentController@AddPayment');
	Route::post('withdraw-payment','PaymentController@withdrawPayment'); 

	Route::post('check-question', array('as' => 'User.checkQuestion', 'uses' => 'StreeksController@checkQuestion'));
	Route::get('won-streeks-games/{id}', array('as' => 'User.wonMyGames', 'uses' => 'StreeksController@wonMyStreeksGame')); 
	Route::get('lost-streeks-games/{id}', array('as' => 'User.lostMyGames', 'uses' => 'StreeksController@lostMyStreeksGame'));
	Route::post('bank-details', array('as' => 'User.bankDetails', 'uses' => 'StreeksController@saveBankDetails'));

	Route::get('/payment/getConnectcode', 'WithdrawController@getConnectcode');
	Route::get('/payment/widthdraw_amount', 'WithdrawController@widthdraw_amount');



});

################################################################# Admin Routing start here###################################################
Route::group(array('prefix' => 'admin'), function () {
	Route::group(array('middleware' => ['App\Http\Middleware\GuestAdmin', 'PreventBackHistory'], 'namespace' => 'admin'), function () {
		Route::get('', 'AdminLoginController@login');
		Route::any('/login', 'AdminLoginController@login');
		Route::get('forget_password', 'AdminLoginController@forgetPassword');
		Route::get('reset_password/{validstring}', 'AdminLoginController@resetPassword'); 
		Route::post('send_password', 'AdminLoginController@sendPassword');
		Route::post('save_password', 'AdminLoginController@resetPasswordSave');
		
	});

	Route::get('/check-noti', function(){
		return notification();
	});

	Route::group(array('middleware' => ['App\Http\Middleware\AuthAdmin', 'PreventBackHistory'], 'namespace' => 'admin'), function () {
		Route::get('/logout', 'AdminLoginController@logout');
		Route::get('/dashboard', array('as' => 'dashboard', 'uses' => 'AdminDashboardController@showdashboard'));
		Route::get('/myaccount', 'AdminDashboardController@myaccount');
		Route::post('/myaccount', 'AdminDashboardController@myaccountUpdate');
		Route::get('/bankdetail', 'AdminDashboardController@bankdetail');
		Route::post('/bankdetail', 'AdminDashboardController@bankdetailUpdate');
		Route::get('/change-password', 'AdminDashboardController@change_password');        
		Route::post('/changed-password', 'AdminDashboardController@changedPassword');

		
		/* user routes */
		Route::get('users', array('as' => 'Users.index', 'uses' => 'CustomersController@index')); 
		Route::post('users', array('as' => 'Users.index', 'uses' => 'CustomersController@index'));
		Route::get('users/add-new-user', array('as' => 'Users.add', 'uses' => 'CustomersController@add'));
		Route::post('users/add-new-user', array('as' => 'Users.add', 'uses' => 'CustomersController@save'));
		Route::get('users/edit-user/{id}', array('as' => 'Users.edit', 'uses' => 'CustomersController@edit'));
		Route::post('users/edit-user/{id}', array('as' => 'Users.edit', 'uses' => 'CustomersController@update'));
		Route::get('users/delete-user/{id}', array('as' => 'Users.delete', 'uses' => 'CustomersController@delete'));  
		Route::get('users/view-user/{id}', array('as' => 'Users.view', 'uses' => 'CustomersController@view'));
		Route::get('users/update-user-status/{id}/{status}', array('as' => 'Users.status', 'uses' => 'CustomersController@changeStatus'));
		Route::get('users/streeks-active-detail/{id}', array('as' => 'Users.detailActiveStreeks', 'uses' => 'CustomersController@detailActiveStreeks'));
		Route::get('users/streeks-history-detail/{id}', array('as' => 'Users.detailHistoryStreeks', 'uses' => 'CustomersController@detailHistoryStreeks'));
		/* user routes */
    

		/* user routes */
		Route::get('sub-admin', array('as' => 'SubAdmin.index', 'uses' => 'SubAdminController@index'));
		Route::post('sub-admin', array('as' => 'SubAdmin.index', 'uses' => 'SubAdminController@index'));
		Route::get('sub-admin/add-new-admin', array('as' => 'SubAdmin.add', 'uses' => 'SubAdminController@add'));
		Route::post('sub-admin/add-new-admin', array('as' => 'SubAdmin.add', 'uses' => 'SubAdminController@save'));
		Route::get('sub-admin/edit-admin/{id}', array('as' => 'SubAdmin.edit', 'uses' => 'SubAdminController@edit'));
		Route::post('sub-admin/edit-admin/{id}', array('as' => 'SubAdmin.edit', 'uses' => 'SubAdminController@update'));
		Route::get('sub-admin/delete-admin/{id}', array('as' => 'SubAdmin.delete', 'uses' => 'SubAdminController@delete'));
		Route::get('sub-admin/view-admin/{id}', array('as' => 'SubAdmin.view', 'uses' => 'SubAdminController@view'));
		Route::get('sub-admin/update-admin-status/{id}/{status}', array('as' => 'SubAdmin.status', 'uses' => 'SubAdminController@changeStatus'));

		/** cms-manager routing**/
		Route::any('/cms-manager', array('as' => 'Cms.index', 'uses' => 'CmspagesController@listCms')); 
		Route::get('cms-manager/add-cms', 'CmspagesController@addCms');
		Route::post('cms-manager/add-cms', 'CmspagesController@saveCms');
		Route::get('cms-manager/edit-cms/{id}', 'CmspagesController@editCms');
		Route::post('cms-manager/edit-cms/{id}', 'CmspagesController@updateCms');
		Route::get('cms-manager/update-status/{id}/{status}', 'CmspagesController@updateCmsStatus');
		Route::get('delete-policy', 'CmspagesController@deletePolicyEdit');
		Route::post('delete-policy-update', 'CmspagesController@deletePolicyUpdate');

		##faq  module  routing
		Route::get('/faqs-manager', array('as' => 'Faq.index', 'uses' => 'FaqsController@index'));
		Route::post('/faqs-manager', array('as' => 'Faq.index', 'uses' => 'FaqsController@index'));
		Route::get('faqs-manager/add-faqs', array('as' => 'Faq.add', 'uses' => 'FaqsController@add'));
		Route::post('faqs-manager/add-faqs', array('as' => 'Faq.add', 'uses' => 'FaqsController@save'));
		Route::get('faqs-manager/edit-faqs/{id}', array('as' => 'Faq.edit', 'uses' => 'FaqsController@edit'));
		Route::post('faqs-manager/edit-faqs/{id}', array('as' => 'Faq.edit', 'uses' => 'FaqsController@update'));
		Route::get('faqs-manager/update-status/{id}/{status}', array('as' => 'Faq.status', 'uses' => 'FaqsController@updateStatus'));
		Route::any('faqs-manager/delete-faqs/{id}', array('as' => 'Faq.delete', 'uses' => 'FaqsController@delete'));
		Route::get('faqs-manager/view-faqs/{id}', array('as' => 'Faq.view', 'uses' => 'FaqsController@viewFaq'));
		Route::post('faqs-manager/multiple-action', array('as' => 'Faq.action', 'uses' => 'FaqsController@performMultipleAction'));
		###faq  module  routing

		/** email-manager routing**/
		Route::get('/email-manager', array('as' => 'EmailTemplate.index', 'uses' => 'EmailtemplateController@listTemplate'));
		Route::get('/email-manager/add-template', array('as' => 'EmailTemplate.add', 'uses' => 'EmailtemplateController@addTemplate'));
		Route::post('/email-manager/add-template', 'EmailtemplateController@saveTemplate');
		Route::get('/email-manager/edit-template/{id}', array('as' => 'EmailTemplate.edit', 'uses' => 'EmailtemplateController@editTemplate'));
		Route::post('/email-manager/edit-template/{id}', 'EmailtemplateController@updateTemplate');
		Route::post('/email-manager/get-constant', 'EmailtemplateController@getConstant');

		### Email Logs Manager routing
		Route::get('/email-logs', array('as' => 'EmailLogs.listEmail', 'uses' => 'EmailLogsController@listEmail'));
		Route::any('/email-logs/email_details/{id}', 'EmailLogsController@EmailDetail');
		/** email-manager routing**/

		/** cms-manager routing**/
		Route::any('/notification-template', array('as' => 'Notification.index', 'uses' => 'NotificationController@list'));
		Route::get('notification-template/add-notification-template',  array('as' => 'Notification.add', 'uses' => 'NotificationController@add'));
		Route::post('notification-template/add-notification-template',  array('as' => 'Notification.add', 'uses' => 'NotificationController@save'));
		Route::get('notification-template/edit-notification-template/{id}', array('as' => 'Notification.edit', 'uses' => 'NotificationController@edit'));
		Route::post('notification-template/edit-notification-template/{id}', array('as' => 'Notification.edit', 'uses' => 'NotificationController@update'));
		Route::get('notification-template/update-status/{id}/{status}', 'NotificationController@updateStatus');
		Route::get('notification-template/delete-notification/{id}', array('as' => 'Notification.delete', 'uses' => 'NotificationController@delete'));

		Route::get('/send-notification', array('as' => 'PushNotification.index', 'uses' => 'NotificationController@NotificationPush')); 
		Route::post('/add-notification', array('as' => 'PushNotification.add', 'uses' => 'NotificationController@Notificationsend'));
		// routes/web.php
		Route::get('/get-streek-users/{id}', 'NotificationController@getStreekUsers')->name('get.streek.users');


		### contact manager routing
		Route::any('contact-manager', array('as' => 'Contact.index', 'uses' => 'ContactsController@listContact'));
		Route::get('contact-manager/view-contact/{id}', array('as' => 'Contact.view', 'uses' => 'ContactsController@viewContact'));
		Route::any('contact-manager/reply-to-user/{id}', array('as' => 'Contact.reply', 'uses' => 'ContactsController@replyToUser'));
		Route::get('contact-manager/delete-contact/{id}', array('as' => 'Contact.delete', 'uses' => 'ContactsController@delete'));
		### contact manager routing

		### Issue manager routing
		Route::any('issue-manager', array('as' => 'Issue.index', 'uses' => 'IssuesController@index'));
		Route::get('issue-manager/view-issue/{id}', array('as' => 'Issue.view', 'uses' => 'IssuesController@view'));
		Route::delete('issue-manager/delete-issue/{id}', array('as' => 'Issue.delete', 'uses' => 'IssuesController@delete'));
		Route::post('issue-status/resolve-issue', array('as' => 'Issue.status', 'uses' => 'IssuesController@changeStatus'));

		/** settings routing**/
		Route::any('/settings', array('as' => 'settings.listSetting', 'uses' => 'SettingsController@listSetting'));
		Route::get('/settings/add-setting', array('as' => 'settings.add', 'uses' => 'SettingsController@addSetting'));
		Route::post('/settings/add-setting', array('as' => 'settings.add', 'uses' => 'SettingsController@saveSetting'));
		Route::get('/settings/edit-setting/{id}', array('as' => 'settings.edit', 'uses' => 'SettingsController@editSetting'));
		Route::post('/settings/edit-setting/{id}', array('as' => 'settings.edit', 'uses' => 'SettingsController@updateSetting'));
		Route::get('/settings/prefix/{slug}', array('as' => 'settings.prefix', 'uses' => 'SettingsController@prefix')); 
		Route::post('/settings/prefix/{slug}', array('as' => 'settings.prefix', 'uses' => 'SettingsController@updatePrefix'));
		Route::get('/settings/delete-setting/{id}', array('as' => 'settings.delete', 'uses' => 'SettingsController@deleteSetting'));
		/** settings routing**/

		Route::get('service-fee', array('as' => 'ServiceFee.index', 'uses' => 'ServiceFeeController@index'));
		Route::post('service-fee', array('as' => 'ServiceFee.index', 'uses' => 'ServiceFeeController@index'));
		Route::get('service-fee/add-service-fee', array('as' => 'ServiceFee.add', 'uses' => 'ServiceFeeController@add'));
		Route::post('service-fee/add-service-fee', array('as' => 'ServiceFee.add', 'uses' => 'ServiceFeeController@save'));
		Route::get('service-fee/edit-service-fee/{id}', array('as' => 'ServiceFee.edit', 'uses' => 'ServiceFeeController@edit'));
		Route::post('service-fee/edit-service-fee/{id}', array('as' => 'ServiceFee.edit', 'uses' => 'ServiceFeeController@update'));
		Route::get('service-fee/delete-service-fee/{id}', array('as' => 'ServiceFee.delete', 'uses' => 'ServiceFeeController@delete'));
		Route::get('service-fee/view-service-fee/{id}', array('as' => 'ServiceFee.view', 'uses' => 'ServiceFeeController@view'));
		Route::get('service-fee/update-service-fee-status/{id}/{status}', array('as' => 'ServiceFee.status', 'uses' => 'ServiceFeeController@changeStatus'));
 
		Route::any('admin-roles', array('as' => 'Roles.index', 'uses' => 'AdminRoleController@index'));
		//Route::post('admin-roles',array('as'=>'Roles.index','uses'=>'AdminRoleController@index'));
		Route::get('admin-roles/add-admin-role', array('as' => 'Roles.add', 'uses' => 'AdminRoleController@add'));
		Route::post('admin-roles/add-admin-role', array('as' => 'Roles.add', 'uses' => 'AdminRoleController@save'));
		Route::get('admin-roles/edit-admin-role/{id}', array('as' => 'Roles.edit', 'uses' => 'AdminRoleController@edit'));
		Route::post('admin-roles/edit-admin-role/{id}', array('as' => 'Roles.edit', 'uses' => 'AdminRoleController@update'));
		Route::get('admin-roles/delete-admin-role/{id}', array('as' => 'Roles.delete', 'uses' => 'AdminRoleController@delete'));
		Route::get('admin-roles/view-admin-role/{id}', array('as' => 'Roles.view', 'uses' => 'AdminRoleController@view'));
		Route::get('admin-roles/update-admin-role-status/{id}/{status}', array('as' => 'Roles.status', 'uses' => 'AdminRoleController@changeStatus'));

 
		/* user routes */
		Route::get('games', array('as' => 'Games.index', 'uses' => 'GamesController@index')); 
		Route::post('games', array('as' => 'Games.index', 'uses' => 'GamesController@index')); 
		Route::get('games/add-new-game', array('as' => 'Games.add', 'uses' => 'GamesController@add'));
		Route::post('games/add-new-game', array('as' => 'Games.add', 'uses' => 'GamesController@save'));
		Route::get('games/edit-game/{id}', array('as' => 'Games.edit', 'uses' => 'GamesController@edit'));
		Route::post('games/edit-game/{id}', array('as' => 'Games.edit', 'uses' => 'GamesController@update'));
		Route::get('games/delete-game/{id}', array('as' => 'Games.delete', 'uses' => 'GamesController@delete'));
		Route::get('games/view-game/{id}', array('as' => 'Games.view', 'uses' => 'GamesController@view'));
		Route::get('games/update-game-status/{id}/{status}', array('as' => 'Games.status', 'uses' => 'GamesController@changeStatus'));
		Route::post('games/store-new-game', array('as' => 'Games.store', 'uses' => 'GamesController@storeGame')); 
		Route::post('games/change-time', array('as' => 'GamesTime.store', 'uses' => 'GamesController@ChangeGameTime'));  
		Route::post('games/change-time-on-view', array('as' => 'GamesTime.store', 'uses' => 'GamesController@ChangeGameTimeOnView'));
		Route::post('games/release-answer', array('as' => 'GamesReleaseAnswer.store', 'uses' => 'GamesController@releaseAnswer')); 
		Route::post('games/release-multiple-game', array('as' => 'ReleaseMultipleGames.store', 'uses' => 'GamesController@ReleaseMultipleGames'));
 
		Route::get('games/gameReleased', array('as' => 'Games.gameReleased', 'uses' => 'GamesController@gameReleased'));

		Route::any('get-add-game-modal',array('as'=>'Games.get-add-game-modal','uses'=>'GamesController@renderAddGameModal'));
		Route::post('/admin/assign-game-to-streeks', ['as'=>'Games.assign.game.streeks', 'uses'=>'GamesController@assignGameToStreeks']);
		/* streeks routes */
		Route::get('streeks', array('as' => 'Streeks.index', 'uses' => 'StreekController@index'));
		Route::post('streeks', array('as' => 'Streeks.index', 'uses' => 'StreekController@index'));
		Route::get('streeks/add-new-streek', array('as' => 'Streeks.add', 'uses' => 'StreekController@add'));
		Route::post('streeks/add-new-streek', array('as' => 'Streeks.add', 'uses' => 'StreekController@save'));
		Route::get('streeks/edit-streek/{id}', array('as' => 'Streeks.edit', 'uses' => 'StreekController@edit'));
		Route::post('streeks/edit-streek/{id}', array('as' => 'Streeks.edit', 'uses' => 'StreekController@update')); 
		Route::get('streeks/delete-streek/{id}', array('as' => 'Streeks.delete', 'uses' => 'StreekController@delete'));
		Route::get('streeks/view-streek/{id}', array('as' => 'Streeks.view', 'uses' => 'StreekController@view'));  
		Route::get('streeks/update-streek-status/{id}/{status}', array('as' => 'Streeks.status', 'uses' => 'StreekController@changeStatus'));

		Route::get('streeks/add-game-to-streek/{game_id}/{streek_id}', array('as' => 'Streeks.AddGame', 'uses' => 'StreekController@AddGame'));
		Route::get('streeks/remove-game-form-streek/{game_id}/{streek_id}', array('as' => 'Streeks.RemoveGame', 'uses' => 'StreekController@RemoveGame'));
		Route::post('admin/streek/remove-game', array('as'=> 'admin.streek.game.remove','uses'=>'StreekController@RemoveGame'));

		Route::get('streeks/streek-active-games/{streek_id}', array('as'=>'Streeks.ActiveGame', 'uses'=>'StreekController@ActiveGame'));


		Route::any('active-streeks',array('as'=>'Streeks.activeStreeks','uses'=>'StreekController@activeStreeks'));
		Route::any('publish-streeks',array('as'=>'Streeks.publishStreeks','uses'=>'StreekController@publishStreeks'));
		Route::any('complete-streeks',array('as'=>'Streeks.PayoutComplete','uses'=>'StreekController@payoutCompleteStreeks'));
		// Route::any('check-won', array('as'=> 'Streeks.test',  'uses' => 'StreekController@wonStreek'));

		Route::post('streeks/add-more-payout',array('as'=> 'Streeks.addMorePayout','uses','uses' => 'StreekController@addMorePayout'));
		Route::post('streeks/delete-more-payout',array('as'=> 'Streeks.deleteMorePayout','uses','uses' => 'StreekController@deleteMorePayout'));

		/* user routes */
		Route::get('avatar', array('as' => 'Avatar.index', 'uses' => 'AvatarController@index'));
		Route::post('avatar', array('as' => 'Avatar.index', 'uses' => 'AvatarController@index'));
		Route::get('avatar/add-new-avatar', array('as' => 'Avatar.add', 'uses' => 'AvatarController@add'));
		Route::post('avatar/add-new-avatar', array('as' => 'Avatar.add', 'uses' => 'AvatarController@save'));
		Route::get('avatar/edit-avatar/{id}', array('as' => 'Avatar.edit', 'uses' => 'AvatarController@edit'));
		Route::post('avatar/edit-avatar/{id}', array('as' => 'Avatar.edit', 'uses' => 'AvatarController@update'));
		Route::get('avatar/delete-avatar/{id}', array('as' => 'Avatar.delete', 'uses' => 'AvatarController@delete'));
		Route::get('avatar/view-avatar/{id}', array('as' => 'Avatar.view', 'uses' => 'AvatarController@view'));
		Route::get('avatar/update-avatar-status/{id}/{status}', array('as' => 'Avatar.status', 'uses' => 'AvatarController@changeStatus'));

		/* user routes */
		Route::get('team-members', array('as' => 'TeamMember.index', 'uses' => 'TeamMemberController@index'));
		Route::post('team-members', array('as' => 'TeamMember.index', 'uses' => 'TeamMemberController@index'));
		Route::get('team-members/add-new-team-member', array('as' => 'TeamMember.add', 'uses' => 'TeamMemberController@add')); 
		Route::post('team-members/add-new-team-member', array('as' => 'TeamMember.add', 'uses' => 'TeamMemberController@save'));
		Route::get('team-members/edit-team-member/{id}', array('as' => 'TeamMember.edit', 'uses' => 'TeamMemberController@edit'));
		Route::post('team-members/edit-team-member/{id}', array('as' => 'TeamMember.edit', 'uses' => 'TeamMemberController@update'));
		Route::get('team-members/delete-team-member/{id}', array('as' => 'TeamMember.delete', 'uses' => 'TeamMemberController@delete'));
		Route::get('team-members/view-team-member/{id}', array('as' => 'TeamMember.view', 'uses' => 'TeamMemberController@view'));
		Route::get('team-members/update-team-member-status/{id}/{status}', array('as' => 'TeamMember.status', 'uses' => 'TeamMemberController@changeStatus'));


		/* user routes */
		Route::get('testimonials', array('as' => 'Testimonial.index', 'uses' => 'TestimonialController@index'));
		Route::post('testimonials', array('as' => 'Testimonial.index', 'uses' => 'TestimonialController@index'));
		Route::get('testimonials/add-new-testimonial', array('as' => 'Testimonial.add', 'uses' => 'TestimonialController@add'));
		Route::post('testimonials/add-new-testimonial', array('as' => 'Testimonial.add', 'uses' => 'TestimonialController@save'));
		Route::get('testimonials/edit-testimonial/{id}', array('as' => 'Testimonial.edit', 'uses' => 'TestimonialController@edit'));
		Route::post('testimonials/edit-testimonial/{id}', array('as' => 'Testimonial.edit', 'uses' => 'TestimonialController@update'));
		Route::get('testimonials/delete-testimonial/{id}', array('as' => 'Testimonial.delete', 'uses' => 'TestimonialController@delete'));
		Route::get('testimonials/view-testimonial/{id}', array('as' => 'Testimonial.view', 'uses' => 'TestimonialController@view'));
		Route::get('testimonials/update-testimonial-status/{id}/{status}', array('as' => 'Testimonial.status', 'uses' => 'TestimonialController@changeStatus'));

		/* banners routes */
		Route::any('/banners', array('as' => 'Banners.index', 'uses' => 'BannersController@listBanner'));
		Route::get('banners/add-new-banner',  array('as' => 'Banners.add', 'uses' => 'BannersController@addBanner'));
		Route::post('banners/add-new-banner',  array('as' => 'Banners.add', 'uses' => 'BannersController@saveBanner'));
		Route::get('banners/edit-banner-images/{id}', array('as' => 'Banners.edit', 'uses' => 'BannersController@editBanner'));
		Route::post('banners/edit-banner-images/{id}', array('as' => 'Banners.edit', 'uses' => 'BannersController@updateBanner'));
		Route::get('banners/update-status/{id}/{status}', 'BannersController@updateBannerStatus');
		// Route::post('banners/delete-banner-images/{id}', array('as' => 'Banners.delete', 'uses' => 'BannersController@editBanner'));
		/* */
		/*Transaction*/ 
		Route::get('payment', array('as' => 'Payment.index', 'uses' => 'PaymentController@index'));   
		Route::post('payment', array('as' => 'Payment.index', 'uses' => 'PaymentController@index'));
		Route::any('transaction-history', array('as' => 'TransactionHistory.index', 'uses' => 'PaymentController@TransactionHistory')); 
		Route::get('withdraw-request', array('as' => 'payment.withdraw_request', 'uses' => 'PaymentController@withdraw_request')); 
		Route::get('withdraw-request-approved/{id}/{status}', array('as' => 'payment.withdraw_request_status', 'uses' => 'PaymentController@withdraw_request_status'));


		Route::any('join-streek-transaction-history',array('as'=>'TransactionHistory.joinStreek','uses'=>'PaymentController@JoinStreekTransactionHistory'));
		// Route::get('transaction/add-new-transaction', array('as' => 'Transaction.add', 'uses' => 'TransactionController@add'));
		// Route::post('transaction/add-new-transaction', array('as' => 'Transaction.add', 'uses' => 'TransactionController@save'));
		// Route::get('transaction/edit-transaction/{id}', array('as' => 'Transaction.edit', 'uses' => 'TransactionController@edit'));
		// Route::post('transaction/edit-transaction/{id}', array('as' => 'Transaction.edit', 'uses' => 'TransactionController@update'));
		// Route::get('transaction/delete-transaction/{id}', array('as' => 'Transaction.delete', 'uses' => 'TransactionController@delete'));
		// Route::get('transaction/view-transaction/{id}', array('as' => 'Transaction.view', 'uses' => 'TransactionController@view'));
		// Route::get('transaction/update-transaction-status/{id}/{status}', array('as' => 'Transaction.status', 'uses' => 'TransactionController@changeStatus'));
		Route::get('wallet', array('as' => 'Wallet.index', 'uses' => 'WalletController@index'));  
		Route::post('wallet', array('as' => 'Wallet.index', 'uses' => 'WalletController@index'));  
		Route::post('update-cradit', array('as' => 'Wallet.updateCradit', 'uses' => 'WalletController@updateCradit'));
		Route::post('update-dabit', array('as' => 'Wallet.updateDabit', 'uses' => 'WalletController@updateDabit')); 
        
		
		
		Route::get('admin-housing-amount-history', array('as' => 'AdminHAmount.index', 'uses' => 'AdminHousingHistoryController@index'));
		Route::get('admin-housing-amount-history-detail/{id}/{type?}', array('as' => 'AdminHAmount.view', 'uses' => 'AdminHousingHistoryController@view'));


		Route::get('won-and-lost/{id}',array('as'=>'TransactionHistory.winLost', 'uses'=>'PaymentController@WinLost'));


		Route::get('referral-requests', array('as'=>'Refferal.referralRequests', 'uses'=>'ReferralController@referralRequests'));
		
		Route::post('save-referral-request', array('as'=>'Refferal.saveReferralRequest', 'uses'=>'ReferralController@saveReferralRequest'));


		Route::any('affiliate-partners', array('as' =>'AffiliatePartners.index' ,'uses'=> 'AffiliatePartnersController@index'));		
		Route::get('add-affiliate-partners', array('as' =>'AffiliatePartners.add' ,'uses'=> 'AffiliatePartnersController@add'));
		Route::post('save-affiliate-partners', array('as' =>'AffiliatePartners.save' ,'uses'=> 'AffiliatePartnersController@save'));
		Route::get('edit-affiliate-partners/{id}', array('as' =>'AffiliatePartners.edit' ,'uses'=> 'AffiliatePartnersController@edit'));
		Route::post('save-edit-affiliate-partners/{id}', array('as' =>'AffiliatePartners.update' ,'uses'=> 'AffiliatePartnersController@update'));	
		Route::get('change-status-affiliate-partners/{id}/{status}', array('as' =>'AffiliatePartners.changeStatus' ,'uses'=> 'AffiliatePartnersController@changeStatus'));
		Route::any('affiliate-transcation-history/{id}', array('as' => 'AffiliatePartners.AffiliateTransactionHistory', 'uses' =>'AffiliatePartnersController@AffiliateTransactionHistory'));
		Route::any('affiliate-transcation-view/{id}', array('as' => 'AffiliatePartners.view', 'uses' =>'AffiliatePartnersController@view'));

		Route::any('delete-affiliate-code/{id}', array('as' => 'AffiliatePartners.delete', 'uses'=>'AffiliatePartnersController@delete'));


		Route::any('total-transaction-details', array('as' => 'Admin.transaction', 'uses' =>'AdminDashboardController@allTransactionDetails'));
		Route::get('load-transactions', ['as' => 'loadTransactions' , 'uses' =>  'AdminController@loadTransactions']);

		################################################################# Date 06-01-2026###################################################

		Route::any('users/deleted-user', array('as' => 'Users.deleted', 'uses' => 'CustomersController@deletedUsers'));  
		Route::any('update-admin-wallet', array('as' => 'Admin.updateCradit', 'uses' => 'AdminDashboardController@updateAdminCradit'));
		Route::any('update-admin-coins', array('as' => 'Admin.updateCraditCoins', 'uses' => 'AdminDashboardController@updateAdminCraditCoins'));
		Route::any('view-deleted-user-details/{id}', array('as' => 'Users.deletedView', 'uses' => 'CustomersController@deletedView'));

		Route::any('referrar-list', array('as' =>'Referrar.list','uses'=>'ReferralController@referralList'));
		Route::any('referrar-setting', array('as' =>'Referrar.setting','uses'=>'ReferralController@referralSetting'));


		Route::get('deposite-code', array('as'=>'Deposite.list', 'uses'=>'DepositeCodeController@list')); 
		Route::get('deposite-code-add', array('as'=>'Deposite.add', 'uses'=>'DepositeCodeController@add')); 
		Route::post('deposite-code-add-store', array('as'=>'Deposite.save', 'uses'=>'DepositeCodeController@store')); 
		Route::get('deposite-code-status-change/{id}/{status}', array('as' => 'Deposite.changeStatus', 'uses' => 'DepositeCodeController@changeStatus'));
		Route::get('deposite-code/view/{id}', array('as' => 'Deposite.view', 'uses' => 'DepositeCodeController@view')); 
		Route::any('deposite-code-delete/{id}', array('as' => 'Deposite.delete','uses' => 'DepositeCodeController@delete'));
		Route::any('deposite-transaction-history/{id}', array('as' => 'Deposite.transaction', 'uses' => 'DepositeCodeController@transaction'));


		Route::get('cancel-streeks', array('as'=> 'Streeks.cancel', 'uses' => 'StreekController@cancelStreek'));
		Route::get('cancel-streeks/view/{id}', array('as'=> 'Streeks.cancelView', 'uses' => 'StreekController@cancelStreekView'));
	});   
});  



##### teststts checkig new ####
	################################################################# Admin Routing end here###################################################