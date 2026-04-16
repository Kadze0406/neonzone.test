<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal('loginModal')">&times;</span>
        <h2>Вход в аккаунт</h2>
        <?php if (!empty($loginErrors)): ?>
            <div style="background: rgba(255,0,0,0.2); border:1px solid #ff0000; padding:10px; margin-bottom:15px; color:#ff0000;">
                <?= implode('<br>', $loginErrors) ?>
            </div>
        <?php endif; ?>
        <form action="handlers/login.php" method="POST">
            <div class="form-group">
                <label for="loginEmail"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="loginEmail" name="email" class="form-control" required placeholder="example@email.com">
            </div>
            <div class="form-group">
                <label for="loginPassword"><i class="fas fa-lock"></i> Пароль</label>
                <input type="password" id="loginPassword" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-auth" style="width: 100%; justify-content: center;">
                <i class="fas fa-sign-in-alt"></i> Войти
            </button>
            <div class="switch-auth">
                Нет аккаунта? <a onclick="openModal('registerModal'); closeModal('loginModal')">Зарегистрироваться</a>
            </div>
        </form>
    </div>
</div>