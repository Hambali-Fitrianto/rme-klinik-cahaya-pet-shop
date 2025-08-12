<?php

namespace App\Libraries;

use App\Models\Puskesmas;
use Illuminate\Support\Facades\Auth;

class PCare
{
	public static function setting_koneksi(){//$id_puskesmas = ''){
		// if($id_puskesmas==''){
		// 	if(Auth::check()){
		// 		$pcare = Puskesmas::find(Auth::user()->puskesmas_id);
		// 	}else{
		// 		$pcare = Puskesmas::find($id_puskesmas);
		// 	}
		// }else{
        //     $pcare = Puskesmas::find($id_puskesmas);
		// }

		date_default_timezone_set('UTC');
		$tStamp = strval(time()-strtotime('1970-01-01 00:00:00'));
		$consId = '18332';//$pcare->cons_id; //Ganti dengan consumerID dari BPJS TARIK
		$secretKey = '3fD97A8AE3';//$pcare->secret_key; //Ganti dengan consumerSecret dari BPJS TARIK
		$signature = hash_hmac('sha256', $consId."&".$tStamp, $secretKey, true);
		$encodedSignature = base64_encode($signature);

		// $base_url = "https://apijkn-dev.bpjs-kesehatan.go.id/pcare-rest-dev";
		$base_url = "https://apijkn.bpjs-kesehatan.go.id/pcare-rest";

		$username = 'yeni.suprianti';//$pcare->username_pcare; // Rilis
		$password = 'Bpjs#2023';//$pcare->password_pcare; // Rilis
		$kdAplikasi = "095";
		$user_key = '41a5321d5b661cf3087efcf9f06e7753';//$pcare->user_key;
		$urlencodedSignature = urlencode($encodedSignature);
		$Authorization = "Basic"." ".base64_encode($username.':'.$password.':'.$kdAplikasi);
		return $return = [
			'base_url'=>$base_url,
			'consId'=>$consId,
			'tstamps'=>$tStamp,
			'authorization'=>$Authorization,
			'signature'=>$encodedSignature,
			'user_key'=>$user_key,
			'key'=>$consId.$secretKey.$tStamp,
		];
	}

    public static function peserta_jenis($keyword){//,$id_puskesmas){
		$koneksi = PCare::setting_koneksi();//$id_puskesmas);

		$url = $koneksi['base_url']."/peserta/nik/".$keyword;

		$ch = curl_init();
        curl_setopt_array($ch, array(
            // CURLOPT_PORT => $port,
            CURLOPT_URL  => $url,
            CURLOPT_RETURNTRANSFER  => 1,
            CURLOPT_SSL_VERIFYHOST  => 0,
            CURLOPT_SSL_VERIFYPEER  => 0,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; SV1)',
            CURLOPT_HTTPHEADER => array(
                                  "cache-control: no-cache",
                                  "X-cons-id: ".$koneksi['consId'],
                                  "X-timestamp: ".$koneksi['tstamps'],
                                  "X-signature: ".$koneksi['signature'],
                                  "X-Authorization: ".$koneksi['authorization'],
                                  "user_key:".$koneksi['user_key'],
                                ),
            )
        );

        // if($method != 'GET'){
        //     curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        // } else {
        //     curl_setopt($ch, CURLOPT_URL, $url.'?'.$params);
        // }
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
				$key = $koneksi['key'];
        if ($err) {
			// return "cURL Error #:" . $err;
						  $arr = (object)['code'=>'201', 'message' => $err];
						  $data = [
							  'metaData'=>$arr,
							  'response'=>''
						  ];
						  return $data;
		  } else {
			  $respon = json_decode($response,true);
			  if ($respon != NULL) {
				  $string = json_encode($respon['response']);
				  // FUNGSI DECRYPT
				  $encrypt_method = 'AES-256-CBC';
				  // hash
				  $key_hash = hex2bin(hash('sha256', $key));
				  // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
				  $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
				  $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
				  $response = \LZCompressor\LZString::decompressFromEncodedURIComponent($output);
				  $metadata = json_encode($respon['metaData']);

				  $data = [
					  'metaData'=>$metadata,
					  'response'=>$response
				  ];

				  return $data;
			  }else{
				  return [ 'metaData'=>'Data Tidak Ada', 'response'=>'' ];
			  }
		  }
	}
}
