<?php

namespace App\Http\Controllers;

use App\Helper\JWTToken;
use App\Mail\OTPMail;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function LoginPage()
    {
        return view("pages.auth.login-page");
    }

    public function RegistrationPage()
    {
        return view("pages.auth.registration-page");
    }

    public function SendOtpPage()
    {
        return view("pages.auth.send-otp-page");
    }

    public function VerifyOtpPage()
    {
        return view("pages.auth.verify-otp-page");
    }

    public function ResetPasswordPage()
    {
        return view("pages.auth.reset-pass-page");
    }

    public function ProfilePage()
    {
        return view("pages.dashboard.profile-page");
    }

    // User Registration
    public function userRegistration(Request $request)
    {
        try {
            User::create([
                "firstName" => $request->input("firstName"),
                "lastName" => $request->input("lastName"),
                "email" => $request->input("email"),
                "mobile" => $request->input("mobile"),
                "password" => Hash::make($request->input("password")),
            ]);

            return response()->json(
                [
                    "status" => "success",
                    "message" => "User registered successfully",
                ],
                201,
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "User registration failed!",
                ],
                500,
            );
        }
    }

    public function userLogin(Request $request)
    {
        try {
            $user = User::where("email", $request->input("email"))->first();

            if (
                $user !== null &&
                Hash::check($request->input("password"), $user->password)
            ) {
                $token = JWTToken::createToken(
                    $request->input("email"),
                    $user->id,
                );

                return response()
                    ->json(
                        [
                            "status" => "success",
                            "message" => "Login successful",
                        ],
                        200,
                    )
                    ->cookie("token", $token, 60 * 24 * 30); // 30 days
            }

            return response()->json(
                [
                    "status" => "failed",
                    "message" => "Invalid credentials!",
                ],
                401,
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "Login failed!",
                ],
                500,
            );
        }
    }

    public function sendOTP(Request $request)
    {
        try {
            $otp = rand(1000, 9999);
            $user = User::where("email", $request->input("email"))->first();

            if (!$user) {
                return response()->json(
                    [
                        "status" => "failed",
                        "message" => "Email not found!",
                    ],
                    404,
                );
            } else {
                // Send the OTP via email
                Mail::to($user->email)->send(new OTPMail($otp));
                User::where("email", $request->input("email"))->update([
                    "otp" => $otp,
                ]);

                return response()->json(
                    [
                        "status" => "success",
                        "message" =>
                            "4 digit OTP code has been sent to your email",
                    ],
                    200,
                );
            }
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "Failed to send OTP!",
                ],
                500,
            );
        }
    }

    public function verifyOTP(Request $request)
    {
        try {
            $user = User::where("email", $request->input("email"))->first();

            if (!$user) {
                return response()->json(
                    [
                        "status" => "failed",
                        "message" => "Email not found!",
                    ],
                    404,
                );
            } elseif ($user->otp !== $request->input("otp")) {
                return response()->json(
                    [
                        "status" => "failed",
                        "message" => "Invalid OTP!",
                    ],
                    400,
                );
            } else {
                // OTP is valid, proceed with the desired action (e.g., password reset)
                // Clear the OTP after successful verification
                $user->otp = 0;
                $user->save();

                $token = JWTToken::passwordResetToken(
                    $request->input("email"),
                    $user->id,
                );

                return response()
                    ->json(
                        [
                            "status" => "success",
                            "message" => "OTP verified successfully",
                        ],
                        200,
                    )
                    ->cookie("token", $token, 60); // Token valid for 60 minutes
            }
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "OTP verification failed!",
                ],
                500,
            );
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $email = $request->header("email");
            $password = $request->input("password");

            User::where("email", $email)->update([
                "password" => Hash::make($password),
            ]);

            return response()->json(
                [
                    "status" => "success",
                    "message" => "Password reset successfully",
                ],
                200,
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "Password reset failed!",
                ],
                500,
            );
        }
    }

    public function UserLogout()
    {
        return redirect("/")->cookie("token", "", -1);
    }

    public function userProfile(Request $request)
    {
        try {
            $email = $request->header("email");
            $user = User::where("email", $email)->first();

            if ($user) {
                return response()->json(
                    [
                        "status" => "success",
                        "message" => "User profile retrieved successfully",
                        "data" => $user,
                    ],
                    200,
                );
            }
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "Failed to retrieve user profile!",
                ],
                500,
            );
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            $email = $request->header("email");
            $firstName = $request->input("first_name");
            $lastName = $request->input("last_name");
            $mobile = $request->input("mobile");
            $password = $request->input("password");

            User::where("email", $email)->update([
                "firstName" => $firstName,
                "lastName" => $lastName,
                "mobile" => $mobile,
                "password" => Hash::make($password),
            ]);

            return response()->json(
                [
                    "status" => "success",
                    "message" => "Profile updated successfully",
                ],
                200,
            );
        } catch (Exception $e) {
            return response()->json(
                [
                    "status" => "failed",
                    "message" => "Profile update failed!",
                    // "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }
}
