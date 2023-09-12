<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use ReallySimpleJWT\Token;

class UserController extends Controller
{
    public function Login(Request $request)
    {

        try {
            $user = $request->only('email', 'password');

            $validated = User::with('role')->where([['contactEmail', '=', $user['email']]])->first();
            if (!$validated || !password_verify($user['password'], $validated->password)) {
                $invalid = array(
                    'message' => 'Invalid Username or Password'
                );
                return response($invalid, 400)
                    ->header('Content-Type', 'application/json');
            }
            $access_token = $this->createWebToken($validated->user_id, $validated->contactEmail, $validated->role->role_name);

            $response = array(
                'accessToken' => $access_token
            );

            return response((array) $response, 200)
                ->header('Content-Type', 'application/json');

        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function Profile(Request $request)
    {

        try {
            $basic = $request->header('Authorization');
            $split = explode(' ', $basic);
            $user = $this->getPayload($split[1]);
            if (!$user)
                return response((array) [
                    'Message' => 'Unauthorized',
                ], 401);

            $data = User::where('user_id', $user['id'])->with('role')->first();

            /* foreach($data as $d => $v){
            $v -> role -> role_permissions = check_if_serialize_then_unserialize($v-> role -> role_permissions);
            } */

            $data->full_name = check_if_serialize_then_unserialize($data['full_name']);
            $data->role->role_permissions = check_if_serialize_then_unserialize($data->role['role_permissions']);
            $data->govern_info = check_if_serialize_then_unserialize($data['govern_info']);
            $data->address = check_if_serialize_then_unserialize($data['address']);
            $data->contact_person = check_if_serialize_then_unserialize($data['contact_person']);
            $data->edu_background = check_if_serialize_then_unserialize($data['edu_background']);
            $data->profile_image = env('APP_URL') . $data['profile_image'];

            return response((array) [
                'user' => $data
            ], 200)
                ->header('Content-Type', 'application/json');
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function ChangePassword(Request $request)
    {
        $basic = $request->header('Authorization');
        $split = explode(' ', $basic);
        $user = $this->getPayload($split[1]);
        if (!$user)
            return response((array) [
                'error' => 'Unauthorized',
            ], 401);

        try {

            $input = Validator::make($request->all(), [
                'oldPassword' => 'required',
                'newPassword' => 'required|string',
                'confirmNewPassword' => 'required|string',
            ]);

            if ($input->fails())
                return response([
                    'message' => "Invalid Payload",
                    'status' => "error"
                ], 400);

            $data = $request->only(
                'oldPassword',
                'newPassword',
                'confirmNewPassword',
            );

            $is_user_exist = User::where('user_id', $user['id'])->first();
            if (!$is_user_exist)
                return response((array)
                [
                    'message' => "User does not exist",
                    'status' => "error"
                ], 400);


            if (!password_verify($data['oldPassword'], $is_user_exist->password))
                return response((array)
                [
                    'message' => "Incorrect password",
                    'status' => "error"
                ], 400);

            if ($data['newPassword'] !== $data['confirmNewPassword'])
                return response((array)
                [
                    'message' => "Password mismatch",
                    'status' => "error"
                ], 400);

            $new['password'] = password_hash($data['newPassword'], PASSWORD_DEFAULT);

            $ifdataIsAdded = User::where('user_id', $user['id'])->update(
                $new,
                [
                    'updated_by' => $user['id'],
                ]
            );

            return response((array) [
                'data' => $ifdataIsAdded,
                'status' => 'success',
                'message' => 'Password Change Successfully'
            ], 201)
                ->header('Content-Type', 'application/json');

        } catch (Exception $exc) {
            return response((array)
            [
                'message' => $exc,
                'status' => "error"
            ], 500);
        }
    }

    /**
     * -------------------------------------
     * METHODS FOR REQUESTING PASSWORD RESET
     * -------------------------------------
     */
    public function passwordResetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $user = User::where('contactEmail', $request->input('email'))->first();

            if (!$user) {
                return response()->json(['message' => 'Error, Invalid Email'], 404);
            }

            $random_code = rand(100000, 999999);

            $payload = [
                'iat' => time(),
                'generated_code' => $random_code,
                'exp' => time() + 300, // 5 mins expiry
                'iss' => '8nergy-hris'
            ];
            $secret = env('SECRET_ACCESS_TOKEN');

            $password_token = Token::customPayload($payload, $secret);

            User::where('contactEmail', $request->input('email'))->update([
                'generated_code' => $random_code,
                'reset_password_token' => $password_token,
            ]);

            $email_data = array(
                'code' => $random_code,
                'email' => $request->input('email'),
            );

            $this->sendEmail('EmailTemplates.PasswordReset', $email_data, $email_data['email'], 'Reset Password Code');

            return response()->json(['message' => 'Code generated successfully'], 200);
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }

    public function verifyResetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|integer|min:6',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $user = User::where('contactEmail', $request->input('email'))->where('generated_code', $request->input('code'))->first();

            if (!$user) {
                return response()->json(['message' => 'Error, Invalid Code'], 422);
            }

            $is_token_not_expired = Token::validateExpiration($user->reset_password_token, env('SECRET_ACCESS_TOKEN'));

            if (!$is_token_not_expired) {
                return response()->json(['message' => 'Code already expired'], 422);
            }

            User::where('contactEmail', $request->input('email'))->update([
                'password' => password_hash($request->input('password'), PASSWORD_DEFAULT),
                'generated_code' => null,
                'reset_password_token' => null,
            ]);

            return response()->json(['message' => 'Password reset successfully'], 200);
        } catch (Exception $exc) {
            return response($exc, 500);
        }
    }
}
