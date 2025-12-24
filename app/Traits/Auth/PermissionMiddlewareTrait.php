<?php

namespace App\Traits\Auth;

trait PermissionMiddlewareTrait
{
    protected $_middleware = [];

    protected function actionMiddleware(array $middlewares)
    {
        $this->_middleware = $middlewares;
        $route = request()->route();

        if ($route === null) {
            return;
        }

        $method = $route->getActionMethod();

        $middleware = array_get($this->_middleware, $method);

        $this->middleware('skynet-permission:'.$middleware);
    }
}
