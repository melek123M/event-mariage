<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ForgetPasswordAPIRequest;
use App\Http\Requests\Api\ResetPasswordAPIRequest;
use App\Http\Requests\Api\LoginAPIRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;


/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="API Documentation",
 *         version="1.0.0",
 *         description="Documentation de l'API pour mon application Laravel",
 *         @OA\Contact(
 *             email="support@example.com"
 *         )
 *     )
 * )
 */
class AuthAPIController extends Controller
{


    /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Login user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password","type"},
     *             @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123"),
     *             @OA\Property(property="type", type="string", example="user")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful login",
     *         @OA\JsonContent(
     *             @OA\Property(property="token", type="string", example="1|abc123token"),
     *             @OA\Property(property="message", type="string", example="Vous êtes connecté avec succès.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Les informations d'identification fournies sont incorrectes. Veuillez réessayer.")
     *         )
     *     )
     * )
     */
    public function login(LoginAPIRequest $request)
    {
        $credentials = $request->only('email', 'password', 'type');

        if (!auth()->attempt($credentials)) {
            return response()->json(['message' => 'Les informations d\'identification fournies sont incorrectes. Veuillez réessayer.'], 401);
        }

        $token = auth()->user()->createToken('authToken')->plainTextToken;

        return response()->json(['token' => $token, 'message' => 'Vous êtes connecté avec succès.'], 200);
    }

    /**
     * @OA\Post(
     *     path="/api/logout",
     *     summary="Logout user",
     *     tags={"Auth"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Successful logout",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Vous vous êtes déconnecté avec succès. Nous espérons vous revoir bientôt sur Nightlife.")
     *         )
     *     )
     * )
     */

    public function logout(Request $request)
    {
        $user = $request->user();
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Vous vous êtes déconnecté avec succès. Nous espérons vous revoir bientôt sur Nightlife.'], 200);
    }


    /**
     * @OA\Post(
     *     path="/api/forget-password",
     *     summary="Request a password reset",
     *     description="Sends a password reset link to the user's email address.",
     *     operationId="forgetPassword",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email"},
     *             @OA\Property(property="email", type="string", format="email", example="user@example.com")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password reset link sent successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Password reset link sent successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Invalid email address",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid email address.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="An error occurred while processing your request.")
     *         )
     *     )
     * )
     */
    public function forgot_password(ForgetPasswordAPIRequest $request)
    {

        $status = Password::sendResetLink(
            $request->only('email')
        );
        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 400);
    }
    
    /**
     * @OA\Post(
     *     path="/api/reset-password",
     *     tags={"Auth"},
     *     summary="Réinitialiser le mot de passe",
     *     description="Cette méthode réinitialise le mot de passe de l'utilisateur en utilisant le token fourni.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password", "password_confirmation", "token"},
     *             @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     *             @OA\Property(property="password", type="string", example="newpassword123"),
     *             @OA\Property(property="password_confirmation", type="string", example="newpassword123"),
     *             @OA\Property(property="token", type="string", example="reset_token_here"),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Mot de passe réinitialisé avec succès.",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="Password reset successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Erreur lors de la réinitialisation du mot de passe.",
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="array", @OA\Items(type="string", example="Invalid token or email."))
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation échouée.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The password confirmation does not match.")
     *         )
     *     ),
     * )
     */

    public function reset_password(ResetPasswordAPIRequest $request)
    {

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['status' => __($status)])
            : response()->json(['email' => [__($status)]], 400);
    }
}
