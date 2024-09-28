<?php
namespace App\Http\Controllers\front;
use App\Http\Controllers\BaseController;
use App\Model\OrdersDetail;
use App\Model\EmailTemplate;
use App\Model\User;
use App\Model\EmailAction;
use App\Model\DriverRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Response, Session, URL, View, Validator;

/**
 * RestaurantsController Controller
 *
 * Add your methods in the class below
 *
 */
class WithdrawController extends BaseController{

    private $client_id;
    private $secret_key;
    private $basic_token = null;

    public function __construct()
    {
        $this->client_id = env('PAYPAL_SANDBOX_API_CLIENT_ID');
        $this->secret_key = env('PAYPAL_SANDBOX_API_CLIENT_SECRET');
        $this->basic_token = "QWJ4N2hwZDZTRlNkT0lrWVVlTGppUkZhTnFLMW5aSjBpYlk3ZzR2eUNqME8wMUxfYjlZWVJIY0FmSW1JZTZRdWdpTDhOWTYzU2hqUVRaWHU6RUJxVHNXNVpDYVpxR3NKWVZRV2FYRkRjazhYTDBWRVA1OG5GVGVKNkVxNnJXSk1kOWtmLU44WkxYTXUyamloeXFqbUFWRnYzWnpYWi01dlQ=";

        // $this->basic_token ="QWJud1ZFc0JMZEk4QnMxZEx3RExuaThJSnh4OVJVcXZ5Z2poa3hyaVNrWWktYVhLWm10MURJQnJhUmVWcWZvWElWLXgybFR1UTJ4aEhMNnQ6RUE1S1c2TDRZbkRqX1VIWXlKaXpjT0NMN2kwUXNkRXdZTjl3SUZrcFVnUzRMT2hSTFQzSmlzQjdNZDNfVlRYdjhEZXRROGpERWFmcFZoM1Q=";
    }

    public function getConnectcode(Request $request){

        $query = $request->all();
        $user_id = Auth::id();
        $tokenObject = json_decode($this->get_connect_access_token($query['code']) , true);

        
        
        $userInfo = json_decode($this->get_paypal_user_info($tokenObject['access_token']));
        if(isset($userInfo->error) && !empty(isset($userInfo->error))){
            Session::flash('error', "Something went wrong.");
            return redirect('my-wallet');
        }
        DB::table('users')->where('id', $user_id)->update(array(
            'paypal_email' => $userInfo->emails['0']->value
        ));
        Session::flash('success', 'Paypal email verifcation has been done successfully.');
        return redirect('my-wallet');

    }

    public function getPermission(){
        $this->autoRender = false;
        $token = json_decode($this->getPaypalPermission() , true);

        $url = "https://www.sandbox.paypal.com/cgi-bin/webscr?cmd=_grant-permission&request_token=" . $token['token'];
        return $this->redirect($url);
    }

    public function get_connect_access_token($authorise_code){

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.sandbox.paypal.com/v1/oauth2/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'grant_type=authorization_code&code=' . $authorise_code,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Basic ' . $this->basic_token,
                'Content-Type: application/x-www-form-urlencoded'
            ) ,
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;

    }

    public function get_paypal_user_info($token){
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.sandbox.paypal.com/v1/identity/oauth2/userinfo?schema=paypalv1.1',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ) ,
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }

    public function getPaypalPermission(){
        $url = "https://svcs.sandbox.paypal.com/Permissions/RequestPermissions";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "X-PAYPAL-SECURITY-USERID: sb-19yya3765723_api1.business.example.com",
            "X-PAYPAL-SECURITY-PASSWORD: S99EC7Z6C2CPFR3L",
            "X-PAYPAL-SECURITY-SIGNATURE: AbQ-zlF-r4myrkLI0FscnoW5AQiSAp78NtFhYUT09Ai5XnrqJHFWdNKr",
            "X-PAYPAL-REQUEST-DATA-FORMAT: NV",
            "X-PAYPAL-RESPONSE-DATA-FORMAT: JSON",
            "X-PAYPAL-APPLICATION-ID: APP-80W284485P519543T",
            "Content-Type: application/x-www-form-urlencoded",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $data = "requestEnvelope.errorLanguage=en_US&scope(0)=REFUND&scope(1)=ACCESS_BASIC_PERSONAL_DATA&callback=" . SITE_URL . 'buyers/payment';

        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);

        return $resp;
    }

    function postPayToRestau($modelId){

        $model = User::findorFail($modelId);
        if (empty($model)){
            return Redirect::back();
        }

        Input::replace($this->arrayStripTags(Input::all()));
        $formData = Input::all();
        if (!empty($formData)){
            $validator = Validator::make(Input::all() , array(
                'balance' => "required|regex:/^\d*(\.\d{1,2})?$/|numeric|min:0|not_in:0",
            ) ,);
            if ($validator->fails()){
                return Redirect::back()
                    ->withErrors($validator)->withInput();
            }else{

                if (Auth::user()->paypal_email === '') {
                    Session::flash('error', "Sorry Please validate Paypal account first.");
                    return redirect()
                        ->back();

                }

                if (Auth::user()->balance < Input::get('balance')){
                    Session::flash('error', "Please add amount less than wallet balance.");
                    return redirect()
                        ->back();
                }

                $restaurant = DB::table('users')->where('id', $modelId)->first();
                $restaurant_balance = $restaurant->balance;
                $restaurant_updated_balance = $restaurant_balance - (int)Input::get('balance');
                DB::table('users')->where('id', $modelId)->update(['balance' => $restaurant_updated_balance]);
                $payment_response = $this->widthdraw_amount(Input::get('balance'));

                Session::flash('success', "Payment Withdraw successfully");
                return redirect()
                    ->back();
            }
        }
    }

    public function widthdraw_amount($amount){
        $bearer_token = $this->payout_access_token();

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api-m.sandbox.paypal.com/v1/payments/payouts',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
			"sender_batch_header": {
				"sender_batch_id": "' . strtotime("now") . '",
				"recipient_type": "EMAIL",
				"email_subject": "You have money!",
				"email_message": "You received a payment. Thanks for using our service!"
			},
			"items": [
				{
				"amount": {
					"value": "' . $amount . '",
					"currency": "USD"
				},
				"sender_item_id": "201403140001",
				"recipient_wallet": "PAYPAL",
				"receiver": "' . Auth::user()->paypal_email . '"
				}
			]
			}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $bearer_token
            ) ,
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response);

    }

    public function payout_access_token(){
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api-m.sandbox.paypal.com/v1/oauth2/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Basic ' . $this->basic_token,
                'Content-Type: application/x-www-form-urlencoded'
            ) ,
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        return json_decode($response)->access_token;

    }

} // end BrandsController

