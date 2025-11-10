<?php
class User extends Model {
    protected $table = 'users';
    
    public function authenticate($username, $password) {
        $users = $this->all();
        
        foreach ($users as $user) {
            if ($user['username'] === $username && password_verify($password, $user['password'])) {
                return $user;
            }
        }
        
        return false;
    }
    
    public function createDefaultAdmin() {
        $users = $this->all();
        
        // Si no hay usuarios, crear admin por defecto
        if (empty($users)) {
            $this->create([
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'name' => 'Administrador',
                'email' => 'admin@sistema.com',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
?>
