<?php
$postData = array(
                'authkey' => "398814AXdH1hwbjL648965efP1",
                'mobiles' => 9689897556,
                'message' => "Dear Dr. Test,Thank you for taking the time to complete survey on Bioplus.\nSincerely,\nWMEFI",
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
            try{
            $output = curl_exec($ch);
            var_dump($output);
            curl_close($ch);
            }catch(Exception $e)
            {
                dd($e->getMessage());
            }

phpinfo();
?>