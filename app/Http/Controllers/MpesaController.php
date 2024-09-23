<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Payment;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\Mail;
use App\Mail\GuestNotification;

class MpesaController extends Controller
{
    public function generateToken(){
		$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
        $response = Http::withBasicAuth(env('MPESA_CONSUMER_KEY', 'flElQDojJjCQmYuv0mQtDGeXsBYwWU4U2zAEp7Ua3GAqAjGJ'), env('MPESA_CONSUMER_SECRET', 'TANSWbc36tiEBAXZGZ9GAukagLeWuCZMG42NApCCEQj9AmPzllOIR3YqWAoPfmCh'))->get($url);
        return $response['access_token'];
	}

    public function initiateSTKPush($phone_number, $amount, $guest_id, $event_id)
    {
        $phone_number = preg_replace('/^0/', '254', $phone_number);
        
        if (!preg_match('/^2547\d{8}$/', $phone_number)) {
            throw new \Exception('Invalid phone number format. Use the format, 25471234... or 071234...');
        }
        $accessToken = $this->generateToken();

        $url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
        $shortcode = 174379;
        $time = date('YmdHis');
        $password = base64_encode($shortcode . env('SAFARICOM_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919') . $time);
        $reference = 'MPESA_' . time() . '_' . $guest_id . '_' . Str::random(2);
        $description='Pay an invoice of '.$amount.' to Events and Protocol';
        try {
            $response = Http::withToken($accessToken)->post($url,[
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $time,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone_number,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone_number,
                'CallBackURL' => env('APP_URL') . '/api/payments/stk-callback',
                'AccountReference' => $reference,
                'TransactionDesc' => $description
            ]);
    
            $responseData = $response->json(); 
            $payment = Payment::create([
                'ulid'=>Ulid::generate(),
                'amount'=>$amount,
                'status'=>'pending',
                'method'=>'mpesa',
                'guest_id'=>$guest_id,
                'event_id'=>$event_id,
                'phone_number'=>$phone_number,
                'merchant_request_id' => $responseData['MerchantRequestID']
            ]);
            return true;
        } catch (\Throwable $th) {
            info($th);
            throw new \Exception('Unknown system error. Please try again later.');
        }
    }

    public function stkCallBack(Request $request){
        $requestData = $request->all();
        info($requestData);
        if (isset($requestData['Body']['stkCallback'])) {
            $resultCode = $requestData['Body']['stkCallback']['ResultCode'];
            $resultDesc = $requestData['Body']['stkCallback']['ResultDesc'];
            $merchantRequestId = $requestData['Body']['stkCallback']['MerchantRequestID'];

            $status = '';
            switch ($resultCode) {
                case 0:
                    $status = 'successful';
                    break;
                case 1032:
                    $status = 'cancelled';
                    break;
                default:
                    $status = 'failed';
            }

            try {
                $payment = Payment::where('merchant_request_id', $merchantRequestId)->first();
                $payment->description = $resultDesc;
                $payment->status = $status;

                if (isset($requestData['Body']['stkCallback']['CallbackMetadata'])) {
                    $callbackMetadata = $requestData['Body']['stkCallback']['CallbackMetadata'];
                    if (isset($callbackMetadata['Item']) && is_array($callbackMetadata['Item'])) {
                        foreach ($callbackMetadata['Item'] as $item) {
                            if (isset($item['Name']) && $item['Name'] === 'MpesaReceiptNumber') {
                                $payment->reference_code = $referenceCode = $item['Value'];
                            }
                        }
                    }
                } 
                $payment->save();
                if($payment->status=="successful"){
                    Mail::to($payment->guest)->send(new GuestNotification($payment->event, $payment->guest, $payment));
                }
            } catch (\Throwable $th) {
                //throw $th;
                info($th);
            }
        } 
    }
}
