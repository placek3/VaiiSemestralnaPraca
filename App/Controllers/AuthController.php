<?php

namespace App\Controllers;

use App\Configuration;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;
use Framework\DB\Connection;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the admin dashboard.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        if ($request->hasValue('submit')) {
            $logged = $this->app->getAuthenticator()->login($request->value('username'), $request->value('password'));
            if ($logged) {
                $identity = $this->app->getAppUser()->getIdentity();
                if ($identity !== null && method_exists($identity, 'getRole') && $identity->getRole() === 'admin') {
                    return $this->redirect($this->url("admin.index"));
                }
                return $this->redirect($this->url("home.index"));
            }
        }

        $message = $logged === false ? 'Bad username or password' : null;
        return $this->html(compact("message"));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }

    public function register(Request $request): Response
    {
        $message = null;
        $error = null;

        if ($request->hasValue('submit')) {
            $username = trim((string)$request->value('username'));
            $password = (string)$request->value('password');
            $passwordConfirm = (string)$request->value('password_confirm');

            if (strlen($username) < 3) {
                $error = 'Používateľské meno musí mať aspoň 3 znaky.';
            } elseif (strlen($password) < 8) {
                $error = 'Heslo musí mať aspoň 8 znakov.';
            } elseif ($password !== $passwordConfirm) {
                $error = 'Heslá sa nezhodujú.';
            } else {
                $statement = Connection::getInstance()->prepare(
                    'SELECT id FROM users WHERE username = ?'
                );
                $statement->execute([$username]);
                if ($statement->fetchColumn() !== false) {
                    $error = 'Používateľské meno je už obsadené.';
                } else {
                    $statement = Connection::getInstance()->prepare(
                        'INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)'
                    );
                    $statement->execute([
                        $username,
                        password_hash($password, PASSWORD_DEFAULT),
                        'author',
                    ]);

                    $logged = $this->app->getAuthenticator()->login($username, $password);
                    if ($logged) {
                        return $this->redirect($this->url('home.index'));
                    }
                    $error = 'Registrácia sa podarila, ale automatické prihlásenie zlyhalo.';
                }
            }
        }

        return $this->html(['error' => $error, 'message' => $message], 'register');
    }
}
