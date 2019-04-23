<?php

namespace App\Exceptions;


use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Class BusinessException
 * @package App\Exceptions
 */
class BusinessException extends RuntimeException
{
    private $route;

    /**
     * Sobrescrita do metodo para utilizar o parametro route
     *
     * BusinessException constructor.
     * @param string $message
     * @param null $strRoute
     */
    public function __construct($message = "", $strRoute = null)
    {
        $this->route = $strRoute;
        parent::__construct($message, 412);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function render(Request $request)
    {
        $request->session()->flash('message', ['text' => parent::getMessage(), 'class' => 'red']);
        if ($this->route) {
            return redirect()->route($this->route);
        }
        return back();
    }
}
