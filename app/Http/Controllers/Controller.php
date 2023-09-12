<?php

namespace App\Http\Controllers;

use App\Models\Leaves;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Mail;
use ReallySimpleJWT\Token;
use Illuminate\Support\Str;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Controller extends BaseController
{
	use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
	public function createWebToken($id, $email, $role)
	{
		$payload = [
			'iat' => time(),
			'id' => $id,
			'e' => $email,
			'role' => $role,
			'exp' => time() + 43200,
			//seconds webtoken expiration
			'iss' => '8nergy-hris'
		];
		$secret = 'Secret&LoveSong143==xD';
		$token = Token::customPayload($payload, $secret);
		return $token;
	}

	public function createResetToken($token)
	{
		$payload = [
			'iat' => time(),
			//	'userId' => $id,
			'u' => $token,
			'exp' => time() + 180,
			//seconds webtoken expiration
			'iss' => '8nergy-hris'
		];
		$secret = env('SECRET_ACCESS_TOKEN');

		$passwordToken = Token::customPayload($payload, $secret);

		return $passwordToken;
	}
	public function validateAPIKEY($api_key)
	{
		$secret = env('SECRET_API_KEY');
		$result = ($api_key == $secret);
		return $result;
	}

	public function getPayload($token, $isAdmin = false)
	{
		if (!$token)
			return false;
		$secret = env('SECRET_ACCESS_TOKEN');
		$payload = Token::validate($token, $secret);
		if (!$payload)
			return false;
		$payload = Token::getPayload($token, $secret);
		$validatePayload = User::where('user_id', $payload['id'])->with('role')->first();

		if ($isAdmin) {
			switch ($validatePayload['role']['role_name']) {
				case 'Administrator':
				case 'HR':
					break;
				default:
					return false;
			}
		}

		if (!$validatePayload)
			return false;

		return $payload;
	}

	public function uploadFile($path, $file)
	{
		$readedFile = $file;
		$filename = time() . $readedFile->getClientOriginalName();
		// $filename = time() . $readedFile['name'];
		$file->move(public_path($path), $filename);

		return $path . $filename;
	}

	public function sendEmail($view, $data, $to, $subject)
	{
		Mail::send($view, $data, function ($message) use ($to, $subject) {
			$message->from('info@jass-corp.com', 'HRIS');
			$message->to($to)
				->subject($subject);
		});

		return "success";
	}
	public static function quickRandom($length = 16)
	{
		$pool = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

		return substr(str_shuffle(str_repeat($pool, 5)), 0, $length);
	}

	public static function attendanceStatus($hours, $minutes)
	{
		if ($hours < 7){
			return 'Undertime';
		}

		if (($hours >= 8) || ($hours === 7 && $minutes >= 45)){
			return 'Wholeday';
		}


		return 'Undertime';
	}

	public function serializeAndUnset($data)
	{
		if (isset($data)) {
			return check_if_serialize_then_unserialize($data);
		} else {
			unset($data);
		}
	}

	public function getDateBySearch($data)
	{
		$month = array(
			['id' => '01', 'date' => 'januaray'],
			['id' => '02', 'date' => 'february'],
			['id' => '03', 'date' => 'march'],
			['id' => '04', 'date' => 'april'],
			['id' => '05', 'date' => 'may'],
			['id' => '06', 'date' => 'june'],
			['id' => '07', 'date' => 'july'],
			['id' => '08', 'date' => 'august'],
			['id' => '09', 'date' => 'september'],
			['id' => '10', 'date' => 'october'],
			['id' => '11', 'date' => 'november'],
			['id' => '12', 'date' => 'december'],
		);
		$date = [];
		foreach ($month as $key => $value) {
			if (Str::contains($value['date'], $data)) {
				array_push($date, $value['id']);
			}
		}
		if (count($date) === 0)
			$date = [$data];

		return $date;

	}

	public function removeImage($link)
	{
		if (file_exists(public_path($link))) {
			unlink(public_path($link));
		} else {
			echo 'File does not exists.';
		}
	}



}
