<?php

namespace App\Services;
use Illuminate\Support\Facades\Hash;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class RegistreService
{
    /** @var UserRepository $UserRepository*/
    private $UserRepository;

    public function __construct(UserRepository $UserRepository)
    {
        $this->UserRepository = $UserRepository;
    }
    public function registerPartenaire(array $userData)
    {
        DB::beginTransaction();
        try {
            $userData['password'] = Hash::make($userData['password']);
            $userData['type'] = 'partenaires';
            $user = $this->UserRepository->create($userData);
            $user->partenaire()->create([
                'name' => $userData['name'],
                'last_name' => $userData['last_name'],
                'phone' => $userData['phone'],
            ]);
            $token = $user->createToken('api_token')->plainTextToken;
            DB::commit();
            return $token;
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Erreur lors de la création du partenaire : ', ['error' => $e->getMessage()]);
            throw new \Exception('Impossible d\'enregistrer le partenaire.');
        }
    }


}
