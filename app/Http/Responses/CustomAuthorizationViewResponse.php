<?php


// app/Http/Responses/CustomAuthorizationViewResponse.php
namespace App\Http\Responses;

use Laravel\Passport\Contracts\AuthorizationViewResponse;

class CustomAuthorizationViewResponse
{
    public function toResponse($request)
    {
        return response()->view('auth.approval', [
            'client' => $request->attributes->get('client'),
            'user'   => $request->user(),
            'scopes' => $request->attributes->get('scopes'),
        ]);
    }


}
