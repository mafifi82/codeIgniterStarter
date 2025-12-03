<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    } 
   
    public function authenticate()
    {
        $session = session();
 
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
         

        if($email != 'm.afifi.razak@gmail.com' || $password != '12345678') {
            return redirect()->back()->withInput()->with('error', 'Email and Password are required.');
        }

        $ses_data = [
            'id' => 1,
            'email' => $email,
            'isLoggedIn' => TRUE
        ];
 
        /*
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();
        if(is_null($user)) {
            return redirect()->back()->withInput()->with('error', 'Invalid username or password.');
        }
 
        $pwd_verify = password_verify($password, $user['password']);
 
        if(!$pwd_verify) {
            return redirect()->back()->withInput()->with('error', 'Invalid username or password.');
        }
 
        $ses_data = [
            'id' => $user['id'],
            'email' => $user['email'],
            'isLoggedIn' => TRUE
        ];
        */

        $session->set($ses_data);
        return redirect()->to('/');
         
        
    }
 
    public function logout() {
        session_destroy();
        return redirect()->to('/login');
    }
}
