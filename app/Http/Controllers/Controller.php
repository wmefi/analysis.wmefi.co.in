<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $lang = "";

    public function __construct(Request $req) {
        $this->lang = 'en';
        // Set default language
    }

    public function encodeId($id) {
        $str = '0123456789abcdef';
        $rand = rand(1, 9);
        $token = md5($id) . $id . substr(str_shuffle($str), 0, $rand);
        $token[1] = $rand;
        return $token;
    }

    public function decodeId($token) {
        $position = $token[1];
        $token = substr($token, 32);
        return substr($token, 0, -$position);
    }

    protected function GetMessage($type, $title) {
        $return = '';
        $message = config('flashmessages');
//         dd("message", $message);
        $lang = ($this->lang) ? $this->lang : "en";
        $return = str_replace("<<TITLE>>", $title, $message[$lang][$type]);
        return $return;
    }

    public function showFlashMessage($type, $title) {

        // dd("here",$type,$title);
        $title_name = $this->GetMessage("{$type}_title", $title);
        $message = $this->GetMessage("{$type}_msg", $title);

        if ($type == 'info')
            $type = 'success';

        session()->flash('notifications', [
            'title' => $title_name,
            'message' => $message,
            'type' => $type,
        ]);
    }

    static function sendCompletionSMS($msg, $mobile) {
        if ($mobile) {            
            //Prepare you post parameters
            $postData = array(
                'authkey' => "398814AXdH1hwbjL648965efP1",
                'mobiles' => $mobile,
                'message' => $msg,
                'sender' => "WMEFIN",
                'route' => "4",
                'DLT_TE_ID' => "1207168655760888389",
                'unicode' => "1",
                'country' => "91"
            );
            
            //API URL
            $url = "http://sms.ssdweb.in/api/sendhttp.php";
            
            // init the resource
            $ch = curl_init();
            curl_setopt_array($ch, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData
            ));
            
            //Ignore SSL certificate verification
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            
            //get response
            $output = curl_exec($ch);
            curl_close($ch);
        }
    }

    static function sendWelcomeSMS($msg, $mobile) {
        if ($mobile) {            
            //Prepare you post parameters
            $postData = array(
                'authkey' => "398814AXdH1hwbjL648965efP1",
                'mobiles' => $mobile,
                'message' => $msg,
                'sender' => "WMEFIN",
                'route' => "4",
                'DLT_TE_ID' => "1207168655738546633",
                'unicode' => "1",
                'country' => "91"
            );
            
            //API URL
            $url = "http://sms.ssdweb.in/api/sendhttp.php";
            
            // init the resource
            $ch = curl_init();
            curl_setopt_array($ch, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postData
            ));
            
            //Ignore SSL certificate verification
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            
            //get response
            $output = curl_exec($ch);
            curl_close($ch);
        }
    }

   
}
