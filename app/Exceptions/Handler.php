<?php

namespace App\Exceptions;

use App\Traits\ApiResponse;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Handler
{
    use ApiResponse;

    public function register(Exceptions $exceptions): void
    {
        $exceptions->render(function (BaseDomainException $e) {
            return $this->errorResponse($e->getMessage(), $e->statusCode);
        });

        $exceptions->render(function (ValidationException $e) {
            return $this->validationErrorResponse(
                $e->validator->getMessageBag()->first(),
                $e->errors()
            );
        });

        $exceptions->render(function (NotFoundHttpException $e) {
            return $this->notFoundResponse();
        });
    }
}
