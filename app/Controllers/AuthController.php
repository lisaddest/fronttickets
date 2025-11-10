<?php
class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->userModel->createDefaultAdmin(); // Crear admin por defecto
    }
    
    public function showLogin() {
        if (Auth::check()) {
            $this->redirect('/admin');
            return;
        }
        
        $this->view('auth/login', [
            'title' => 'Iniciar Sesión'
        ]);
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
            return;
        }
        
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Usuario y contraseña son requeridos';
            $this->redirect('/login');
            return;
        }
        
        $user = $this->userModel->authenticate($username, $password);
        
        if ($user) {
            Auth::login($user);
            $_SESSION['success'] = 'Bienvenido ' . $user['name'];
            $this->redirect('/admin');
        } else {
            $_SESSION['error'] = 'Credenciales incorrectas';
            $this->redirect('/login');
        }
    }
    
    public function logout() {
        Auth::logout();
        $_SESSION['success'] = 'Sesión cerrada correctamente';
        $this->redirect('/');
    }
}
?>
