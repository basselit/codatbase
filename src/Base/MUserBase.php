<?php

namespace Codatsoft\Codatbase\Base;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Factory as AuthFactory;

/**
 * The signed-in user as every module sees it: id, name and locale off the `api` guard.
 * Modules extend it with what they add (CodatMaps' MMapUser adds the city and country);
 * an app's own resolver extends that in turn.
 *
 * Moved here from the apps' App\Models\MUserBase on 2026-10-18 so a shared package can
 * extend it without reaching into an app.
 */
readonly class MUserBase
{
    public int $userId;
    public string $userName;
    public string $locale;

    public function __construct(protected AuthFactory $auth)
    {
        $user = $this->authUser();

        $this->userId   = $user->authId();
        $this->userName = $user->authName();
        $this->locale   = $user->authLocale();
    }

    protected function authUser(): PAuthUser
    {
        $user = $this->auth->guard('api')->user();

        if (!$user instanceof PAuthUser)
        {
            throw new AuthenticationException();
        }

        return $user;
    }

}
