<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $service
    ) {
    }
/**
 * @OA\Post(
 *     path="/api/auth/register",
 *     tags={"Authentication"},
 *     summary="Register User",
 *     description="Create a new user account",
 *     operationId="registerUser",
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","email","password","password_confirmation"},
 *
 *             @OA\Property(
 *                 property="name",
 *                 type="string",
 *                 example="John Doe"
 *             ),
 *
 *             @OA\Property(
 *                 property="email",
 *                 type="string",
 *                 format="email",
 *                 example="john@example.com"
 *             ),
 *
 *             @OA\Property(
 *                 property="password",
 *                 type="string",
 *                 format="password",
 *                 example="password123"
 *             ),
 *
 *             @OA\Property(
 *                 property="password_confirmation",
 *                 type="string",
 *                 format="password",
 *                 example="password123"
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Register Success"
 *     ),
 *
 *     @OA\Response(
 *         response=422,
 *         description="Validation Error"
 *     )
 * )
 */

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->service->register($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Register success',
            'token' => $result['token'],
            'user' => new UserResource($result['user'])
        ], 201);
    }
/**
 * @OA\Post(
 *     path="/api/auth/login",
 *     tags={"Authentication"},
 *     summary="Login",
 *     operationId="loginUser",
 *
 *     @OA\RequestBody(
 *         required=true,
 *
 *         @OA\JsonContent(
 *             required={"email","password"},
 *
 *             @OA\Property(
 *                 property="email",
 *                 type="string",
 *                 example="john@example.com"
 *             ),
 *
 *             @OA\Property(
 *                 property="password",
 *                 type="string",
 *                 example="password123"
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Login Success"
 *     ),
 *
 *     @OA\Response(
 *         response=401,
 *         description="Invalid Credentials"
 *     )
 * )
 */

   public function login(LoginRequest $request)
{
    $result = $this->service->login($request->validated());

    return response()->json([
        'success' => true,
        'message' => 'Login berhasil',
        'data' => $result,
    ]);
}
/**
 * @OA\Get(
 *     path="/api/auth/profile",
 *     tags={"Authentication"},
 *     summary="Current User",
 *     operationId="profileUser",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Response(
 *         response=200,
 *         description="Success"
 *     ),
 *
 *     @OA\Response(
 *         response=401,
 *         description="Unauthenticated"
 *     )
 * )
 */

    public function profile(Request $request)
    {
        return new UserResource(
            $this->service->profile($request->user())
        );
    }
/**
 * @OA\Post(
 *     path="/api/auth/logout",
 *     tags={"Authentication"},
 *     summary="Logout",
 *     operationId="logoutUser",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Response(
 *         response=200,
 *         description="Logout Success"
 *     )
 * )
 */

    public function logout(Request $request): JsonResponse
    {
        $this->service->logout($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Logout success'
        ]);
    }
}