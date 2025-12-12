<?php
// Models/User.php

namespace Models;

class User extends Model {
    protected $table = 'users';

    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['referral_code'] = $this->generateReferralCode();
        return $this->create($data);
    }

    public function login($email, $password) {
        $user = $this->first('email', $email);
        
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                return ['success' => false, 'message' => 'Your account is not active'];
            }
            return ['success' => true, 'user' => $user];
        }

        return ['success' => false, 'message' => 'Invalid email or password'];
    }

    public function getUserByEmail($email) {
        return $this->first('email', $email);
    }

    public function getUserById($id) {
        return $this->find($id);
    }

    public function updateWalletBalance($userId, $amount) {
        $user = $this->find($userId);
        $newBalance = $user['wallet_balance'] + $amount;
        return $this->update($userId, ['wallet_balance' => $newBalance]);
    }

    public function getTotalCashback($userId) {
        $query = "SELECT SUM(cashback_amount) as total FROM transactions 
                  WHERE user_id = :user_id AND cashback_status = 'confirmed'";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    private function generateReferralCode() {
        return 'CK' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
    }

    public function getReferralStats($userId) {
        $query = "SELECT COUNT(*) as total_referrals FROM users WHERE referred_by = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch();
    }
}

?>