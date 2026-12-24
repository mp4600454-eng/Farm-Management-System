<style>
.profile-section {
    background: #f5f8f5;
    padding: 60px 15px;
    min-height: 500px;
}
.profile-card {
    max-width: 720px;
    margin: auto;
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 8px 28px rgba(0,0,0,0.08);
}
.profile-header {
    text-align: center;
    margin-bottom: 35px;
}
.profile-avatar {
    width: 90px;
    height: 90px;
    line-height: 90px;
    border-radius: 50%;
    background: #e4f3e8;
    color: #218747;
    font-size: 38px;
    margin: 0 auto 18px;
}
.profile-header h2 {
    color: #205c37;
    font-weight: 700;
}
.profile-header p {
    color: #777;
}
.profile-info {
    background: #f7faf7;
    border: 1px solid #e5eee5;
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 15px;
}
.profile-info label {
    display: block;
    color: #218747;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 7px;
}
.profile-info p {
    color: #333;
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    overflow-wrap: anywhere;
}
.profile-actions {
    text-align: center;
    margin-top: 28px;
}
.profile-actions .btn {
    border-radius: 25px;
    padding: 11px 30px;
    font-weight: 600;
}
</style>

<div class="profile-section">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fa fa-user"></i>
            </div>
            <h2>My Profile</h2>
            <p>Your account information</p>
        </div>

        <div class="profile-info">
            <label>Username</label>
            <p><?php echo htmlspecialchars($profile["username"]); ?></p>
        </div>

        <div class="profile-info">
            <label>Email Address</label>
            <p><?php echo htmlspecialchars($profile["email"]); ?></p>
        </div>

        <div class="profile-info">
            <label>Account Type</label>
            <p><?php echo htmlspecialchars(ucfirst($profile["role"])); ?></p>
        </div>

        <div class="profile-actions">
            <a href="customer_dashboard.php" class="btn btn-success">
                <i class="fa fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>
