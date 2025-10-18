<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterPartenaireAPIRequest;
use Illuminate\Support\Facades\Log;
use App\Services\RegistreService;
class RegisterAPIController extends Controller
{

    protected $RegistreService;

    public function __construct(RegistreService $RegistreService)
    {
        $this->RegistreService = $RegistreService;
    }

    /**
     * @OA\Post(
     *     path="/api/register-partenaire",
     *     summary="Register a new partenaire",
     *     tags={"Partenaire"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", example="john.doe@example.com"),
     *             @OA\Property(property="password", type="string", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Partenaire enregistré avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="token", type="string", example="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9"),
     *             @OA\Property(property="message", type="string", example="Partenaire enregistré avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Utilisateur registration failed",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="error", type="string", example="Utilisateur registration failed: error message")
     *         )
     *     )
     * )
     */
    public function registerPartenaire(RegisterPartenaireAPIRequest $request)
    {
        $input = $request->all();
        dd($input);
        try {
            $token = $this->RegistreService->registerPartenaire($input);
            return response()->json(['token' => $token, 'message' => 'Partenaire enregistré avec succès'], 201);
        } catch (\Exception $e) {
            Log::error('User registration failed: ' . $e->getMessage());
            return response()->json(['error' => 'Utilisateur registration failed ' . $e->getMessage()], 500);
        }
    }


}
