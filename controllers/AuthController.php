<?php
/**
 * SIMBADA - AuthController
 * Mengelola autentikasi: login, logout, lupa password
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class AuthController
{
    /**
     * Tampilkan halaman login
     */
    public function login(): void
    {
        // Jika sudah login, langsung ke dashboard
        if (isLoggedIn()) {
            redirect(BASE_URL . 'dashboard');
        }

        $error    = null;
        $username = '';

        if (isMethod('POST')) {
            verifyCsrf();

            $username = sanitize(postParam('username', ''));
            $password = postParam('password', '');
            $remember = !empty($_POST['remember']);

            // Validasi input tidak kosong
            if (empty($username) || empty($password)) {
                $error = 'Username dan password wajib diisi.';
            } else {
                $result = loginUser($username, $password, $remember);

                if ($result['success']) {
                    $redirectTo = getParam('redirect') ?? BASE_URL . 'dashboard';
                    // Validasi URL redirect agar tidak terkena open redirect
                    if (!str_starts_with($redirectTo, BASE_URL)) {
                        $redirectTo = BASE_URL . 'dashboard';
                    }
                    redirect($redirectTo, 'Selamat datang, ' . $_SESSION['user_nama'] . '!', 'success');
                }

                $error = $result['message'];
            }
        }

        view('auth.login', compact('error', 'username'));
    }

    /**
     * Proses logout
     */
    public function logout(): void
    {
        requireLogin();
        logoutUser();
        redirect(BASE_URL . 'login', 'Anda telah berhasil logout.', 'info');
    }

    /**
     * Halaman lupa password (placeholder - kirim email reset)
     */
    public function forgotPassword(): void
    {
        if (isMethod('POST')) {
            verifyCsrf();
            $email = sanitizeEmail(postParam('email', ''));

            if ($email) {
                // Placeholder: kirim email reset
                // TODO: Implementasi email PHPMailer
            }

            jsonResponse(true, 'Jika email terdaftar, instruksi reset password telah dikirim.');
        }

        view('auth.forgot-password');
    }
}
